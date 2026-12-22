<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markRead(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->where('id', $id)->first();

        if ($notification) {
            $notification->markAsRead();

            $complaintId = $notification->data['complaint_id'] ?? null;
            if ($complaintId) {
                $user = $request->user();
                if ($user->isSuperAdmin()) {
                    return redirect()->route('superadmin.complaints.show', $complaintId);
                }
                if ($user->isDeptAdmin()) {
                    return redirect()->route('admin.complaints.show', $complaintId);
                }

                return redirect()->route('student.complaints.show', $complaintId);
            }
        }

        return back();
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'All notifications marked as read.');
    }
}
