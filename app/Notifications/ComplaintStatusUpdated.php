<?php

namespace App\Notifications;

use App\Models\Complaint;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ComplaintStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(
        public Complaint $complaint,
        public string $title,
        public string $message,
        public string $type = 'status_updated'
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'complaint_id' => $this->complaint->id,
            'tracking_id' => $this->complaint->tracking_id,
            'status' => $this->complaint->status,
            'title' => $this->title,
            'message' => $this->message,
            'type' => $this->type,
        ];
    }
}
