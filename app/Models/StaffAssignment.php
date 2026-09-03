<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffAssignment extends Model
{
    protected $fillable = [
        'building_id',
        'user_id',
        'role_in_building',
        'is_active',
        'shift_info',
    ];

    protected $casts = [
        'shift_info' => 'array',
        'is_active'  => 'boolean',
    ];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}