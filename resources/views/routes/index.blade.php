<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Delivery Routes
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('routes.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="name" value="Route Name" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <x-input-label for="driver_name" value="Driver" />
                            <x-text-input id="driver_name" name="driver_name" type="text" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <x-input-label for="assistant_name" value="Assistant" />
                            <x-text-input id="assistant_name" name="assistant_name" type="text" class="mt-1 block w-full" />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="planned_start" value="Planned Start" />
                            <x-text-input id="planned_start" name="planned_start" type="datetime-local" class="mt-1 block w-full" />
                        </div>
                    </div>

                    <div class="border-t pt-3">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-semibold">Stops</h3>
                            <button type="button" id="add-stop" class="text-sm text-blue-600">Add stop</button>
                        </div>
                        <div id="stops-container" class="space-y-3">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                                <div>
                                    <label class="text-sm text-gray-700">Customer</label>
                                    <select name="stops[0][customer_id]" class="w-full rounded border-gray-300">
                                        <option value="">Select</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="text-sm text-gray-700">Sequence</label>
                                    <input name="stops[0][sequence]" type="number" min="1" class="w-full rounded border-gray-300">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="text-sm text-gray-700">Planned Time</label>
                                    <input name="stops[0][planned_time]" type="datetime-local" class="w-full rounded border-gray-300">
                                </div>
                            </div>
                        </div>
                    </div>

                    <x-primary-button>Create Route</x-primary-button>
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-2">Route Plans</h3>
                <div class="space-y-4">
                    @foreach($routes as $route)
                        <div class="border rounded p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="font-semibold">{{ $route->name }}</div>
                                    <div class="text-sm text-gray-600">Driver: {{ $route->driver_name }} | Assistant: {{ $route->assistant_name }}</div>
                                    <div class="text-sm text-gray-600">Status: {{ $route->status }}</div>
                                </div>
                                <form method="POST" action="{{ route('routes.status', $route) }}" class="flex space-x-2 items-center">
                                    @csrf
                                    <select name="status" class="rounded border-gray-300 text-sm">
                                        @foreach(['planned','in_progress','completed'] as $status)
                                            <option value="{{ $status }}" @selected($route->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                    <x-primary-button class="text-xs">Update</x-primary-button>
                                </form>
                            </div>
                            <div class="mt-3">
                                <h4 class="text-sm font-semibold">Stops</h4>
                                <ol class="list-decimal ml-5 space-y-1 text-sm">
                                    @foreach($route->stops as $stop)
                                        <li>
                                            {{ $stop->customer->name }} - Planned: {{ optional($stop->planned_time)->format('Y-m-d H:i') }} |
                                            Status: {{ $stop->status }}
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script>
        const stops = document.getElementById('stops-container');
        const addStopBtn = document.getElementById('add-stop');
        let stopIndex = 1;
        addStopBtn.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 md:grid-cols-4 gap-3';
            row.innerHTML = `
                <div>
                    <label class="text-sm text-gray-700">Customer</label>
                    <select name="stops[${stopIndex}][customer_id]" class="w-full rounded border-gray-300">
                        <option value="">Select</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm text-gray-700">Sequence</label>
                    <input name="stops[${stopIndex}][sequence]" type="number" min="1" class="w-full rounded border-gray-300">
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm text-gray-700">Planned Time</label>
                    <input name="stops[${stopIndex}][planned_time]" type="datetime-local" class="w-full rounded border-gray-300">
                </div>
            `;
            stops.appendChild(row);
            stopIndex++;
        });
    </script>
</x-app-layout>

