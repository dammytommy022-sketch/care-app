<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'resident_id',
        'activity_type',
        'activity_time',
        'meal_type',
        'meal_intake',
        'bathing_type',
        'toileting_type',
        'medication_name',
        'medication_dosage',
        'medication_route',
        'behavior_type',
        'mood',
        'assistance_level',
        'notes',
        'staff_name',
        'duration_minutes',
    ];

    protected $casts = [
        'activity_time' => 'datetime',
        'duration_minutes' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }
}
