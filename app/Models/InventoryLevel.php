<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryLevel extends Model
{
    protected $fillable = [
        'gas_type_id',
        'full_cylinders',
        'empty_cylinders',
    ];

    protected $casts = [
        'full_cylinders' => 'integer',
        'empty_cylinders' => 'integer',
    ];

    public function gasType(): BelongsTo
    {
        return $this->belongsTo(GasType::class);
    }
}

