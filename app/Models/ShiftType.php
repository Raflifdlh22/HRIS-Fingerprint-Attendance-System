<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Relations\hasMany;

class ShiftType extends Model
{
    protected $fillable = [
        'name',
        'code',
        'start_time',
        'end_time',
        'break_hours',
        'work_hours',
        'type',
        'description',
        'settings',
        'is_active'
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'settings' => 'array',
        'is_active' => 'boolean',
    ];

    // public function schedules(): HasMany
    // {
    //     return $this->hasMany(Schedule::class);
    // }
}
