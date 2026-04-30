<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class MailboxController extends Controller
{
    private array $inboxEmails = [
        ['title' => 'Welcome to TCC Mail', 'from' => 'TCC Team', 'body' => 'Your secure mailbox is now ready. You can receive workspace updates, system notifications, and team messages.'],
        ['title' => 'OTP Verification Successful', 'from' => 'Security', 'body' => 'Your account verification was successful. This helps keep your mailbox protected.'],
        ['title' => 'Project Workspace Invitation', 'from' => 'Douglas Hill', 'body' => 'You have been added to a TCC workspace. Open your dashboard to view tasks, repositories, and updates.'],
    ];

    public function index()
    {
        $sentEmails = Session::get('sent_emails', []);
        return view('mailbox.index', ['emails' => $this->inboxEmails, 'inboxEmails' => $this->inboxEmails, 'sentEmails' => $sentEmails, 'box' => 'inbox']);
    }

    public function sent()
    {
        $sentEmails = Session::get('sent_emails', []);
        return view('mailbox.index', ['emails' => $sentEmails, 'inboxEmails' => $this->inboxEmails, 'sentEmails' => $sentEmails, 'box' => 'sent']);
    }

    public function search(Request $request)
    {
        $query = strtolower($request->get('q', ''));
        $sentEmails = Session::get('sent_emails', []);
        $box = $request->get('box', 'inbox');
        $allEmails = $box === 'sent' ? $sentEmails : $this->inboxEmails;
        $filtered = array_values(array_filter($allEmails, fn($mail) => str_contains(strtolower(json_encode($mail)), $query)));
        return view('mailbox.index', ['emails' => $filtered, 'inboxEmails' => $this->inboxEmails, 'sentEmails' => $sentEmails, 'box' => $box]);
    }

    public function composeSend(Request $request)
    {
        $request->validate(['to' => ['required', 'email'], 'subject' => ['required', 'string'], 'body' => ['required', 'string']]);
        $sent = Session::get('sent_emails', []);
        $sent[] = ['to' => $request->to, 'subject' => $request->subject, 'body' => $request->body, 'date' => now()->toDateTimeString()];
        Session::put('sent_emails', $sent);
        return redirect()->route('mailbox.sent');
    }
}
