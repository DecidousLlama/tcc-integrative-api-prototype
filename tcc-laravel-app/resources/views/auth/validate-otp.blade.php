@extends('layouts.app')

@section('title', 'Validate OTP')

@section('content')
<div class="center-screen">
    <div class="card">
        <div class="brand">🔐 OTP Verification</div>
        <h1>Validate OTP</h1>
        <p class="muted">
            Code sent to: <strong>{{ session('otp_target', 'your account') }}</strong>
        </p>

        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        <div class="success">Prototype OTP: <strong>123456</strong></div>

        <form method="POST" action="{{ route('otp.verify') }}" id="otpForm">
            @csrf
            <div class="otp-box">
                @for($i = 0; $i < 6; $i++)
                    <input maxlength="1" class="otp" name="otp[]" type="text" inputmode="numeric" autocomplete="off">
                @endfor
            </div>
            <input type="hidden" name="otp_code" id="otpCode">
            @error('otp_code')
                <span class="field-error">{{ $message }}</span>
            @enderror
            <button class="btn primary" type="submit">Verify OTP</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('otpForm').addEventListener('submit', function() {
    const inputs = document.querySelectorAll('.otp');
    let code = '';
    inputs.forEach(i => code += i.value);
    document.getElementById('otpCode').value = code;
});
</script>
@endpush
