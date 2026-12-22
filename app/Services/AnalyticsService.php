<?php

namespace App\Services;

use App\Models\Complaint;
use App\Models\Department;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function summaryCounts(?int $departmentId = null, ?int $userId = null): array
    {
        $query = Complaint::query();

        if ($departmentId !== null) {
            $query->where('department_id', $departmentId);
        }

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        $rows = (clone $query)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $pending = (int) ($rows[Complaint::STATUS_PENDING] ?? 0);
        $inProgress = (int) ($rows[Complaint::STATUS_IN_PROGRESS] ?? 0);
        $resolved = (int) ($rows[Complaint::STATUS_RESOLVED] ?? 0);
        $rejected = (int) ($rows[Complaint::STATUS_REJECTED] ?? 0);
        $total = $pending + $inProgress + $resolved + $rejected;

        return [
            'total' => $total,
            'pending' => $pending,
            'in_progress' => $inProgress,
            'resolved' => $resolved,
            'rejected' => $rejected,
            'resolution_rate' => $total > 0 ? round(($resolved / $total) * 100, 1) : 0.0,
        ];
    }

    public function statusDistribution(?int $departmentId = null): array
    {
        $counts = $this->summaryCounts($departmentId);

        return [
            'labels' => [
                Complaint::STATUS_PENDING,
                Complaint::STATUS_IN_PROGRESS,
                Complaint::STATUS_RESOLVED,
                Complaint::STATUS_REJECTED,
            ],
            'data' => [
                $counts['pending'],
                $counts['in_progress'],
                $counts['resolved'],
                $counts['rejected'],
            ],
        ];
    }

    public function departmentComparison(): array
    {
        $departments = Department::query()
            ->withCount([
                'complaints',
                'complaints as pending_count' => fn (Builder $q) => $q->where('status', Complaint::STATUS_PENDING),
                'complaints as in_progress_count' => fn (Builder $q) => $q->where('status', Complaint::STATUS_IN_PROGRESS),
                'complaints as resolved_count' => fn (Builder $q) => $q->where('status', Complaint::STATUS_RESOLVED),
                'complaints as rejected_count' => fn (Builder $q) => $q->where('status', Complaint::STATUS_REJECTED),
            ])
            ->orderBy('department_name')
            ->get();

        return [
            'departments' => $departments,
            'labels' => $departments->pluck('department_name')->map(
                fn (string $name) => str_replace(' Administration', '', $name)
            )->values()->all(),
            'totals' => $departments->pluck('complaints_count')->map(fn ($v) => (int) $v)->values()->all(),
            'resolved' => $departments->pluck('resolved_count')->map(fn ($v) => (int) $v)->values()->all(),
        ];
    }

    public function complaintsOverTime(?int $departmentId = null, int $months = 6): array
    {
        $start = now()->subMonths($months - 1)->startOfMonth();

        $query = Complaint::query()->where('created_at', '>=', $start);

        if ($departmentId !== null) {
            $query->where('department_id', $departmentId);
        }

        $driver = DB::getDriverName();
        $monthExpr = $driver === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";

        $monthlyCounts = $query
            ->select(DB::raw("{$monthExpr} as ym"), DB::raw('COUNT(*) as total'))
            ->groupBy('ym')
            ->orderBy('ym')
            ->pluck('total', 'ym');

        $labels = [];
        $data = [];

        for ($i = 0; $i < $months; $i++) {
            $month = Carbon::now()->subMonths($months - 1 - $i)->startOfMonth();
            $key = $month->format('Y-m');
            $labels[] = $month->format('M Y');
            $data[] = (int) ($monthlyCounts[$key] ?? 0);
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    public function categoryBreakdown(int $departmentId): array
    {
        $rows = DB::table('complaint_categories')
            ->leftJoin('complaints', 'complaint_categories.id', '=', 'complaints.category_id')
            ->where('complaint_categories.department_id', $departmentId)
            ->select(
                'complaint_categories.category_name',
                DB::raw('COUNT(complaints.id) as total'),
                DB::raw("SUM(CASE WHEN complaints.status = 'Resolved' THEN 1 ELSE 0 END) as resolved")
            )
            ->groupBy('complaint_categories.id', 'complaint_categories.category_name')
            ->orderBy('complaint_categories.category_name')
            ->get();

        return [
            'labels' => $rows->pluck('category_name')->values()->all(),
            'totals' => $rows->pluck('total')->map(fn ($v) => (int) $v)->values()->all(),
            'resolved' => $rows->pluck('resolved')->map(fn ($v) => (int) $v)->values()->all(),
        ];
    }
}
