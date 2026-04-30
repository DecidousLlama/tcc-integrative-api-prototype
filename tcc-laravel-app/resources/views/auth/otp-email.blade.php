@extends('layouts.app')

@section('title', 'Send OTP via Email')

@section('content')
<div class="center-screen">
    <div class="card">
        <div class="brand">📧 Email Verification</div>
        <h1>Send OTP to Email</h1>
        <p class="muted">Enter your email address to receive a 6-digit code.</p>

        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('otp.email.send') }}">
            @csrf
            <label for="email">Email Address</label>
            <input id="email" name="email" type="email" placeholder="example@company.com" value="{{ old('email') }}" required>
            @error('email')
                <span class="field-error">{{ $message }}</span>
            @enderror
            <button class="btn primary" type="submit">Send OTP</button>
        </form>

        <a class="link" href="{{ route('home') }}">Back</a>
    </div>
</div>
@endsection
