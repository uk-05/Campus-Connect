<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\Department;
use App\Models\User;
use Database\Seeders\DepartmentAndCategorySeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CampusConnectTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            DepartmentAndCategorySeeder::class,
            UserSeeder::class,
        ]);
    }

    public function test_public_and_auth_pages_load_correctly(): void
    {
        $this->get('/')->assertOk()->assertSee('CampusConnect');
        $this->get('/login')->assertOk()->assertSee('Welcome Back');
        $this->get('/register')->assertOk()->assertSee('Create Student Account');
    }

    public function test_student_registration_creates_student_role_and_redirects(): void
    {
        $response = $this->post('/register', [
            'name' => 'New Student',
            'email' => 'newstudent@campusconnect.com',
            'student_id' => 'CS-2026-999',
            'phone' => '03001112223',
            'password' => 'SecretPass123',
            'password_confirmation' => 'SecretPass123',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'newstudent@campusconnect.com')->firstOrFail();
        $this->assertSame(User::ROLE_STUDENT, $user->role);
        $this->assertNull($user->department_id);
    }

    public function test_student_complaint_auto_routes_and_ignores_tampered_department(): void
    {
        Storage::fake('local');

        $student = User::where('email', 'student@campusconnect.com')->firstOrFail();
        $library = Department::where('slug', 'library')->firstOrFail();
        $cafeteria = Department::where('slug', 'cafeteria')->firstOrFail();
        $libraryCategory = ComplaintCategory::where('department_id', $library->id)->firstOrFail();

        $file = UploadedFile::fake()->create('evidence.pdf', 120, 'application/pdf');

        $response = $this->actingAs($student)->post(route('student.complaints.store'), [
            'title' => 'Need updated Operating Systems textbooks',
            'category_id' => $libraryCategory->id,
            'department_id' => $cafeteria->id, // tampered field should be ignored
            'description' => 'The Operating Systems reserve shelf only has very old editions from 2010.',
            'attachment' => $file,
        ]);

        $complaint = Complaint::firstOrFail();
        $response->assertRedirect(route('student.complaints.show', $complaint));

        $this->assertSame($library->id, $complaint->department_id);
        $this->assertSame(Complaint::STATUS_PENDING, $complaint->status);
        $this->assertStringStartsWith('CC-', $complaint->tracking_id);
        $this->assertNotNull($complaint->attachment);
        Storage::disk('local')->assertExists($complaint->attachment);

        $this->assertDatabaseHas('complaint_status_histories', [
            'complaint_id' => $complaint->id,
            'new_status' => Complaint::STATUS_PENDING,
        ]);

        $libraryAdmin = User::where('email', 'library@campusconnect.com')->firstOrFail();
        $this->assertGreaterThan(0, $libraryAdmin->notifications()->count());
    }

    public function test_rbac_blocks_cross_role_and_cross_department_access(): void
    {
        $student1 = User::where('email', 'student@campusconnect.com')->firstOrFail();
        $student2 = User::where('email', 'bilal.ahmed@campusconnect.com')->firstOrFail();
        $cafeteriaAdmin = User::where('email', 'cafeteria@campusconnect.com')->firstOrFail();
        $libraryAdmin = User::where('email', 'library@campusconnect.com')->firstOrFail();
        $superAdmin = User::where('email', 'superadmin@campusconnect.com')->firstOrFail();

        $library = Department::where('slug', 'library')->firstOrFail();
        $libraryCategory = ComplaintCategory::where('department_id', $library->id)->firstOrFail();

        $complaint = Complaint::create([
            'tracking_id' => Complaint::generateTrackingId(),
            'user_id' => $student1->id,
            'department_id' => $library->id,
            'category_id' => $libraryCategory->id,
            'title' => 'Quiet hall AC not working',
            'description' => 'Air conditioning in reading hall 2 has been off all week.',
            'status' => Complaint::STATUS_PENDING,
        ]);

        // Cross-role blocks
        $this->actingAs($student1)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($student1)->get(route('superadmin.dashboard'))->assertForbidden();
        $this->actingAs($cafeteriaAdmin)->get(route('student.dashboard'))->assertForbidden();
        $this->actingAs($cafeteriaAdmin)->get(route('superadmin.dashboard'))->assertForbidden();

        // Cross-student block
        $this->actingAs($student2)->get(route('student.complaints.show', $complaint))->assertForbidden();

        // Cross-department admin block (Cafeteria cannot view or modify Library complaint)
        $this->actingAs($cafeteriaAdmin)->get(route('admin.complaints.show', $complaint))->assertForbidden();
        $this->actingAs($cafeteriaAdmin)->patch(route('admin.complaints.status', $complaint), [
            'status' => Complaint::STATUS_RESOLVED,
        ])->assertForbidden();

        // Assigned department admin and super admin have access
        $this->actingAs($libraryAdmin)->get(route('admin.complaints.show', $complaint))->assertOk();
        $this->actingAs($superAdmin)->get(route('superadmin.complaints.show', $complaint))->assertOk();
    }

    public function test_rejection_requires_reason_and_status_update_notifies_student(): void
    {
        $student = User::where('email', 'student@campusconnect.com')->firstOrFail();
        $cafeteriaAdmin = User::where('email', 'cafeteria@campusconnect.com')->firstOrFail();
        $cafeteria = Department::where('slug', 'cafeteria')->firstOrFail();
        $category = ComplaintCategory::where('department_id', $cafeteria->id)->firstOrFail();

        $complaint = Complaint::create([
            'tracking_id' => Complaint::generateTrackingId(),
            'user_id' => $student->id,
            'department_id' => $cafeteria->id,
            'category_id' => $category->id,
            'title' => 'Request for midnight cafeteria opening',
            'description' => 'Please keep the cafeteria open past midnight every day.',
            'status' => Complaint::STATUS_PENDING,
        ]);

        // Reject without reason fails
        $this->actingAs($cafeteriaAdmin)
            ->patch(route('admin.complaints.status', $complaint), [
                'status' => Complaint::STATUS_REJECTED,
                'rejection_reason' => '',
            ])
            ->assertSessionHasErrors('rejection_reason');

        // Reject with reason succeeds and notifies student
        $this->actingAs($cafeteriaAdmin)
            ->patch(route('admin.complaints.status', $complaint), [
                'status' => Complaint::STATUS_REJECTED,
                'rejection_reason' => 'Campus security regulations do not allow dining hall operations after 10 PM.',
            ])
            ->assertSessionHas('success');

        $complaint->refresh();
        $this->assertSame(Complaint::STATUS_REJECTED, $complaint->status);
        $this->assertNotNull($complaint->rejection_reason);
        $this->assertGreaterThan(0, $student->notifications()->count());
    }

    public function test_all_role_dashboards_and_analytics_render_cleanly(): void
    {
        $student = User::where('email', 'student@campusconnect.com')->firstOrFail();
        $labAdmin = User::where('email', 'lab@campusconnect.com')->firstOrFail();
        $superAdmin = User::where('email', 'superadmin@campusconnect.com')->firstOrFail();

        $this->actingAs($student)->get(route('student.dashboard'))->assertOk();
        $this->actingAs($student)->get(route('student.complaints.index'))->assertOk();
        $this->actingAs($student)->get(route('student.complaints.create'))->assertOk();

        $this->actingAs($labAdmin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($labAdmin)->get(route('admin.complaints.index'))->assertOk();
        $this->actingAs($labAdmin)->get(route('admin.analytics'))->assertOk();

        $this->actingAs($superAdmin)->get(route('superadmin.dashboard'))->assertOk();
        $this->actingAs($superAdmin)->get(route('superadmin.complaints.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('superadmin.departments.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('superadmin.analytics'))->assertOk();
    }

    public function test_user_can_request_and_reset_forgotten_password(): void
    {
        $student = User::where('email', 'student@campusconnect.com')->firstOrFail();

        $this->get(route('password.request'))->assertOk()->assertSee('Forgot Password?');

        $this->post(route('password.email'), ['email' => $student->email])
            ->assertSessionHas('success');

        $token = Password::createToken($student);

        $this->get(route('password.reset', ['token' => $token, 'email' => $student->email]))
            ->assertOk()
            ->assertSee('Reset Password');

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $student->email,
            'password' => 'NewSecret123',
            'password_confirmation' => 'NewSecret123',
        ])->assertRedirect(route('login'))
          ->assertSessionHas('success');

        $student->refresh();
        $this->assertTrue(Hash::check('NewSecret123', $student->password));
    }
}
