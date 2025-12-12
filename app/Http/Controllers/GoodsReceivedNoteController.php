<?php

namespace App\Http\Controllers;

use App\Models\GasType;
use App\Models\GoodsReceivedNote;
use App\Models\GrnItem;
use App\Models\InventoryLevel;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GoodsReceivedNoteController extends Controller
{
    public function create(Request $request): View
    {
        $selectedPo = $request->query('purchase_order_id');
        $purchaseOrder = $selectedPo
            ? PurchaseOrder::with('items.gasType')->find($selectedPo)
            : null;

        return view('grns.create', [
            'purchaseOrders' => PurchaseOrder::with('supplier')
                ->whereIn('status', ['approved', 'partial'])
                ->orderByDesc('id')
                ->get(),
            'selectedPo' => $selectedPo,
            'purchaseOrder' => $purchaseOrder,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'purchase_order_id' => ['required', 'exists:purchase_orders,id'],
            'remarks' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.purchase_order_item_id' => ['required', 'exists:purchase_order_items,id'],
            'items.*.received_qty' => ['required', 'integer', 'min:0'],
            'items.*.damaged_qty' => ['nullable', 'integer', 'min:0'],
        ]);

        $purchaseOrder = PurchaseOrder::with('items')->findOrFail($data['purchase_order_id']);

        $grn = GoodsReceivedNote::create([
            'supplier_id' => $purchaseOrder->supplier_id,
            'purchase_order_id' => $purchaseOrder->id,
            'status' => 'approved',
            'approved_at' => now(),
            'remarks' => $data['remarks'] ?? null,
        ]);

        foreach ($data['items'] as $item) {
            $poItem = $purchaseOrder->items->firstWhere('id', $item['purchase_order_item_id']);
            if (!$poItem) {
                continue;
            }
            $received = (int) $item['received_qty'];
            $damaged = (int) ($item['damaged_qty'] ?? 0);
            $short = max($poItem->quantity - $poItem->received_quantity - $received, 0);

            GrnItem::create([
                'goods_received_note_id' => $grn->id,
                'purchase_order_item_id' => $poItem->id,
                'gas_type_id' => $poItem->gas_type_id,
                'ordered_qty' => $poItem->quantity,
                'received_qty' => $received,
                'damaged_qty' => $damaged,
                'short_qty' => $short,
            ]);

            $poItem->increment('received_quantity', $received);

            // update stock for full cylinders
            InventoryLevel::firstOrCreate(
                ['gas_type_id' => $poItem->gas_type_id],
                ['full_cylinders' => 0, 'empty_cylinders' => 0]
            )->increment('full_cylinders', $received);
        }

        $this->updatePurchaseOrderStatus($purchaseOrder);

        return redirect()->route('purchase-orders.show', $purchaseOrder->id)
            ->with('success', 'GRN saved and stock updated.');
    }

    protected function updatePurchaseOrderStatus(PurchaseOrder $purchaseOrder): void
    {
        $purchaseOrder->load('items');
        $fullyReceived = $purchaseOrder->items->every(
            fn (PurchaseOrderItem $item) => $item->received_quantity >= $item->quantity
        );
        $partiallyReceived = $purchaseOrder->items->contains(
            fn (PurchaseOrderItem $item) => $item->received_quantity > 0 && $item->received_quantity < $item->quantity
        );

        if ($fullyReceived) {
            $purchaseOrder->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);
        } elseif ($partiallyReceived) {
            $purchaseOrder->update(['status' => 'partial']);
        }
    }
}

