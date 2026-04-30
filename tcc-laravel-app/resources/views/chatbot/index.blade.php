@extends('layouts.app')

@section('title', 'AI Chatbot')

@section('content')
<div class="chatbot-only-page">
    <main class="chat-panel">
        <header class="chat-header">
            <div class="ai-orb">🤖</div>
            <div>
                <h2>TCC AI Assistant</h2>
                <small>Online • Ready to help</small>
            </div>
            <a href="{{ route('home') }}" class="chat-back-link">← Back</a>
        </header>

        <section class="chat-window" id="chatWindow">
            <div class="chat-message bot">
                <div class="avatar">🤖</div>
                <div class="bubble">Hi! I'm your TCC AI Assistant. How can I help you today?</div>
            </div>
        </section>

        <footer class="chat-input-bar">
            <input id="chatInput" placeholder="Type your message..." autocomplete="off">
            <button onclick="sendChat()">Send</button>
        </footer>
    </main>
</div>
@endsection

@push('scripts')
<script>
async function sendChat() {
    const input = document.getElementById('chatInput');
    const message = input.value.trim();
    if (!message) return;
    appendMessage(message, 'user');
    input.value = '';
    showTyping();
    try {
        const response = await fetch('{{ route("chatbot.send") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ message })
        });
        const data = await response.json();
        removeTyping();
        appendMessage(data.reply, 'bot');
    } catch (err) {
        removeTyping();
        appendMessage('Sorry, something went wrong.', 'bot');
    }
}
document.getElementById('chatInput').addEventListener('keydown', e => { if (e.key === 'Enter') sendChat(); });
function appendMessage(text, sender) {
    const chatWindow = document.getElementById('chatWindow');
    const wrapper = document.createElement('div');
    wrapper.className = `chat-message ${sender}`;
    wrapper.innerHTML = `<div class="avatar">${sender === 'user' ? '👤' : '🤖'}</div><div class="bubble">${text}</div>`;
    chatWindow.appendChild(wrapper);
    chatWindow.scrollTop = chatWindow.scrollHeight;
}
function showTyping() {
    const chatWindow = document.getElementById('chatWindow');
    const typing = document.createElement('div');
    typing.className = 'chat-message bot';
    typing.id = 'typingIndicator';
    typing.innerHTML = `<div class="avatar">🤖</div><div class="bubble"><div class="typing"><span></span><span></span><span></span></div></div>`;
    chatWindow.appendChild(typing);
    chatWindow.scrollTop = chatWindow.scrollHeight;
}
function removeTyping() {
    const typing = document.getElementById('typingIndicator');
    if (typing) typing.remove();
}
</script>
@endpush
