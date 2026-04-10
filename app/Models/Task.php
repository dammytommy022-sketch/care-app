<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{

    protected $fillable = [
        'resident_id',
        'assigned_to',
        'task_info',
        'schedule_info',
        'meta_info',
        'status',
        'completed_at',
    ];

    protected $casts = [
        'task_info'     => 'array',
        'schedule_info' => 'array',
        'meta_info'     => 'array',
        'completed_at'  => 'datetime',
    ];


    protected $appends = [
        'title',
        'status', 
        'priority',
        'due_date',
        'due_time',
        'resident_name',
        'assigned_to_name',
    ];

    /* ---------------- RELATIONSHIPS ---------------- */

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /* ---------------- COMPUTED ---------------- */

    public function getTitleAttribute()
    {
        return $this->task_info['title'] ?? 'Task';
    }

    public function getStatusAttribute()
    {
        return $this->task_info['status'] ?? 'pending';
    }

    public function getPriorityAttribute()
    {
        return $this->meta_info['priority'] ?? 'normal';
    }

    public function getDueDateAttribute()
    {
        return $this->schedule_info['due_date'] ?? null;
    }

    public function getDueTimeAttribute()
    {
        return $this->schedule_info['due_time'] ?? null;
    }

    public function getResidentNameAttribute()
    {
        return $this->resident?->full_name;
    }

    public function getAssignedToNameAttribute()
    {
        return $this->assignedUser?->name;
    }
}
