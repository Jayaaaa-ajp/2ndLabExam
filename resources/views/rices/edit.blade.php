@extends('layouts.app')

@section('content')
    <h1>Edit Rice Product</h1>

    <form method="POST" action="{{ route('rices.update', $rice) }}">
        @csrf
        @method('PUT')

        <label for="name">Rice Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $rice->name) }}" required>

        <label for="price">Price per Kilogram</label>
        <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $rice->price) }}" required>

        <label for="stock">Stock Quantity</label>
        <input type="number" id="stock" name="stock" value="{{ old('stock', $rice->stock) }}" required>

        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description', $rice->description) }}</textarea>

        <button type="submit">Update Rice</button>
    </form>
@endsection
