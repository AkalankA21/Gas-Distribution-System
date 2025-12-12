<?php

namespace App\Http\Controllers;

use App\Models\GasType;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\SupplierRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PurchaseOrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $query = PurchaseOrder::with('supplier')->latest();
        if ($status) {
            $query->where('status', $status);
        }

        return view('purchase_orders.index', [
            'purchaseOrders' => $query->paginate(10),
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('purchase_orders.create', [
            'suppliers' => Supplier::orderBy('name')->get(),
            'gasTypes' => GasType::where('active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'expected_date' => ['nullable', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.gas_type_id' => ['required', 'exists:gas_types,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $po = PurchaseOrder::create([
            'supplier_id' => $data['supplier_id'],
            'po_number' => $this->generatePoNumber(),
            'status' => 'pending',
            'expected_date' => $data['expected_date'] ?? null,
        ]);

        $total = 0;
        foreach ($data['items'] as $item) {
            $rate = SupplierRate::where('supplier_id', $po->supplier_id)
                ->where('gas_type_id', $item['gas_type_id'])
                ->value('price_per_unit') ?? 0;
            $lineTotal = $item['quantity'] * $rate;

            PurchaseOrderItem::create([
                'purchase_order_id' => $po->id,
                'gas_type_id' => $item['gas_type_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $rate,
                'line_total' => $lineTotal,
            ]);
            $total += $lineTotal;
        }

        $po->update(['total_amount' => $total]);

        return redirect()->route('purchase-orders.index')
            ->with('success', 'Purchase order created.');
    }

    public function show(PurchaseOrder $purchaseOrder): View
    {
        $purchaseOrder->load(['supplier', 'items.gasType', 'payments']);
        return view('purchase_orders.show', [
            'purchaseOrder' => $purchaseOrder,
        ]);
    }

    public function approve(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $purchaseOrder->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Purchase order approved.');
    }

    public function complete(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $purchaseOrder->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return back()->with('success', 'Purchase order completed.');
    }

    private function generatePoNumber(): string
    {
        $count = PurchaseOrder::count() + 1;
        return 'PO-' . now()->format('Ymd') . '-' . str_pad((string) $count, 4, '0', STR_PAD_LEFT);
    }
}

