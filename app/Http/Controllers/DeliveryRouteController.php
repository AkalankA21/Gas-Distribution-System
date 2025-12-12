<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\DeliveryRoute;
use App\Models\RouteStop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeliveryRouteController extends Controller
{
    public function index(): View
    {
        return view('routes.index', [
            'routes' => DeliveryRoute::with('stops.customer')->latest()->get(),
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'driver_name' => ['nullable', 'string', 'max:255'],
            'assistant_name' => ['nullable', 'string', 'max:255'],
            'planned_start' => ['nullable', 'date'],
            'stops' => ['array'],
            'stops.*.customer_id' => ['nullable', 'exists:customers,id'],
            'stops.*.sequence' => ['nullable', 'integer', 'min:1'],
            'stops.*.planned_time' => ['nullable', 'date'],
        ]);

        $route = DeliveryRoute::create([
            'name' => $data['name'],
            'driver_name' => $data['driver_name'] ?? null,
            'assistant_name' => $data['assistant_name'] ?? null,
            'planned_start' => $data['planned_start'] ?? null,
        ]);

        if (!empty($data['stops'])) {
            foreach ($data['stops'] as $stop) {
                if (!empty($stop['customer_id'])) {
                    RouteStop::create([
                        'delivery_route_id' => $route->id,
                        'customer_id' => $stop['customer_id'],
                        'sequence' => $stop['sequence'] ?? 1,
                        'planned_time' => $stop['planned_time'] ?? null,
                        'status' => 'pending',
                    ]);
                }
            }
        }

        return redirect()->route('routes.index')->with('success', 'Route created.');
    }

    public function updateStatus(Request $request, DeliveryRoute $route): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:planned,in_progress,completed'],
            'actual_start' => ['nullable', 'date'],
            'actual_end' => ['nullable', 'date'],
        ]);

        $route->update($data);

        return back()->with('success', 'Route updated.');
    }
}

