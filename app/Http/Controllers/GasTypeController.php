<?php

namespace App\Http\Controllers;

use App\Models\GasType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GasTypeController extends Controller
{
    public function index(): View
    {
        return view('gas_types.index', [
            'gasTypes' => GasType::orderBy('weight_kg')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'weight_kg' => ['nullable', 'numeric', 'min:0'],
        ]);

        GasType::create($data);

        return redirect()->route('gas-types.index')->with('success', 'Gas type saved.');
    }
}

