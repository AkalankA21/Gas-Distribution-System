<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Goods Received Note
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET">
                    <label class="text-sm text-gray-700">Select Purchase Order</label>
                    <select name="purchase_order_id" class="rounded border-gray-300" onchange="this.form.submit()">
                        <option value="">Choose PO</option>
                        @foreach($purchaseOrders as $po)
                            <option value="{{ $po->id }}" @selected($selectedPo == $po->id)>{{ $po->po_number }} - {{ $po->supplier->name }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            @if($purchaseOrder)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <form method="POST" action="{{ route('grns.store') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="purchase_order_id" value="{{ $purchaseOrder->id }}">
                        <div>
                            <x-input-label for="remarks" value="Remarks" />
                            <textarea id="remarks" name="remarks" class="mt-1 w-full rounded border-gray-300" rows="2"></textarea>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Gas Type</th>
                                        <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Ordered</th>
                                        <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Received</th>
                                        <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Damaged/Rejected</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($purchaseOrder->items as $index => $item)
                                        <tr>
                                            <td class="px-3 py-2">
                                                {{ $item->gasType->name }}
                                                <input type="hidden" name="items[{{ $index }}][purchase_order_item_id]" value="{{ $item->id }}">
                                            </td>
                                            <td class="px-3 py-2">{{ $item->quantity }}</td>
                                            <td class="px-3 py-2">
                                                <input type="number" min="0" name="items[{{ $index }}][received_qty]" class="w-24 rounded border-gray-300" required>
                                            </td>
                                            <td class="px-3 py-2">
                                                <input type="number" min="0" name="items[{{ $index }}][damaged_qty]" class="w-24 rounded border-gray-300">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <x-primary-button>Save & Approve</x-primary-button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

