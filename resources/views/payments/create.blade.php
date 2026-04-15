@extends('layouts.app')

@section('content')
    <h1>Process Payment</h1>

    <form method="POST" action="{{ route('payments.store') }}">
        @csrf

        <label for="order_id">Select Unpaid Order</label>
        <select id="order_id" name="order_id" required>
            <option value="">Choose an unpaid order</option>
            @foreach($orders as $order)
                <option value="{{ $order->id }}" {{ old('order_id') == $order->id ? 'selected' : '' }}>
                    #{{ $order->id }} — {{ $order->customer_name }} ({{ $order->rice->name }}) ₱{{ number_format($order->total_amount, 2) }}
                </option>
            @endforeach
        </select>

        <label for="payment_method">Payment Method</label>
        <input type="text" id="payment_method" name="payment_method" value="{{ old('payment_method') }}" placeholder="e.g. Cash, GCash" required>

        <button type="submit">Record Payment</button>
    </form>
@endsection
