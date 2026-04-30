<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\MailboxController;
use App\Http\Controllers\OtpController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

Route::prefix('otp')->name('otp.')->group(function () {
    Route::get('/phone',       [OtpController::class, 'showPhone'])->name('phone');
    Route::post('/phone/send', [OtpController::class, 'sendPhone'])->name('phone.send');
    Route::get('/email',       [OtpController::class, 'showEmail'])->name('email');
    Route::post('/email/send', [OtpController::class, 'sendEmail'])->name('email.send');
    Route::get('/validate',    [OtpController::class, 'showValidate'])->name('validate');
    Route::post('/verify',     [OtpController::class, 'verify'])->name('verify');
});

Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('/google',  [AuthController::class, 'redirectToGoogle'])->name('google');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::prefix('mailbox')->name('mailbox.')->group(function () {
    Route::get('/',       [MailboxController::class, 'index'])->name('index');
    Route::get('/sent',   [MailboxController::class, 'sent'])->name('sent');
    Route::get('/search', [MailboxController::class, 'search'])->name('search');
    Route::post('/send',  [MailboxController::class, 'composeSend'])->name('compose.send');
});

Route::prefix('chatbot')->name('chatbot.')->group(function () {
    Route::get('/',      [ChatbotController::class, 'index'])->name('index');
    Route::post('/send', [ChatbotController::class, 'send'])->name('send');
});
