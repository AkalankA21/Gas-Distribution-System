<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Supplier Payment
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('payments.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <x-input-label for="purchase_order_id" value="Purchase Order" />
                        <select id="purchase_order_id" name="purchase_order_id" class="mt-1 w-full rounded border-gray-300" required>
                            <option value="">Select PO</option>
                            @foreach($purchaseOrders as $po)
                                <option value="{{ $po->id }}" @selected($selectedPo == $po->id)>{{ $po->po_number }} - {{ $po->supplier->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('purchase_order_id')" class="mt-2" />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="amount" value="Amount" />
                            <x-text-input id="amount" name="amount" type="number" step="0.01" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <x-input-label for="payment_date" value="Payment Date" />
                            <x-text-input id="payment_date" name="payment_date" type="date" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <x-input-label for="mode" value="Mode" />
                            <select id="mode" name="mode" class="mt-1 w-full rounded border-gray-300">
                                <option value="cheque">Cheque</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <x-input-label for="reference" value="Reference" />
                        <x-text-input id="reference" name="reference" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <x-input-label for="notes" value="Notes" />
                        <textarea id="notes" name="notes" class="mt-1 w-full rounded border-gray-300" rows="2"></textarea>
                    </div>
                    <x-primary-button>Record Payment</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

