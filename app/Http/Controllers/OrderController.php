<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Rice;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('rice')->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $rices = Rice::where('stock', '>', 0)->orderBy('name')->get();

        return view('orders.create', compact('rices'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'rice_id' => 'required|exists:rices,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $rice = Rice::findOrFail($data['rice_id']);

        if ($data['quantity'] > $rice->stock) {
            return back()->withInput()->withErrors(['quantity' => 'Insufficient stock for the selected rice item.']);
        }

        $order = Order::create([
            'customer_name' => $data['customer_name'],
            'rice_id' => $rice->id,
            'quantity' => $data['quantity'],
            'price' => $rice->price,
            'total_amount' => $rice->price * $data['quantity'],
            'payment_status' => 'Unpaid',
        ]);

        $rice->decrement('stock', $data['quantity']);

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }
}
