<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryRoute extends Model
{
    protected $fillable = [
        'name',
        'driver_name',
        'assistant_name',
        'planned_start',
        'actual_start',
        'actual_end',
        'status',
    ];

    protected $casts = [
        'planned_start' => 'datetime',
        'actual_start' => 'datetime',
        'actual_end' => 'datetime',
    ];

    public function stops(): HasMany
    {
        return $this->hasMany(RouteStop::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}

