<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareLog extends Model
{
    protected $fillable = [
        'resident_id',
        'task_id',
        'created_by',
        'log_info',
        'meta_info',
    ];

    protected $casts = [
        'log_info' => 'array',
        'meta_info' => 'array',
    ];

    /* ---------------- RELATIONSHIPS ---------------- */

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

