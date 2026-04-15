@extends('layouts.app')

@section('content')
    <h1>Create New Order</h1>

    <form method="POST" action="{{ route('orders.store') }}">
        @csrf

        <label for="customer_name">Customer Name</label>
        <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required>

        <label for="rice_id">Select Rice</label>
        <select id="rice_id" name="rice_id" required>
            <option value="">Choose a rice item</option>
            @foreach($rices as $rice)
                <option value="{{ $rice->id }}" {{ old('rice_id') == $rice->id ? 'selected' : '' }}>
                    {{ $rice->name }} — ₱{{ number_format($rice->price, 2) }} / kg (stock: {{ $rice->stock }})
                </option>
            @endforeach
        </select>

        <label for="quantity">Quantity (kg)</label>
        <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}" min="1" required>

        <button type="submit">Save Order</button>
    </form>
@endsection
