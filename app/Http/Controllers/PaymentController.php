<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order.rice')->latest()->get();

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $orders = Order::where('payment_status', 'Unpaid')->with('rice')->orderBy('created_at')->get();

        return view('payments.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'payment_method' => 'required|string|max:255',
        ]);

        $order = Order::with('rice')->findOrFail($data['order_id']);

        if ($order->payment_status === 'Paid') {
            return back()->withErrors(['order_id' => 'This order has already been paid.']);
        }

        Payment::create([
            'order_id' => $order->id,
            'amount' => $order->total_amount,
            'payment_method' => $data['payment_method'],
        ]);

        $order->update(['payment_status' => 'Paid']);

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }
}
