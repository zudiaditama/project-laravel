<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'complaint_id',
        'user_id',
        'content',
        'user_type',
    ];

    /**
     * Get the complaint this comment belongs to
     */
    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    /**
     * Get the user who created this comment
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if comment is from admin
     */
    public function isFromAdmin(): bool
    {
        return $this->user_type === 'admin';
    }

    /**
     * Check if comment is from citizen
     */
    public function isFromCitizen(): bool
    {
        return $this->user_type === 'citizen';
    }
}
