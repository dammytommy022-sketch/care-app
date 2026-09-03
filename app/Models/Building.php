<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'capacity',
        'address',
        'notes',
    ];

    public function assignments()
    {
        return $this->hasMany(StaffAssignment::class);
    }

    public function activeAssignments()
    {
        return $this->hasMany(StaffAssignment::class)->where('is_active', true);
    }

    public function residents()
    {
        return $this->hasMany(Resident::class);
    }

    public function isAtCapacity(): bool
    {
        if (!$this->capacity) return false;
        return $this->residents()->count() >= $this->capacity;
    }
}