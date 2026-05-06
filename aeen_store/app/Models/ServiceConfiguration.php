<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceConfiguration extends Model
{
    protected $fillable = [
        'driver',
        'is_active',
        'config_overrides',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'config_overrides' => 'array',
    ];
}
