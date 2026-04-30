<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function redirectToGoogle()
    {
        Session::put('verified_user', 'google.user@gmail.com');
        Session::put('user_name', 'Google User');
        return redirect()->route('mailbox.index');
    }

    public function logout(Request $request)
    {
        Session::flush();
        return redirect()->route('home');
    }
}
