@extends('layouts.app')

@section('content')
    <div class="toolbar">
        <h1>Payments</h1>
        <a class="button" href="{{ route('payments.create') }}">Record Payment</a>
    </div>

    @if($payments->isEmpty())
        <p>No payment records found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Rice</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Recorded</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                    <tr>
                        <td>#{{ $payment->order->id }}</td>
                        <td>{{ $payment->order->customer_name }}</td>
                        <td>{{ $payment->order->rice->name }}</td>
                        <td>{{ number_format($payment->amount, 2) }}</td>
                        <td>{{ $payment->payment_method }}</td>
                        <td>{{ $payment->created_at->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
