<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Order
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('orders.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="customer_id" value="Customer" />
                            <select id="customer_id" name="customer_id" class="mt-1 w-full rounded border-gray-300" required>
                                <option value="">Select customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }} ({{ ucfirst($customer->category) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="delivery_route_id" value="Delivery Route" />
                            <select id="delivery_route_id" name="delivery_route_id" class="mt-1 w-full rounded border-gray-300">
                                <option value="">Unassigned</option>
                                @foreach($routes as $route)
                                    <option value="{{ $route->id }}">{{ $route->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-center mt-6">
                            <input id="urgent" name="urgent" type="checkbox" value="1" class="rounded border-gray-300">
                            <label for="urgent" class="ml-2 text-sm text-gray-700">Mark as urgent</label>
                        </div>
                    </div>
                    <div>
                        <x-input-label for="notes" value="Notes" />
                        <textarea id="notes" name="notes" class="mt-1 w-full rounded border-gray-300" rows="2"></textarea>
                    </div>

                    <div class="border-t pt-3">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-semibold">Items</h3>
                            <button type="button" id="add-item" class="text-sm text-blue-600">Add row</button>
                        </div>
                        <div id="order-items" class="space-y-3">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 item-row">
                                <div>
                                    <label class="text-sm text-gray-700">Gas Type</label>
                                    <select name="items[0][gas_type_id]" class="w-full rounded border-gray-300" required>
                                        <option value="">Select</option>
                                        @foreach($gasTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }} ({{ $type->weight_kg }}kg)</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="text-sm text-gray-700">Quantity</label>
                                    <input name="items[0][quantity]" type="number" min="1" class="w-full rounded border-gray-300" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <x-primary-button>Create Order</x-primary-button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const items = document.getElementById('order-items');
        const addItem = document.getElementById('add-item');
        let orderIndex = 1;
        addItem.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 md:grid-cols-3 gap-3 item-row';
            row.innerHTML = `
                <div>
                    <label class="text-sm text-gray-700">Gas Type</label>
                    <select name="items[${orderIndex}][gas_type_id]" class="w-full rounded border-gray-300" required>
                        <option value="">Select</option>
                        @foreach($gasTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }} ({{ $type->weight_kg }}kg)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm text-gray-700">Quantity</label>
                    <input name="items[${orderIndex}][quantity]" type="number" min="1" class="w-full rounded border-gray-300" required>
                </div>
            `;
            items.appendChild(row);
            orderIndex++;
        });
    </script>
</x-app-layout>

