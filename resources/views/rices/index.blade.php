@extends('layouts.app')

@section('content')
    <div class="toolbar">
        <h1>Rice Menu</h1>
        <a class="button" href="{{ route('rices.create') }}">Add New Rice</a>
    </div>

    @if($rices->isEmpty())
        <p>No rice items have been added yet.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price/Kg</th>
                    <th>Stock</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rices as $rice)
                    <tr>
                        <td>{{ $rice->name }}</td>
                        <td>{{ number_format($rice->price, 2) }}</td>
                        <td>{{ $rice->stock }}</td>
                        <td>{{ $rice->description }}</td>
                        <td class="actions">
                            <a class="action-button" href="{{ route('rices.edit', $rice) }}">Edit</a>
                            <form action="{{ route('rices.destroy', $rice) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-button">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
