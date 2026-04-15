@extends('layouts.app')

@section('content')
    <div class="toolbar">
        <h1>Orders</h1>
        <a class="button" href="{{ route('orders.create') }}">Create Order</a>
    </div>

    @if($orders->isEmpty())
        <p>No orders have been placed yet.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Rice</th>
                    <th>Quantity</th>
                    <th>Price / kg</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->rice->name }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>{{ number_format($order->price, 2) }}</td>
                        <td>{{ number_format($order->total_amount, 2) }}</td>
                        <td class="{{ strtolower($order->payment_status) === 'paid' ? 'status-paid' : 'status-unpaid' }}">{{ $order->payment_status }}</td>
                        <td>{{ $order->created_at->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
