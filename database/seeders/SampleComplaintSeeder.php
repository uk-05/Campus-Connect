<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\ComplaintResponse;
use App\Models\ComplaintStatusHistory;
use App\Models\Department;
use App\Models\User;
use App\Notifications\ComplaintStatusUpdated;
use Illuminate\Database\Seeder;

class SampleComplaintSeeder extends Seeder
{
    public function run(): void
    {
        if (Complaint::count() > 0) {
            return;
        }

        $student1 = User::where('email', 'student@campusconnect.com')->firstOrFail();
        $student2 = User::where('email', 'bilal.ahmed@campusconnect.com')->firstOrFail();
        $student3 = User::where('email', 'fatima.noor@campusconnect.com')->firstOrFail();

        $departments = Department::with(['categories', 'admins'])->get()->keyBy('slug');

        $samples = [
            // Cafeteria
            [
                'tracking_id' => 'CC-2026-CAF101',
                'user' => $student1,
                'dept' => 'cafeteria',
                'category_index' => 0,
                'title' => 'Cold food served during lunch peak hours',
                'description' => 'For the past week, the main counter has been serving lukewarm biryani and curries between 1:00 PM and 2:00 PM. Food warmers do not seem to be working properly.',
                'status' => Complaint::STATUS_RESOLVED,
                'days_ago' => 42,
                'response' => 'We inspected the serving line and replaced two faulty heating elements in the steam table. Temperatures are now checked hourly during peak lunch service.',
                'rejection_reason' => null,
            ],
            [
                'tracking_id' => 'CC-2026-CAF102',
                'user' => $student2,
                'dept' => 'cafeteria',
                'category_index' => 1,
                'title' => 'Sudden price increase on bottled drinks and snacks',
                'description' => 'Prices for regular bottled water and sandwiches increased by 25% without any posted menu notice or student union notification.',
                'status' => Complaint::STATUS_IN_PROGRESS,
                'days_ago' => 18,
                'response' => 'We have requested the updated vendor price list and are reviewing pricing caps with the campus procurement committee.',
                'rejection_reason' => null,
            ],
            [
                'tracking_id' => 'CC-2026-CAF103',
                'user' => $student3,
                'dept' => 'cafeteria',
                'category_index' => 2,
                'title' => 'Very few vegetarian meal options available',
                'description' => 'Students looking for vegetarian or healthy meal bowls rarely find anything besides fries and plain salad after 12:30 PM.',
                'status' => Complaint::STATUS_PENDING,
                'days_ago' => 4,
                'response' => null,
                'rejection_reason' => null,
            ],
            // Library
            [
                'tracking_id' => 'CC-2026-LIB201',
                'user' => $student1,
                'dept' => 'library',
                'category_index' => 0,
                'title' => 'Outdated Computer Networks textbooks on shelf B4',
                'description' => 'Most reference copies for Computer Networks are from 2012. Updated editions covering modern TLS and SDN concepts are unavailable.',
                'status' => Complaint::STATUS_RESOLVED,
                'days_ago' => 55,
                'response' => 'Six copies of the latest 2025 edition have been ordered, cataloged, and placed in the CS reserve section.',
                'rejection_reason' => null,
            ],
            [
                'tracking_id' => 'CC-2026-LIB202',
                'user' => $student2,
                'dept' => 'library',
                'category_index' => 3,
                'title' => 'Insufficient quiet seating before midterms',
                'description' => 'The second-floor reading hall reaches full capacity by 9:30 AM and students have to sit on the stairs near the power outlets.',
                'status' => Complaint::STATUS_IN_PROGRESS,
                'days_ago' => 12,
                'response' => 'Additional 24 study carrels have been approved and temporary seating is being arranged in Annex Room 204.',
                'rejection_reason' => null,
            ],
            [
                'tracking_id' => 'CC-2026-LIB203',
                'user' => $student1,
                'dept' => 'library',
                'category_index' => 2,
                'title' => 'Request for extended Friday evening library hours',
                'description' => 'Could the main library stay open until 9:00 PM on Fridays during exam preparation weeks?',
                'status' => Complaint::STATUS_REJECTED,
                'days_ago' => 28,
                'response' => 'Due to scheduled building maintenance and security staffing constraints, Friday evening hours will remain until 6:00 PM this semester.',
                'rejection_reason' => 'Building maintenance and security staffing are unavailable after 6:00 PM on Fridays during the current semester.',
            ],
            // Laboratory / IT
            [
                'tracking_id' => 'CC-2026-LAB301',
                'user' => $student1,
                'dept' => 'laboratory-it',
                'category_index' => 0,
                'title' => 'Five workstations in Lab 3 failing to boot',
                'description' => 'Computers #12 through #16 in Computer Lab 3 show a black screen with a disk boot failure error during the morning programming session.',
                'status' => Complaint::STATUS_RESOLVED,
                'days_ago' => 34,
                'response' => 'All five SSDs were re-imaged and BIOS boot priorities reset. Workstations #12–#16 are now fully operational.',
                'rejection_reason' => null,
            ],
            [
                'tracking_id' => 'CC-2026-LAB302',
                'user' => $student3,
                'dept' => 'laboratory-it',
                'category_index' => 1,
                'title' => 'Frequent Wi-Fi disconnections in Engineering Block',
                'description' => 'The CampusNet-Student Wi-Fi drops every 10 minutes on the third floor near Labs 5 and 6, disrupting online lab submissions.',
                'status' => Complaint::STATUS_IN_PROGRESS,
                'days_ago' => 9,
                'response' => 'Network engineers identified high channel interference on AP-ENG-304. Firmware upgrade and channel rebalancing are scheduled for this weekend.',
                'rejection_reason' => null,
            ],
            [
                'tracking_id' => 'CC-2026-LAB303',
                'user' => $student2,
                'dept' => 'laboratory-it',
                'category_index' => 2,
                'title' => 'Flickering HDMI projector in Seminar Hall B',
                'description' => 'The ceiling-mounted projector keeps cutting out whenever laptops connect over HDMI.',
                'status' => Complaint::STATUS_PENDING,
                'days_ago' => 2,
                'response' => null,
                'rejection_reason' => null,
            ],
            [
                'tracking_id' => 'CC-2026-LAB304',
                'user' => $student1,
                'dept' => 'laboratory-it',
                'category_index' => 3,
                'title' => 'Docker Desktop missing on Lab 2 machines',
                'description' => 'Our Software Engineering lab requires Docker Desktop for containerization assignments, but it is not installed in Lab 2.',
                'status' => Complaint::STATUS_RESOLVED,
                'days_ago' => 22,
                'response' => 'Docker Desktop and WSL2 have been deployed across all 40 workstations in Lab 2 via group policy.',
                'rejection_reason' => null,
            ],
            // Teaching / Academic
            [
                'tracking_id' => 'CC-2026-ACA401',
                'user' => $student2,
                'dept' => 'teaching-academic',
                'category_index' => 1,
                'title' => 'Missing Week 6 & 7 lecture slides on LMS',
                'description' => 'Lecture slides for Database Systems Weeks 6 and 7 have not been uploaded yet, making it hard to revise before the upcoming quiz.',
                'status' => Complaint::STATUS_RESOLVED,
                'days_ago' => 38,
                'response' => 'We coordinated with the course instructor and all slides through Week 8 have now been uploaded to the LMS portal.',
                'rejection_reason' => null,
            ],
            [
                'tracking_id' => 'CC-2026-ACA402',
                'user' => $student1,
                'dept' => 'teaching-academic',
                'category_index' => 0,
                'title' => 'Repeated late starts for 8:30 AM Calculus class',
                'description' => 'The morning Calculus II lecture in Room 108 has started 20 minutes late for three consecutive sessions.',
                'status' => Complaint::STATUS_PENDING,
                'days_ago' => 3,
                'response' => null,
                'rejection_reason' => null,
            ],
            [
                'tracking_id' => 'CC-2026-ACA403',
                'user' => $student3,
                'dept' => 'teaching-academic',
                'category_index' => 3,
                'title' => 'Noise disruption from open rear doors in Hall C',
                'description' => 'Heavy foot traffic in the corridor outside Hall C makes it difficult to hear lectures during the 11:00 AM slot.',
                'status' => Complaint::STATUS_IN_PROGRESS,
                'days_ago' => 15,
                'response' => 'Floor proctors have been briefed to monitor the corridor and quiet-zone signage has been requested from facilities.',
                'rejection_reason' => null,
            ],
        ];

        foreach ($samples as $sample) {
            $department = $departments[$sample['dept']];
            /** @var ComplaintCategory $category */
            $category = $department->categories[$sample['category_index']];
            $admin = $department->admins->first();
            $createdAt = now()->subDays($sample['days_ago']);

            $complaint = Complaint::create([
                'tracking_id' => $sample['tracking_id'],
                'user_id' => $sample['user']->id,
                'department_id' => $department->id,
                'category_id' => $category->id,
                'title' => $sample['title'],
                'description' => $sample['description'],
                'status' => $sample['status'],
                'rejection_reason' => $sample['rejection_reason'],
                'resolved_at' => $sample['status'] === Complaint::STATUS_RESOLVED ? $createdAt->copy()->addDays(2) : null,
                'created_at' => $createdAt,
                'updated_at' => $sample['status'] === Complaint::STATUS_PENDING ? $createdAt : $createdAt->copy()->addDays(2),
            ]);

            ComplaintStatusHistory::create([
                'complaint_id' => $complaint->id,
                'changed_by' => $sample['user']->id,
                'old_status' => null,
                'new_status' => Complaint::STATUS_PENDING,
                'note' => 'Complaint submitted and automatically routed to ' . $department->department_name . '.',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            if ($sample['status'] !== Complaint::STATUS_PENDING && $admin) {
                $updatedAt = $createdAt->copy()->addDays(2);

                if (in_array($sample['status'], [Complaint::STATUS_RESOLVED, Complaint::STATUS_REJECTED], true)) {
                    ComplaintStatusHistory::create([
                        'complaint_id' => $complaint->id,
                        'changed_by' => $admin->id,
                        'old_status' => Complaint::STATUS_PENDING,
                        'new_status' => Complaint::STATUS_IN_PROGRESS,
                        'note' => 'Assigned for departmental review.',
                        'created_at' => $createdAt->copy()->addDay(),
                        'updated_at' => $createdAt->copy()->addDay(),
                    ]);

                    ComplaintStatusHistory::create([
                        'complaint_id' => $complaint->id,
                        'changed_by' => $admin->id,
                        'old_status' => Complaint::STATUS_IN_PROGRESS,
                        'new_status' => $sample['status'],
                        'note' => $sample['rejection_reason'] ?? $sample['response'],
                        'created_at' => $updatedAt,
                        'updated_at' => $updatedAt,
                    ]);
                } else {
                    ComplaintStatusHistory::create([
                        'complaint_id' => $complaint->id,
                        'changed_by' => $admin->id,
                        'old_status' => Complaint::STATUS_PENDING,
                        'new_status' => $sample['status'],
                        'note' => $sample['response'],
                        'created_at' => $updatedAt,
                        'updated_at' => $updatedAt,
                    ]);
                }

                ComplaintResponse::create([
                    'complaint_id' => $complaint->id,
                    'admin_id' => $admin->id,
                    'response' => $sample['response'],
                    'status_changed_to' => $sample['status'],
                    'created_at' => $updatedAt,
                    'updated_at' => $updatedAt,
                ]);

                if ($sample['user']->email === 'student@campusconnect.com' && $sample['days_ago'] < 35) {
                    $sample['user']->notify(new ComplaintStatusUpdated(
                        $complaint,
                        "Complaint {$sample['status']}",
                        "Your complaint ({$complaint->tracking_id}) status was updated to {$sample['status']} by {$department->department_name}."
                    ));
                }
            }
        }
    }
}
