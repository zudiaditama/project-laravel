<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'address',
        'phone',
        'status',
        'admin_response',
        'assigned_to',
        'processed_at',
        'resolved_at',
        'is_archived',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
        'resolved_at' => 'datetime',
        'is_archived' => 'boolean',
    ];

    /**
     * Get the user who created this complaint
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category of this complaint
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the admin assigned to this complaint
     */
    public function assignedAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get all media files for this complaint
     */
    public function media(): HasMany
    {
        return $this->hasMany(ComplaintMedia::class);
    }

    /**
     * Get all comments for this complaint
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Get all notifications for this complaint
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Get the history of changes for this complaint
     */
    public function history(): HasMany
    {
        return $this->hasMany(ComplaintHistory::class)->orderBy('created_at', 'desc');
    }

    /**
     * Check if complaint can be edited
     */
    public function canBeEdited(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if complaint can be cancelled
     */
    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'processing']);
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu',
            'processing' => 'Diproses',
            'resolved' => 'Selesai',
            'rejected' => 'Ditolak',
            default => 'Unknown'
        };
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'yellow',
            'processing' => 'blue',
            'resolved' => 'green',
            'rejected' => 'red',
            default => 'gray'
        };
    }
}
