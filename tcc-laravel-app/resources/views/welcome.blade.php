@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="center-screen">
    <div class="card">
        <div class="brand">🐝 TCC App Hub</div>

        <h1>Welcome to TCC</h1>
        <p class="muted">
            Access your verification, mailbox, and AI assistant tools from one dashboard.
        </p>

        <a class="btn primary" href="{{ route('otp.phone') }}">📱 Send OTP via SMS</a>
        <a class="btn light" href="{{ route('otp.email') }}">📧 Send OTP via Email</a>
        <a class="btn light" href="{{ route('otp.validate') }}">🔐 Validate OTP</a>
        <a class="btn light" href="{{ route('mailbox.index') }}">📬 Open Mailbox</a>
        <a class="btn light" href="{{ route('chatbot.index') }}">🤖 AI Chatbot</a>

        <br>
        <hr>

        <a class="btn google" href="{{ route('auth.google') }}">
            Login with Google Account
        </a>

        <p class="note">
            Powered by Laravel with authentication, OTP, mailbox, and AI chatbot modules.
        </p>
    </div>
</div>
@endsection
