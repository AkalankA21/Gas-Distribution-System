<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CategoryPrice extends Model
{
    protected $fillable = [
        'category',
        'gas_type_id',
        'price_per_unit',
    ];

    protected $casts = [
        'price_per_unit' => 'float',
    ];

    public function gasType(): BelongsTo
    {
        return $this->belongsTo(GasType::class);
    }
}

