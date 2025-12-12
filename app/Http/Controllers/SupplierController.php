<?php

namespace App\Http\Controllers;

use App\Models\GasType;
use App\Models\Supplier;
use App\Models\SupplierRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(): View
    {
        return view('suppliers.index', [
            'suppliers' => Supplier::with('rates.gasType')->orderBy('name')->get(),
            'gasTypes' => GasType::where('active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email'],
            'contract_reference' => ['nullable', 'string', 'max:255'],
            'rates' => ['array'],
            'rates.*.gas_type_id' => ['nullable', 'exists:gas_types,id'],
            'rates.*.price_per_unit' => ['nullable', 'numeric', 'min:0'],
        ]);

        $supplier = Supplier::create($data);

        if (!empty($data['rates'])) {
            foreach ($data['rates'] as $rate) {
                if (($rate['gas_type_id'] ?? null) && ($rate['price_per_unit'] ?? null) !== null) {
                    SupplierRate::updateOrCreate(
                        [
                            'supplier_id' => $supplier->id,
                            'gas_type_id' => $rate['gas_type_id'],
                        ],
                        ['price_per_unit' => $rate['price_per_unit']]
                    );
                }
            }
        }

        return redirect()->route('suppliers.index')->with('success', 'Supplier saved.');
    }
}

