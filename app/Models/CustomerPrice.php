<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerPrice extends Model
{
    protected $fillable = [
        'customer_id',
        'gas_type_id',
        'price_per_unit',
    ];

    protected $casts = [
        'price_per_unit' => 'float',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function gasType(): BelongsTo
    {
        return $this->belongsTo(GasType::class);
    }
}

