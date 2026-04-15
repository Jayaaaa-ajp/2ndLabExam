@extends('layouts.app')

@section('content')
    <h1>Verify Your Email Address</h1>

    <p>We've sent a verification link to your email address. Please click the link in that message to continue.</p>

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit">Resend Verification Email</button>
    </form>

    <p style="margin-top:16px;">If you signed up with the incorrect email, please log out and register again.</p>
@endsection
