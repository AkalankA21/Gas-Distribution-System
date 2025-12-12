<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                PO {{ $purchaseOrder->po_number }}
            </h2>
            <div class="space-x-2">
                @if($purchaseOrder->status === 'pending')
                    <form method="POST" action="{{ route('purchase-orders.approve', $purchaseOrder) }}" class="inline">
                        @csrf
                        <x-primary-button>Approve</x-primary-button>
                    </form>
                @endif
                @if(in_array($purchaseOrder->status, ['approved','partial']) && $purchaseOrder->items->every(fn($i) => $i->received_quantity >= $i->quantity))
                    <form method="POST" action="{{ route('purchase-orders.complete', $purchaseOrder) }}" class="inline">
                        @csrf
                        <x-secondary-button>Mark Completed</x-secondary-button>
                    </form>
                @endif
                <a href="{{ route('grns.create', ['purchase_order_id' => $purchaseOrder->id]) }}" class="text-sm text-blue-600">Receive (GRN)</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <div class="font-semibold">Supplier</div>
                        <div>{{ $purchaseOrder->supplier->name }}</div>
                    </div>
                    <div>
                        <div class="font-semibold">Status</div>
                        <div class="capitalize">{{ $purchaseOrder->status }}</div>
                    </div>
                    <div>
                        <div class="font-semibold">Total</div>
                        <div>{{ number_format($purchaseOrder->total_amount, 2) }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="font-semibold mb-2">Items</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Gas Type</th>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Qty</th>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Received</th>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Unit Price</th>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($purchaseOrder->items as $item)
                            <tr>
                                <td class="px-3 py-2">{{ $item->gasType->name }}</td>
                                <td class="px-3 py-2">{{ $item->quantity }}</td>
                                <td class="px-3 py-2">{{ $item->received_quantity }}</td>
                                <td class="px-3 py-2">{{ number_format($item->unit_price, 2) }}</td>
                                <td class="px-3 py-2">{{ number_format($item->line_total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold">Payments & Ledger</h3>
                    <a href="{{ route('payments.create', ['purchase_order_id' => $purchaseOrder->id]) }}" class="text-sm text-blue-600">Add payment</a>
                </div>
                @php
                    $paid = $purchaseOrder->payments->sum('amount');
                    $balance = $purchaseOrder->total_amount - $paid;
                @endphp
                <div class="mt-2 text-sm">
                    <div>Total PO: {{ number_format($purchaseOrder->total_amount, 2) }}</div>
                    <div>Paid: {{ number_format($paid, 2) }}</div>
                    <div>Balance: {{ number_format($balance, 2) }}</div>
                    @if($paid > $purchaseOrder->total_amount)
                        <div class="text-red-600">Overpayment: {{ number_format($paid - $purchaseOrder->total_amount, 2) }}</div>
                    @endif
                </div>
                <table class="min-w-full divide-y divide-gray-200 mt-4">
                    <thead>
                        <tr>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Date</th>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Amount</th>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Mode</th>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Reference</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($purchaseOrder->payments as $payment)
                            <tr>
                                <td class="px-3 py-2">{{ optional($payment->payment_date)->format('Y-m-d') }}</td>
                                <td class="px-3 py-2">{{ number_format($payment->amount, 2) }}</td>
                                <td class="px-3 py-2">{{ ucfirst($payment->mode) }}</td>
                                <td class="px-3 py-2">{{ $payment->reference }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

