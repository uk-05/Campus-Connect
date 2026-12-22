<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComplaintRequest;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\ComplaintStatusHistory;
use App\Models\Department;
use App\Notifications\ComplaintStatusUpdated;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function __construct(private readonly AnalyticsService $analytics) {}

    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $stats = $this->analytics->summaryCounts(userId: $user->id);

        $recentComplaints = Complaint::with(['department', 'category'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(6)
            ->get();

        $notifications = $user->notifications()->latest()->take(5)->get();

        return view('student.dashboard', compact('stats', 'recentComplaints', 'notifications'));
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Complaint::with(['department', 'category'])
            ->where('user_id', $user->id);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('tracking_id', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'oldest' => $query->oldest(),
            'status' => $query->orderBy('status')->latest(),
            default => $query->latest(),
        };

        $complaints = $query->paginate(10)->withQueryString();
        $categories = ComplaintCategory::with('department')->orderBy('category_name')->get();
        $statuses = Complaint::STATUSES;

        return view('student.complaints.index', compact('complaints', 'categories', 'statuses'));
    }

    public function create(): View
    {
        $departments = Department::with(['categories' => fn ($q) => $q->orderBy('category_name')])
            ->orderBy('department_name')
            ->get();

        return view('student.complaints.create', compact('departments'));
    }

    public function store(StoreComplaintRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        // Always derive department server-side from the selected category.
        $category = ComplaintCategory::with('department.admins')->findOrFail($validated['category_id']);
        $department = $category->department;

        $attachmentPath = null;
        $attachmentOriginalName = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('complaint-attachments', 'local');
            $attachmentOriginalName = $file->getClientOriginalName();
        }

        $complaint = DB::transaction(function () use ($user, $category, $department, $validated, $attachmentPath, $attachmentOriginalName) {
            $complaint = Complaint::create([
                'tracking_id' => Complaint::generateTrackingId(),
                'user_id' => $user->id,
                'department_id' => $department->id,
                'category_id' => $category->id,
                'title' => $validated['title'],
                'description' => $validated['description'],
                'attachment' => $attachmentPath,
                'attachment_original_name' => $attachmentOriginalName,
                'status' => Complaint::STATUS_PENDING,
            ]);

            ComplaintStatusHistory::create([
                'complaint_id' => $complaint->id,
                'changed_by' => $user->id,
                'old_status' => null,
                'new_status' => Complaint::STATUS_PENDING,
                'note' => "Complaint submitted and automatically routed to {$department->department_name}.",
            ]);

            return $complaint;
        });

        // Notify assigned department admins about the new complaint
        foreach ($department->admins as $admin) {
            $admin->notify(new ComplaintStatusUpdated(
                $complaint,
                'New Complaint Assigned',
                "Complaint {$complaint->tracking_id} ({$complaint->title}) has been routed to {$department->department_name}.",
                'new_complaint'
            ));
        }

        return redirect()->route('student.complaints.show', $complaint)
            ->with('success', "Complaint submitted successfully! Your tracking ID is {$complaint->tracking_id}. It has been automatically routed to {$department->department_name}.");
    }

    public function show(Complaint $complaint): View
    {
        $this->authorize('view', $complaint);

        $complaint->load([
            'department',
            'category',
            'responses.admin',
            'statusHistories.changer',
        ]);

        return view('student.complaints.show', compact('complaint'));
    }
}
