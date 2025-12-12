<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierRate extends Model
{
    protected $fillable = [
        'supplier_id',
        'gas_type_id',
        'price_per_unit',
    ];

    protected $casts = [
        'price_per_unit' => 'float',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function gasType(): BelongsTo
    {
        return $this->belongsTo(GasType::class);
    }
}

