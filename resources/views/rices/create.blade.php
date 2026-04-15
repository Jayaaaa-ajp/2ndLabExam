@extends('layouts.app')

@section('content')
    <h1>Add New Rice Product</h1>

    <form method="POST" action="{{ route('rices.store') }}">
        @csrf

        <label for="name">Rice Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>

        <label for="price">Price/Kg</label>
        <input type="number" step="0.01" id="price" name="price" value="{{ old('price') }}" required>

        <label for="stock">Stock Quantity</label>
        <input type="number" id="stock" name="stock" value="{{ old('stock', 0) }}" required>

        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description') }}</textarea>

        <button type="submit">Save Rice</button>
    </form>
@endsection
