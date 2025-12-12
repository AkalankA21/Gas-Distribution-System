<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gas Types
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('gas-types.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="name" value="Name" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="weight_kg" value="Weight (kg)" />
                            <x-text-input id="weight_kg" name="weight_kg" type="number" step="0.1" class="mt-1 block w-full" />
                            <x-input-error :messages="$errors->get('weight_kg')" class="mt-2" />
                        </div>
                    </div>
                    <x-primary-button>Save Gas Type</x-primary-button>
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Name</th>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Weight (kg)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($gasTypes as $type)
                            <tr>
                                <td class="px-3 py-2">{{ $type->name }}</td>
                                <td class="px-3 py-2">{{ $type->weight_kg }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

