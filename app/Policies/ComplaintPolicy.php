<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\User;

class ComplaintPolicy
{
    /**
     * Determine whether the user can view the complaint
     */
    public function view(User $user, Complaint $complaint): bool
    {
        // Admin can view any complaint
        if ($user->isAdmin()) {
            return true;
        }

        // Citizen can only view their own complaint
        return $user->id === $complaint->user_id;
    }

    /**
     * Determine whether the user can update the complaint
     */
    public function update(User $user, Complaint $complaint): bool
    {
        // Only the citizen who created it can edit, and only if pending
        if ($user->id === $complaint->user_id && $complaint->canBeEdited()) {
            return true;
        }

        // Admin can always update
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the complaint
     */
    public function delete(User $user, Complaint $complaint): bool
    {
        // Only citizen who created it can cancel
        if ($user->id === $complaint->user_id && $complaint->canBeCancelled()) {
            return true;
        }

        // Admin can delete
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the complaint
     */
    public function restore(User $user, Complaint $complaint): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the complaint
     */
    public function forceDelete(User $user, Complaint $complaint): bool
    {
        return $user->isAdmin();
    }
}
