<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ChatbotController extends Controller
{
    public function index() { return view('chatbot.index'); }

    public function send(Request $request): JsonResponse
    {
        $request->validate(['message' => ['required', 'string', 'max:1000']]);
        $reply = $this->scriptedReply($request->message);
        return response()->json(['reply' => $reply]);
    }

    private function scriptedReply(string $message): string
    {
        $text = strtolower($message);
        if (str_contains($text, 'email') || str_contains($text, 'summarize'))
            return 'Your mailbox shows recent updates about OTP verification, workspace invitations, and TCC activity notifications.';
        if (str_contains($text, 'sent'))
            return 'Your sent email history is available inside the mailbox page.';
        if (str_contains($text, 'compose'))
            return 'Start with a clear subject, write a short message, and end with a polite closing.';
        if (str_contains($text, 'otp'))
            return 'OTP verification helps protect user access by confirming ownership of a phone number or email address.';
        return 'I can help you with mailbox access, OTP verification, email composition, and workspace navigation.';
    }
}
