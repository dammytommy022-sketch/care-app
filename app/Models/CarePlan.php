<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarePlan extends Model
{
    protected $table = 'care_plans';

    protected $fillable = [
        'resident_id',
        'plan_info',
        'health_info',
        'risk_info',
        'review_info',
        'documents',
    ];

    protected $casts = [
        'plan_info' => 'array',
        'health_info' => 'array',
        'risk_info' => 'array',
        'review_info' => 'array',
        'documents' => 'array',
    ];

    

    protected $appends = [
        'title',
        'status',
        'review_date',
        'resident_name',
    ];

    /* ---------------- RELATIONSHIP ---------------- */

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    /* ---------------- COMPUTED FIELDS ---------------- */

    public function getTitleAttribute()
    {
        return $this->plan_info['title'] ?? 'Care Plan';
    }

    public function getStatusAttribute()
    {
        return $this->plan_info['status'] ?? 'active';
    }

    public function getReviewDateAttribute()
    {
        return $this->review_info['review_date'] ?? null;
    }

    public function getResidentNameAttribute()
    {
        return $this->resident?->full_name;
    }

    
}
