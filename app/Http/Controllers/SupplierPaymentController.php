<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\SupplierPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierPaymentController extends Controller
{
    public function create(Request $request): View
    {
        return view('supplier_payments.create', [
            'purchaseOrders' => PurchaseOrder::with('supplier')->orderByDesc('id')->get(),
            'selectedPo' => $request->query('purchase_order_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'purchase_order_id' => ['required', 'exists:purchase_orders,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_date' => ['nullable', 'date'],
            'mode' => ['required', 'in:cheque'],
            'reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        SupplierPayment::create($data);

        return redirect()->route('purchase-orders.show', $data['purchase_order_id'])
            ->with('success', 'Payment recorded.');
    }
}

