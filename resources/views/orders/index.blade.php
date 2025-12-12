<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Orders
            </h2>
            <a href="{{ route('orders.create') }}" class="text-sm text-blue-600 hover:underline">New Order</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Customer</th>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Route</th>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Status</th>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Urgent</th>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($orders as $order)
                                <tr>
                                    <td class="px-3 py-2">
                                        <div class="font-semibold">{{ $order->customer->name }}</div>
                                        <div class="text-sm text-gray-500">#{{ $order->id }}</div>
                                    </td>
                                    <td class="px-3 py-2">{{ optional($order->route)->name ?? 'Unassigned' }}</td>
                                    <td class="px-3 py-2 capitalize">{{ $order->status }}</td>
                                    <td class="px-3 py-2">{{ $order->urgent ? 'Yes' : 'No' }}</td>
                                    <td class="px-3 py-2">
                                        <form method="POST" action="{{ route('orders.status', $order) }}" class="flex items-center space-x-2">
                                            @csrf
                                            <select name="status" class="rounded border-gray-300 text-sm">
                                                @foreach(['pending','loaded','delivered','completed'] as $status)
                                                    <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                                                @endforeach
                                            </select>
                                            <x-primary-button class="text-xs">Update</x-primary-button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $orders->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>

