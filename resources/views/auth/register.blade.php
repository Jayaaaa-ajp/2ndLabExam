@extends('layouts.app')

@section('content')
    <h1>Register</h1>

    <form method="POST" action="{{ route('register.attempt') }}">
        @csrf

        <label for="name">Name</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <label for="password_confirmation">Confirm Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>

        <button type="submit">Sign Up</button>
    </form>

    <p style="margin-top:16px;">Already have an account? <a href="{{ route('login') }}">Login</a></p>
@endsection
