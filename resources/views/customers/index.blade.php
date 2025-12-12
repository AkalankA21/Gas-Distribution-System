<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Customers & Pricing
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('customers.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="name" value="Customer Name" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <x-input-label for="category" value="Category" />
                            <select id="category" name="category" class="mt-1 w-full rounded border-gray-300" required>
                                <option value="dealer">Dealer</option>
                                <option value="commercial">Commercial</option>
                                <option value="individual">Individual</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="credit_limit" value="Credit Limit" />
                            <x-text-input id="credit_limit" name="credit_limit" type="number" step="0.01" class="mt-1 block w-full" />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <x-input-label for="phone" value="Phone" />
                            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <x-input-label for="address" value="Address" />
                            <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" />
                        </div>
                    </div>

                    <div class="border-t pt-3">
                        <h3 class="font-semibold mb-2">Custom Prices (optional)</h3>
                        <div class="space-y-2">
                            @foreach($gasTypes as $index => $type)
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-2 items-center">
                                    <div class="text-sm text-gray-700">{{ $type->name }} ({{ $type->weight_kg }}kg)</div>
                                    <input type="hidden" name="prices[{{ $index }}][gas_type_id]" value="{{ $type->id }}">
                                    <div class="md:col-span-2">
                                        <x-text-input name="prices[{{ $index }}][price_per_unit]" type="number" step="0.01" class="w-full" placeholder="Override price" />
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <x-primary-button>Save Customer</x-primary-button>
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-2">Category Prices</h3>
                <form method="POST" action="{{ route('customers.category-prices.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end mb-4">
                    @csrf
                    <div>
                        <x-input-label value="Category" />
                        <select name="category" class="w-full rounded border-gray-300">
                            <option value="dealer">Dealer</option>
                            <option value="commercial">Commercial</option>
                            <option value="individual">Individual</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label value="Gas Type" />
                        <select name="gas_type_id" class="w-full rounded border-gray-300">
                            @foreach($gasTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }} ({{ $type->weight_kg }}kg)</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label value="Price" />
                        <x-text-input name="price_per_unit" type="number" step="0.01" class="w-full" required />
                    </div>
                    <x-primary-button>Set Price</x-primary-button>
                </form>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach(['dealer','commercial','individual'] as $category)
                        <div class="border rounded p-3">
                            <div class="font-semibold capitalize">{{ $category }}</div>
                            @foreach($categoryPrices[$category] ?? [] as $price)
                                <div class="text-sm text-gray-700">{{ $price->gasType->name }}: {{ number_format($price->price_per_unit, 2) }}</div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-2">Customers</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Customer</th>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Category</th>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Credit Limit</th>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Outstanding</th>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Custom Prices</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($customers as $customer)
                                <tr>
                                    <td class="px-3 py-2">
                                        <div class="font-semibold">{{ $customer->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $customer->phone }}</div>
                                    </td>
                                    <td class="px-3 py-2 capitalize">{{ $customer->category }}</td>
                                    <td class="px-3 py-2">{{ number_format($customer->credit_limit, 2) }}</td>
                                    <td class="px-3 py-2">{{ number_format($customer->outstanding_balance, 2) }}</td>
                                    <td class="px-3 py-2 text-sm">
                                        @forelse($customer->prices as $price)
                                            <div>{{ $price->gasType->name }}: {{ number_format($price->price_per_unit, 2) }}</div>
                                        @empty
                                            <span class="text-gray-500">Using category rates</span>
                                        @endforelse
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

