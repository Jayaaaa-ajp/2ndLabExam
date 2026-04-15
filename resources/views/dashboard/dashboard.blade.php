@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <p class="breadcrumb">Home / Dashboard</p>
            <h1>Rice Selling Dashboard</h1>
            <p class="page-description">Track inventory, monitor orders, and manage payments from one place.</p>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="stat-card bg-blue">
            <span class="stat-label">Rice Products</span>
            <strong class="stat-value">{{ $riceCount }}</strong>
        </div>
        <div class="stat-card bg-green">
            <span class="stat-label">Orders</span>
            <strong class="stat-value">{{ $orderCount }}</strong>
        </div>
        <div class="stat-card bg-teal">
            <span class="stat-label">Paid Orders</span>
            <strong class="stat-value">{{ $paidOrders }}</strong>
        </div>
        <div class="stat-card bg-orange">
            <span class="stat-label">Unpaid Orders</span>
            <strong class="stat-value">{{ $unpaidOrders }}</strong>
        </div>
    </div>

    <div class="dashboard-section">
        <div class="table-card">
            <div class="section-header">
                <h2>Latest Rice Items</h2>
                <a class="button" href="{{ route('rices.index') }}">View All Rice</a>
            </div>
            @if($recentRice->isEmpty())
                <p>No rice items available yet.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Price / kg</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentRice as $rice)
                            <tr>
                                <td>{{ $rice->name }}</td>
                                <td>₱{{ number_format($rice->price, 2) }}</td>
                                <td>{{ $rice->stock }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="table-card">
            <div class="section-header">
                <h2>Recent Orders</h2>
                <a class="button" href="{{ route('orders.index') }}">View Orders</a>
            </div>
            @if($recentOrders->isEmpty())
                <p>No recent orders yet.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Rice</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td>{{ $order->customer_name }}</td>
                                <td>{{ $order->rice?->name ?? 'Unknown' }}</td>
                                <td>₱{{ number_format($order->total_amount, 2) }}</td>
                                <td class="{{ strtolower($order->payment_status) === 'paid' ? 'status-paid' : 'status-unpaid' }}">{{ $order->payment_status }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection
