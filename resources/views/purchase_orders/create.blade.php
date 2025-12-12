<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Purchase Order
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('purchase-orders.store') }}" id="po-form" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="supplier_id" value="Supplier" />
                            <select id="supplier_id" name="supplier_id" class="mt-1 block w-full rounded border-gray-300" required>
                                <option value="">Select supplier</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('supplier_id')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="expected_date" value="Expected Date" />
                            <x-text-input id="expected_date" name="expected_date" type="date" class="mt-1 block w-full" />
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-semibold">Items</h3>
                            <button type="button" id="add-row" class="text-sm text-blue-600">Add row</button>
                        </div>
                        <div id="items-container" class="space-y-3">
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

                    <x-primary-button>Create PO</x-primary-button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const itemsContainer = document.getElementById('items-container');
        const addRowBtn = document.getElementById('add-row');
        let rowIndex = 1;
        addRowBtn.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 md:grid-cols-3 gap-3 item-row';
            row.innerHTML = `
                <div>
                    <label class="text-sm text-gray-700">Gas Type</label>
                    <select name="items[${rowIndex}][gas_type_id]" class="w-full rounded border-gray-300" required>
                        <option value="">Select</option>
                        @foreach($gasTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }} ({{ $type->weight_kg }}kg)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm text-gray-700">Quantity</label>
                    <input name="items[${rowIndex}][quantity]" type="number" min="1" class="w-full rounded border-gray-300" required>
                </div>
            `;
            itemsContainer.appendChild(row);
            rowIndex++;
        });
    </script>
</x-app-layout>

