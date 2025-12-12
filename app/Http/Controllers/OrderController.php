<?php

namespace App\Http\Controllers;

use App\Models\CategoryPrice;
use App\Models\Customer;
use App\Models\CustomerPrice;
use App\Models\DeliveryRoute;
use App\Models\GasType;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('orders.index', [
            'orders' => Order::with(['customer', 'route'])->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('orders.create', [
            'customers' => Customer::orderBy('name')->get(),
            'gasTypes' => GasType::orderBy('name')->get(),
            'routes' => DeliveryRoute::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'delivery_route_id' => ['nullable', 'exists:delivery_routes,id'],
            'urgent' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.gas_type_id' => ['required', 'exists:gas_types,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $order = Order::create([
            'customer_id' => $data['customer_id'],
            'delivery_route_id' => $data['delivery_route_id'] ?? null,
            'urgent' => $data['urgent'] ?? false,
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
        ]);

        $customer = Customer::find($data['customer_id']);
        $total = 0;
        foreach ($data['items'] as $item) {
            $unitPrice = $this->resolvePrice($customer, $item['gas_type_id']);
            $lineTotal = $unitPrice * $item['quantity'];
            OrderItem::create([
                'order_id' => $order->id,
                'gas_type_id' => $item['gas_type_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ]);
            $total += $lineTotal;
        }

        $customer->increment('outstanding_balance', $total);

        return redirect()->route('orders.index')->with('success', 'Order created.');
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,loaded,delivered,completed'],
        ]);
        $order->update($data);
        return back()->with('success', 'Order status updated.');
    }

    private function resolvePrice(Customer $customer, int $gasTypeId): float
    {
        $customPrice = CustomerPrice::where('customer_id', $customer->id)
            ->where('gas_type_id', $gasTypeId)
            ->value('price_per_unit');
        if ($customPrice !== null) {
            return (float) $customPrice;
        }

        $categoryPrice = CategoryPrice::where('category', $customer->category)
            ->where('gas_type_id', $gasTypeId)
            ->value('price_per_unit');

        return (float) ($categoryPrice ?? 0);
    }
}

