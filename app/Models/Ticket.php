<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    // Status Constants
    const STATUS_OPEN = 'open';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_WAITING = 'waiting';
    const STATUS_RESOLVED = 'resolved';
    const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'title', 
        'description', 
        'status', 
        'priority', 
        'category', 
        'user_id', 
        'assigned_to',
        'resolved_at',
        'sla_policy_id',
        'response_due_at',
        'resolution_due_at',
        'is_response_breached',
        'is_resolution_breached',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
        'response_due_at' => 'datetime',
        'resolution_due_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedAgent()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function messages()
    {
        return $this->hasMany(TicketMessage::class);
    }

    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(TicketActivityLog::class)->orderBy('created_at', 'desc');
    }

    public function slaPolicy()
    {
        return $this->belongsTo(\App\Models\SlaPolicy::class);
    }

    // Helper Methods for Status
    public function isOpen()
    {
        return $this->status === self::STATUS_OPEN;
    }

    public function isResolved()
    {
        return $this->status === self::STATUS_RESOLVED || $this->status === self::STATUS_CLOSED;
    }

    public function canTransitionTo($newStatus)
    {
        $transitions = [
            self::STATUS_OPEN => [self::STATUS_IN_PROGRESS, self::STATUS_CLOSED],
            self::STATUS_IN_PROGRESS => [self::STATUS_WAITING, self::STATUS_RESOLVED, self::STATUS_OPEN],
            self::STATUS_WAITING => [self::STATUS_IN_PROGRESS, self::STATUS_RESOLVED],
            self::STATUS_RESOLVED => [self::STATUS_CLOSED, self::STATUS_OPEN],
            self::STATUS_CLOSED => [self::STATUS_OPEN],
        ];

        return in_array($newStatus, $transitions[$this->status] ?? []);
    }

    public function logActivity($eventType, $description, $user = null, $metadata = null)
    {
        return$this->activityLogs()->create([
            'user_id' => $user?->id ?? auth()->id(),
            'event_type' => $eventType,
            'description' => $description,
            'metadata' => $metadata,
        ]);
    }
}
