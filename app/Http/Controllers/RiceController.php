<?php

namespace App\Http\Controllers;

use App\Models\Rice;
use Illuminate\Http\Request;

class RiceController extends Controller
{
    public function index()
    {
        $rices = Rice::orderBy('name')->get();

        return view('rices.index', compact('rices'));
    }

    public function create()
    {
        return view('rices.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        Rice::create($data);

        return redirect()->route('rices.index')->with('success', 'Rice item added successfully.');
    }

    public function edit(Rice $rice)
    {
        return view('rices.edit', compact('rice'));
    }

    public function update(Request $request, Rice $rice)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        $rice->update($data);

        return redirect()->route('rices.index')->with('success', 'Rice item updated successfully.');
    }

    public function destroy(Rice $rice)
    {
        $rice->delete();

        return redirect()->route('rices.index')->with('success', 'Rice item deleted successfully.');
    }
}
