<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\User;

class ComplaintPolicy
{
    public function view(User $user, Complaint $complaint): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isDeptAdmin()) {
            return $user->department_id !== null
                && (int) $user->department_id === (int) $complaint->department_id;
        }

        return (int) $user->id === (int) $complaint->user_id;
    }

    public function create(User $user): bool
    {
        return $user->isStudent();
    }

    public function updateStatus(User $user, Complaint $complaint): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isDeptAdmin()) {
            return $user->department_id !== null
                && (int) $user->department_id === (int) $complaint->department_id;
        }

        return false;
    }

    public function respond(User $user, Complaint $complaint): bool
    {
        return $this->updateStatus($user, $complaint);
    }

    public function downloadAttachment(User $user, Complaint $complaint): bool
    {
        return $this->view($user, $complaint);
    }

    public function delete(User $user, Complaint $complaint): bool
    {
        return $user->isSuperAdmin();
    }
}
