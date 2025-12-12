<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Suppliers & Contract Rates
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="name" value="Supplier Name" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="contact_person" value="Contact Person" />
                            <x-text-input id="contact_person" name="contact_person" type="text" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <x-input-label for="phone" value="Phone" />
                            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <x-input-label for="contract_reference" value="Contract Reference" />
                            <x-text-input id="contract_reference" name="contract_reference" type="text" class="mt-1 block w-full" />
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <h3 class="font-semibold mb-2">Contract Rates</h3>
                        <div class="space-y-2">
                            @foreach($gasTypes as $index => $type)
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 items-center">
                                    <div class="text-sm text-gray-700">{{ $type->name }} ({{ $type->weight_kg }}kg)</div>
                                    <input type="hidden" name="rates[{{ $index }}][gas_type_id]" value="{{ $type->id }}">
                                    <div class="md:col-span-2">
                                        <x-text-input name="rates[{{ $index }}][price_per_unit]" type="number" step="0.01" class="w-full" placeholder="Price per unit" />
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <x-primary-button>Save Supplier</x-primary-button>
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-lg mb-4">Supplier List</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Supplier</th>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Contact</th>
                                <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Rates</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($suppliers as $supplier)
                                <tr>
                                    <td class="px-3 py-2">
                                        <div class="font-semibold">{{ $supplier->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $supplier->contract_reference }}</div>
                                    </td>
                                    <td class="px-3 py-2 text-sm text-gray-700">
                                        {{ $supplier->contact_person }} <br>
                                        {{ $supplier->phone }} <br>
                                        {{ $supplier->email }}
                                    </td>
                                    <td class="px-3 py-2 text-sm">
                                        @forelse($supplier->rates as $rate)
                                            <div>{{ $rate->gasType->name }}: {{ number_format($rate->price_per_unit, 2) }}</div>
                                        @empty
                                            <span class="text-gray-500">No rates</span>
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

