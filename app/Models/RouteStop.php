<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RouteStop extends Model
{
    protected $fillable = [
        'delivery_route_id',
        'customer_id',
        'sequence',
        'planned_time',
        'actual_time',
        'status',
        'notes',
    ];

    protected $casts = [
        'planned_time' => 'datetime',
        'actual_time' => 'datetime',
        'sequence' => 'integer',
    ];

    public function route(): BelongsTo
    {
        return $this->belongsTo(DeliveryRoute::class, 'delivery_route_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}

