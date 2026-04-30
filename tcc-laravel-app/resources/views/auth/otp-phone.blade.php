@extends('layouts.app')

@section('title', 'Send OTP via Phone')

@section('content')
<div class="center-screen">
    <div class="card">
        <div class="brand">📱 Phone Verification</div>
        <h1>Send OTP to Phone</h1>
        <p class="muted">Enter your phone number to receive a 6-digit code.</p>

        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('otp.phone.send') }}">
            @csrf
            <label for="phone">Phone Number</label>
            <input id="phone" name="phone" type="tel" placeholder="+63 900 000 0000" value="{{ old('phone') }}" required>
            @error('phone')
                <span class="field-error">{{ $message }}</span>
            @enderror
            <button class="btn primary" type="submit">Send OTP</button>
        </form>

        <a class="link" href="{{ route('home') }}">Back</a>
    </div>
</div>
@endsection
