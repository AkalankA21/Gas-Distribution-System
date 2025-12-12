<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GasType extends Model
{
    protected $fillable = [
        'name',
        'weight_kg',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'weight_kg' => 'float',
    ];

    public function supplierRates(): HasMany
    {
        return $this->hasMany(SupplierRate::class);
    }

    public function inventory(): HasOne
    {
        return $this->hasOne(InventoryLevel::class);
    }
}

