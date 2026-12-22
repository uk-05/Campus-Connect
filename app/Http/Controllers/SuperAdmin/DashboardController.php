<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComplaintResponseRequest;
use App\Http\Requests\UpdateComplaintStatusRequest;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\ComplaintResponse;
use App\Models\ComplaintStatusHistory;
use App\Models\Department;
use App\Models\User;
use App\Notifications\ComplaintStatusUpdated;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly AnalyticsService $analytics) {}

    public function dashboard(): View
    {
        $stats = $this->analytics->summaryCounts();
        $departmentComparison = $this->analytics->departmentComparison();
        $statusChart = $this->analytics->statusDistribution();
        $trendChart = $this->analytics->complaintsOverTime(null, 6);

        $recentComplaints = Complaint::with(['student', 'department', 'category'])
            ->latest()
            ->take(8)
            ->get();

        $studentCount = User::where('role', User::ROLE_STUDENT)->count();
        $departmentCount = $departmentComparison['departments']->count();

        return view('superadmin.dashboard', compact(
            'stats',
            'departmentComparison',
            'statusChart',
            'trendChart',
            'recentComplaints',
            'studentCount',
            'departmentCount'
        ));
    }

    public function complaints(Request $request): View
    {
        $query = Complaint::with(['student', 'department', 'category']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('tracking_id', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($sq) use ($search) {
                        $sq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('student_id', 'like', "%{$search}%");
                    });
            });
        }

        if ($departmentId = $request->input('department_id')) {
            $query->where('department_id', $departmentId);
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'oldest' => $query->oldest(),
            'status' => $query->orderBy('status')->latest(),
            default => $query->latest(),
        };

        $complaints = $query->paginate(12)->withQueryString();
        $departments = Department::orderBy('department_name')->get();
        $categories = ComplaintCategory::with('department')->orderBy('category_name')->get();
        $statuses = Complaint::STATUSES;

        return view('superadmin.complaints.index', compact(
            'complaints',
            'departments',
            'categories',
            'statuses'
        ));
    }

    public function showComplaint(Complaint $complaint): View
    {
        $this->authorize('view', $complaint);

        $complaint->load([
            'student',
            'department',
            'category',
            'responses.admin',
            'statusHistories.changer',
        ]);

        return view('superadmin.complaints.show', [
            'complaint' => $complaint,
            'statuses' => Complaint::STATUSES,
        ]);
    }

    public function updateStatus(UpdateComplaintStatusRequest $request, Complaint $complaint): RedirectResponse
    {
        $this->authorize('updateStatus', $complaint);

        $admin = $request->user();
        $validated = $request->validated();
        $oldStatus = $complaint->status;
        $newStatus = $validated['status'];
        $responseText = trim((string) ($validated['response'] ?? ''));
        $rejectionReason = $newStatus === Complaint::STATUS_REJECTED
            ? trim((string) ($validated['rejection_reason'] ?? ''))
            : null;

        DB::transaction(function () use ($complaint, $admin, $oldStatus, $newStatus, $responseText, $rejectionReason) {
            $complaint->update([
                'status' => $newStatus,
                'rejection_reason' => $newStatus === Complaint::STATUS_REJECTED ? $rejectionReason : null,
                'resolved_at' => $newStatus === Complaint::STATUS_RESOLVED ? now() : null,
            ]);

            $note = $rejectionReason
                ?: ($responseText !== '' ? $responseText : "Status changed from {$oldStatus} to {$newStatus} by Super Administrator.");

            ComplaintStatusHistory::create([
                'complaint_id' => $complaint->id,
                'changed_by' => $admin->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'note' => $note,
            ]);

            $recordedResponse = $responseText !== '' ? $responseText : $rejectionReason;
            if ($recordedResponse) {
                ComplaintResponse::create([
                    'complaint_id' => $complaint->id,
                    'admin_id' => $admin->id,
                    'response' => $recordedResponse,
                    'status_changed_to' => $newStatus,
                ]);
            }
        });

        $complaint->student->notify(new ComplaintStatusUpdated(
            $complaint,
            "Complaint {$newStatus}",
            "Your complaint ({$complaint->tracking_id}) was updated from {$oldStatus} to {$newStatus} by Super Administrator."
        ));

        return back()->with('success', "Complaint status updated to {$newStatus}.");
    }

    public function storeResponse(StoreComplaintResponseRequest $request, Complaint $complaint): RedirectResponse
    {
        $this->authorize('respond', $complaint);

        $validated = $request->validated();

        ComplaintResponse::create([
            'complaint_id' => $complaint->id,
            'admin_id' => $request->user()->id,
            'response' => $validated['response'],
            'status_changed_to' => null,
        ]);

        $complaint->student->notify(new ComplaintStatusUpdated(
            $complaint,
            'New Administrator Response',
            "Super Administrator posted a new remark on your complaint ({$complaint->tracking_id}).",
            'new_response'
        ));

        return back()->with('success', 'Response posted and student notified.');
    }

    public function departments(): View
    {
        $comparison = $this->analytics->departmentComparison();
        $departments = $comparison['departments']->load(['categories', 'admins']);

        return view('superadmin.departments.index', compact('departments'));
    }

    public function analytics(): View
    {
        $stats = $this->analytics->summaryCounts();
        $departmentComparison = $this->analytics->departmentComparison();
        $statusChart = $this->analytics->statusDistribution();
        $trendChart = $this->analytics->complaintsOverTime(null, 6);

        return view('superadmin.analytics', compact(
            'stats',
            'departmentComparison',
            'statusChart',
            'trendChart'
        ));
    }
}
