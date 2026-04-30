<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class OtpController extends Controller
{
    public function showPhone() { return view('auth.otp-phone'); }
    public function showEmail() { return view('auth.otp-email'); }
    public function showValidate() { return view('auth.validate-otp'); }

    public function sendPhone(Request $request)
    {
        $request->validate(['phone' => ['required', 'string']]);
        Session::put('otp_code', '123456');
        Session::put('otp_target', $request->phone);
        Session::put('otp_type', 'phone');
        return redirect()->route('otp.validate');
    }

    public function sendEmail(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);
        Session::put('otp_code', '123456');
        Session::put('otp_target', $request->email);
        Session::put('otp_type', 'email');
        return redirect()->route('otp.validate');
    }

    public function verify(Request $request)
    {
        $request->validate(['otp_code' => ['required', 'string', 'size:6']]);
        if ($request->otp_code === '123456') {
            Session::put('verified_user', Session::get('otp_target'));
            Session::forget(['otp_code', 'otp_target', 'otp_type']);
            return redirect()->route('mailbox.index');
        }
        return back()->withErrors(['otp_code' => 'Invalid OTP. Please try again.']);
    }
}
