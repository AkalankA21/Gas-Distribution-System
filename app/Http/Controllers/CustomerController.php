<?php

namespace App\Http\Controllers;

use App\Models\CategoryPrice;
use App\Models\Customer;
use App\Models\CustomerPrice;
use App\Models\GasType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        return view('customers.index', [
            'customers' => Customer::with('prices.gasType')->orderBy('name')->get(),
            'gasTypes' => GasType::orderBy('name')->get(),
            'categoryPrices' => CategoryPrice::with('gasType')->get()->groupBy('category'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:dealer,commercial,individual'],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'credit_limit' => ['nullable', 'numeric', 'min:0'],
            'outstanding_balance' => ['nullable', 'numeric', 'min:0'],
            'prices' => ['array'],
            'prices.*.gas_type_id' => ['nullable', 'exists:gas_types,id'],
            'prices.*.price_per_unit' => ['nullable', 'numeric', 'min:0'],
        ]);

        $customer = Customer::create($data);

        if (!empty($data['prices'])) {
            foreach ($data['prices'] as $price) {
                if (($price['gas_type_id'] ?? null) && ($price['price_per_unit'] ?? null) !== null) {
                    CustomerPrice::updateOrCreate(
                        [
                            'customer_id' => $customer->id,
                            'gas_type_id' => $price['gas_type_id'],
                        ],
                        ['price_per_unit' => $price['price_per_unit']]
                    );
                }
            }
        }

        return redirect()->route('customers.index')->with('success', 'Customer saved.');
    }

    public function storeCategoryPrice(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', 'in:dealer,commercial,individual'],
            'gas_type_id' => ['required', 'exists:gas_types,id'],
            'price_per_unit' => ['required', 'numeric', 'min:0'],
        ]);

        CategoryPrice::updateOrCreate(
            [
                'category' => $data['category'],
                'gas_type_id' => $data['gas_type_id'],
            ],
            ['price_per_unit' => $data['price_per_unit']]
        );

        return redirect()->route('customers.index')->with('success', 'Category pricing updated.');
    }
}

