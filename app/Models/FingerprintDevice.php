<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FingerprintDevice extends Model
{
    protected $fillable = [
        'device_name',
        'serial_number',
        'ip_address',
        'port',
        'model',
        'status',
        'api_endpoint',
        'username',
        'password',
        'settings'
    ];

    protected $casts = [
        'settings' => 'array',
        'port' => 'integer',
    ];
}
