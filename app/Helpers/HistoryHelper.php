<?php

namespace App\Helpers;

use App\Models\ComplaintHistory;

class HistoryHelper
{
    /**
     * Record complaint creation
     */
    public static function recordCreated($complaint, $user)
    {
        ComplaintHistory::create([
            'complaint_id' => $complaint->id,
            'user_id' => $user->id,
            'action' => 'created',
            'description' => 'Laporan dibuat oleh masyarakat',
        ]);
    }

    /**
     * Record status change
     */
    public static function recordStatusChange($complaint, $user, $oldStatus, $newStatus, $description = null)
    {
        ComplaintHistory::create([
            'complaint_id' => $complaint->id,
            'user_id' => $user->id,
            'action' => 'status_changed',
            'old_value' => $oldStatus,
            'new_value' => $newStatus,
            'description' => $description,
        ]);
    }

    /**
     * Record assignment
     */
    public static function recordAssignment($complaint, $user, $oldAdminName, $newAdminName)
    {
        ComplaintHistory::create([
            'complaint_id' => $complaint->id,
            'user_id' => $user->id,
            'action' => 'assigned',
            'old_value' => $oldAdminName,
            'new_value' => $newAdminName,
        ]);
    }

    /**
     * Record comment
     */
    public static function recordComment($complaint, $user, $commentPreview)
    {
        ComplaintHistory::create([
            'complaint_id' => $complaint->id,
            'user_id' => $user->id,
            'action' => 'commented',
            'description' => $commentPreview,
        ]);
    }

    /**
     * Record archival
     */
    public static function recordArchive($complaint, $user)
    {
        ComplaintHistory::create([
            'complaint_id' => $complaint->id,
            'user_id' => $user->id,
            'action' => 'archived',
        ]);
    }

    /**
     * Record cancellation
     */
    public static function recordCancellation($complaint, $user)
    {
        ComplaintHistory::create([
            'complaint_id' => $complaint->id,
            'user_id' => $user->id,
            'action' => 'cancelled',
            'description' => 'Laporan dibatalkan oleh masyarakat',
        ]);
    }
}
