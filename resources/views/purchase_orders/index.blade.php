<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Purchase Orders
            </h2>
            <a href="{{ route('purchase-orders.create') }}" class="text-sm text-blue-600 hover:underline">New PO</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                <form method="GET" class="flex items-center space-x-3">
                    <label class="text-sm text-gray-700">Status</label>
                    <select name="status" class="rounded border-gray-300" onchange="this.form.submit()">
                        <option value="">All</option>
                        @foreach(['pending','approved','partial','completed'] as $s)
                            <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">PO #</th>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Supplier</th>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Status</th>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Total</th>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Created</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($purchaseOrders as $po)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2">
                                        <a class="text-blue-600 hover:underline" href="{{ route('purchase-orders.show', $po) }}">{{ $po->po_number }}</a>
                                    </td>
                                    <td class="px-3 py-2">{{ $po->supplier->name }}</td>
                                    <td class="px-3 py-2 capitalize">{{ $po->status }}</td>
                                    <td class="px-3 py-2">{{ number_format($po->total_amount, 2) }}</td>
                                    <td class="px-3 py-2 text-sm text-gray-600">{{ $po->created_at->format('Y-m-d') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $purchaseOrders->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

