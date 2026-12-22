<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Complaint extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'Pending';
    public const STATUS_IN_PROGRESS = 'In Progress';
    public const STATUS_RESOLVED = 'Resolved';
    public const STATUS_REJECTED = 'Rejected';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_IN_PROGRESS,
        self::STATUS_RESOLVED,
        self::STATUS_REJECTED,
    ];

    protected $fillable = [
        'tracking_id',
        'user_id',
        'department_id',
        'category_id',
        'title',
        'description',
        'attachment',
        'attachment_original_name',
        'status',
        'rejection_reason',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ComplaintCategory::class, 'category_id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(ComplaintResponse::class)->orderBy('created_at', 'desc');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ComplaintStatusHistory::class)->orderBy('created_at', 'asc');
    }

    public static function generateTrackingId(): string
    {
        $year = now()->format('Y');

        do {
            $random = strtoupper(Str::random(6));
            $trackingId = "CC-{$year}-{$random}";
        } while (self::where('tracking_id', $trackingId)->exists());

        return $trackingId;
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'badge-status-pending',
            self::STATUS_IN_PROGRESS => 'badge-status-progress',
            self::STATUS_RESOLVED => 'badge-status-resolved',
            self::STATUS_REJECTED => 'badge-status-rejected',
            default => 'bg-secondary',
        };
    }

    public function isImageAttachment(): bool
    {
        if (! $this->attachment) {
            return false;
        }

        $extension = strtolower(pathinfo($this->attachment, PATHINFO_EXTENSION));

        return in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
    }
}
