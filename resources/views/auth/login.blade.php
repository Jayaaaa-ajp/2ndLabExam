@extends('layouts.app')

@section('content')
    <h1>Login</h1>
    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <div style="margin-bottom:16px;">
            <label><input type="checkbox" name="remember"> Remember me</label>
        </div>

        <button type="submit">Sign In</button>
    </form>

    <p style="margin-top:16px;">Don't have an account? <a href="{{ route('register') }}">Sign up</a></p>
@endsection
