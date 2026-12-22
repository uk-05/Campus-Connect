<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComplaintResponseRequest;
use App\Http\Requests\UpdateComplaintStatusRequest;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\ComplaintResponse;
use App\Models\ComplaintStatusHistory;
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
        $admin = $request->user()->load('department');
        $departmentId = (int) $admin->department_id;

        $stats = $this->analytics->summaryCounts($departmentId);
        $statusChart = $this->analytics->statusDistribution($departmentId);
        $trendChart = $this->analytics->complaintsOverTime($departmentId, 6);
        $categoryChart = $this->analytics->categoryBreakdown($departmentId);

        $recentComplaints = Complaint::with(['student', 'category'])
            ->where('department_id', $departmentId)
            ->latest()
            ->take(8)
            ->get();

        $notifications = $admin->notifications()->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'admin',
            'stats',
            'statusChart',
            'trendChart',
            'categoryChart',
            'recentComplaints',
            'notifications'
        ));
    }

    public function index(Request $request): View
    {
        $admin = $request->user()->load('department');
        $departmentId = (int) $admin->department_id;

        $query = Complaint::with(['student', 'category', 'department'])
            ->where('department_id', $departmentId);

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

        $complaints = $query->paginate(12)->withQueryString();
        $categories = ComplaintCategory::where('department_id', $departmentId)->orderBy('category_name')->get();
        $statuses = Complaint::STATUSES;

        return view('admin.complaints.index', compact('admin', 'complaints', 'categories', 'statuses'));
    }

    public function show(Complaint $complaint): View
    {
        $this->authorize('view', $complaint);

        $complaint->load([
            'student',
            'department',
            'category',
            'responses.admin',
            'statusHistories.changer',
        ]);

        return view('admin.complaints.show', [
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
                ?: ($responseText !== '' ? $responseText : "Status changed from {$oldStatus} to {$newStatus}.");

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
            "Your complaint ({$complaint->tracking_id}) was updated from {$oldStatus} to {$newStatus} by {$complaint->department->department_name}."
        ));

        return back()->with('success', "Complaint status updated to {$newStatus}.");
    }

    public function storeResponse(StoreComplaintResponseRequest $request, Complaint $complaint): RedirectResponse
    {
        $this->authorize('respond', $complaint);

        $admin = $request->user();
        $validated = $request->validated();

        ComplaintResponse::create([
            'complaint_id' => $complaint->id,
            'admin_id' => $admin->id,
            'response' => $validated['response'],
            'status_changed_to' => null,
        ]);

        $complaint->student->notify(new ComplaintStatusUpdated(
            $complaint,
            'New Administrator Response',
            "{$complaint->department->department_name} posted a new remark on your complaint ({$complaint->tracking_id}).",
            'new_response'
        ));

        return back()->with('success', 'Response posted and student notified.');
    }

    public function analytics(Request $request): View
    {
        $admin = $request->user()->load('department');
        $departmentId = (int) $admin->department_id;

        $stats = $this->analytics->summaryCounts($departmentId);
        $statusChart = $this->analytics->statusDistribution($departmentId);
        $trendChart = $this->analytics->complaintsOverTime($departmentId, 6);
        $categoryChart = $this->analytics->categoryBreakdown($departmentId);

        return view('admin.analytics', compact(
            'admin',
            'stats',
            'statusChart',
            'trendChart',
            'categoryChart'
        ));
    }
}
