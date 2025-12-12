<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplaintHistory extends Model
{
    use HasFactory;

    /**
     * Explicit table name because migration created 'complaint_history'
     */
    protected $table = 'complaint_history';

    protected $fillable = [
        'complaint_id',
        'user_id',
        'action',
        'old_value',
        'new_value',
        'description',
    ];

    /**
     * Get the complaint this history record belongs to
     */
    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    /**
     * Get the user who performed this action
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get readable action label
     */
    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            'created' => 'Laporan dibuat',
            'status_changed' => 'Status diubah',
            'commented' => 'Komentar ditambahkan',
            'assigned' => 'Ditugaskan ke admin',
            'response' => 'Tanggapan dari admin',
            default => $this->action,
        };
    }
}
