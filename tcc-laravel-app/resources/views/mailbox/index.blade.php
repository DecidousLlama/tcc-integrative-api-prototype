@extends('layouts.app')

@section('title', 'Mailbox')

@section('content')
<div class="mailbox">
    <aside class="sidebar">
        <div class="brand white">🐝 TCC</div>
        <button class="compose-btn" id="composeBtn">+ Compose</button>
        <a class="menu active" href="{{ route('mailbox.index') }}">Inbox <span>{{ count($inboxEmails) }}</span></a>
        <a class="menu" href="{{ route('mailbox.sent') }}">Sent <span>{{ count($sentEmails) }}</span></a>
        <a class="menu" href="#">Drafts <span>0</span></a>
        <a class="menu" href="#">Archived <span>4</span></a>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h2>{{ ucfirst($box ?? 'Inbox') }}</h2>
                <small>{{ session('verified_user', 'Verified User') }}</small>
            </div>
            <input id="searchMail" placeholder="Search mail...">
        </header>

        <section class="mail-area">
            <div id="mailList" class="mail-list">
                @forelse($emails as $index => $mail)
                    <div class="mail-item {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}" onclick="openEmail({{ $index }})">
                        <strong>{{ $mail['title'] ?? $mail['subject'] }}</strong>
                        <small>{{ isset($mail['from']) ? 'From: '.$mail['from'] : 'To: '.$mail['to'] }}</small>
                    </div>
                @empty
                    <div class="mail-item"><strong>No emails found</strong></div>
                @endforelse
            </div>

            <div class="preview">
                @if(count($emails) > 0)
                    <h2 id="previewTitle">{{ $emails[0]['title'] ?? $emails[0]['subject'] }}</h2>
                    <p id="previewMeta" class="muted">{{ isset($emails[0]['from']) ? 'From: '.$emails[0]['from'] : 'To: '.$emails[0]['to'] }}</p>
                    <p id="previewBody">{{ $emails[0]['body'] }}</p>
                @else
                    <h2 id="previewTitle">Select an email</h2>
                    <p id="previewMeta" class="muted"></p>
                    <p id="previewBody"></p>
                @endif
            </div>
        </section>
    </main>
</div>

<div id="composeModal" class="modal">
    <div class="modal-card">
        <button class="close" onclick="closeCompose()">×</button>
        <h2>Compose Email</h2>
        <form method="POST" action="{{ route('mailbox.compose.send') }}">
            @csrf
            <label>To</label>
            <input name="to" type="email" placeholder="recipient@email.com" required>
            <label>Subject</label>
            <input name="subject" type="text" placeholder="Email subject" required>
            <label>Message</label>
            <textarea name="body" placeholder="Write your message..."></textarea>
            <button class="btn primary" type="submit">Send Email</button>
        </form>
    </div>
</div>

<script>const emailsData = @json($emails);</script>
@endsection

@push('scripts')
<script>
document.getElementById('composeBtn').addEventListener('click', function() {
    document.getElementById('composeModal').classList.add('active');
});
function closeCompose() {
    document.getElementById('composeModal').classList.remove('active');
}
function openEmail(index) {
    const mail = emailsData[index];
    if (!mail) return;
    document.querySelectorAll('.mail-item').forEach(item => item.classList.remove('active'));
    document.querySelector(`.mail-item[data-index="${index}"]`).classList.add('active');
    document.getElementById('previewTitle').textContent = mail.title || mail.subject;
    document.getElementById('previewMeta').textContent = mail.from ? 'From: ' + mail.from : 'To: ' + mail.to;
    document.getElementById('previewBody').textContent = mail.body;
}
</script>
@endpush
