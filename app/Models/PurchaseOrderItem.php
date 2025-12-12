<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseOrderItem extends Model
{
    protected $fillable = [
        'purchase_order_id',
        'gas_type_id',
        'quantity',
        'received_quantity',
        'unit_price',
        'line_total',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'received_quantity' => 'integer',
        'unit_price' => 'float',
        'line_total' => 'float',
    ];

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function gasType(): BelongsTo
    {
        return $this->belongsTo(GasType::class);
    }

    public function grnItems(): HasMany
    {
        return $this->hasMany(GrnItem::class, 'purchase_order_item_id');
    }
}

