<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrnItem extends Model
{
    protected $fillable = [
        'goods_received_note_id',
        'purchase_order_item_id',
        'gas_type_id',
        'ordered_qty',
        'received_qty',
        'damaged_qty',
        'short_qty',
    ];

    protected $casts = [
        'ordered_qty' => 'integer',
        'received_qty' => 'integer',
        'damaged_qty' => 'integer',
        'short_qty' => 'integer',
    ];

    public function grn(): BelongsTo
    {
        return $this->belongsTo(GoodsReceivedNote::class, 'goods_received_note_id');
    }

    public function purchaseOrderItem(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrderItem::class);
    }

    public function gasType(): BelongsTo
    {
        return $this->belongsTo(GasType::class);
    }
}

