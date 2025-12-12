<?php

namespace App\Helpers;

use App\Models\Notification;

class NotificationHelper
{
    /**
     * Create a status changed notification
     */
    public static function notifyStatusChange($complaint, $oldStatus, $newStatus, $message = null)
    {
        Notification::create([
            'user_id' => $complaint->user_id,
            'complaint_id' => $complaint->id,
            'title' => 'Status Laporan Berubah',
            'message' => $message ?? "Status laporan Anda telah berubah dari {$oldStatus} menjadi {$newStatus}",
            'type' => 'status_changed',
        ]);
    }

    /**
     * Create a new comment notification
     */
    public static function notifyNewComment($complaint, $commenterName, $preview)
    {
        Notification::create([
            'user_id' => $complaint->user_id,
            'complaint_id' => $complaint->id,
            'title' => 'Balasan dari Admin',
            'message' => "{$commenterName}: {$preview}",
            'type' => 'new_comment',
        ]);
    }

    /**
     * Create an assigned notification
     */
    public static function notifyAssigned($complaint, $adminName)
    {
        Notification::create([
            'user_id' => $complaint->user_id,
            'complaint_id' => $complaint->id,
            'title' => 'Laporan Ditugaskan',
            'message' => "Laporan Anda telah ditugaskan kepada {$adminName}",
            'type' => 'assigned',
        ]);
    }

    /**
     * Get unread notification count for user
     */
    public static function getUnreadCount($user)
    {
        return $user->notifications()->where('is_read', false)->count();
    }

    /**
     * Mark all notifications as read for user
     */
    public static function markAllAsRead($user)
    {
        $user->notifications()
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }
}
