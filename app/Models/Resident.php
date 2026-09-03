<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Resident extends Model
{
     protected $fillable = [
        'resident_id',
        'basic_info',
        'guardian_info',
        'placement_info',
        'medical_info',
        'education_info',
        'behaviour_info',
        'social_family_info',
        'legal_safeguarding_info',
        'daily_living_info',
        'documents',
        'building_id',
    ];
    protected $casts = [
        'basic_info' => 'array',
        'guardian_info' => 'array',
        'placement_info' => 'array',
        'medical_info' => 'array',
        'education_info' => 'array',
        'behaviour_info' => 'array',
        'social_family_info' => 'array',
        'legal_safeguarding_info' => 'array',
        'daily_living_info' => 'array',
        'documents' => 'array',
        'medical_info->medical_conditions' => 'array',

    ];

    protected $appends = [
        'full_name',
        'status',
    ];

    /* ---------------- COMPUTED FIELDS ---------------- */

    public function getFullNameAttribute()
    {
        return $this->basic_info['full_name'] ?? null;
    }

    public function getStatusAttribute()
    {
        return $this->placement_info['status'] ?? 'active';
    }

    public function activities()
    {
        return $this->hasMany(\App\Models\Activity::class);
    }

    public function carePlans()
    {
        return $this->hasMany(CarePlan::class);
    }

    public function building(){
        return $this->belongsTo(Building::class);
    }

    public function careLogs()
    {
        return $this->hasMany(CareLog::class);
    }

    
}
