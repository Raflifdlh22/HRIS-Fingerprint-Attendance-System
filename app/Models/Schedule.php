<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    protected $fillable = [
        'employee_id',
        'shift_type_id',
        'work_date',
    ];

    protected $casts = [
        'work_date' => 'date',
    ];

    public function shiftType()
    {
        return $this->belongsTo(ShiftType::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
