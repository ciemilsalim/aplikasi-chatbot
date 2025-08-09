<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIASEK ChatBot</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @vite(['resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f4f8;
        }
        .dark body {
             background-color: #0d1117;
        }
        #chat-window::-webkit-scrollbar { width: 6px; }
        #chat-window::-webkit-scrollbar-track { background: transparent; }
        #chat-window::-webkit-scrollbar-thumb { background: #9ca3af; border-radius: 3px; }
        .fade-in { animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .dot-flashing {
            position: relative;
            width: 6px; height: 6px;
            border-radius: 5px;
            background-color: #9ca3af;
            color: #9ca3af;
            animation: dot-flashing 1s infinite linear alternate;
            animation-delay: .5s;
        }
        .dot-flashing::before, .dot-flashing::after {
            content: '';
            display: inline-block;
            position: absolute;
            top: 0;
        }
        .dot-flashing::before {
            left: -10px;
            width: 6px; height: 6px;
            border-radius: 5px;
            background-color: #9ca3af;
            color: #9ca3af;
            animation: dot-flashing 1s infinite alternate;
            animation-delay: 0s;
        }
        .dot-flashing::after {
            left: 10px;
            width: 6px; height: 6px;
            border-radius: 5px;
            background-color: #9ca3af;
            color: #9ca3af;
            animation: dot-flashing 1s infinite alternate;
            animation-delay: 1s;
        }
        @keyframes dot-flashing {
            0% { background-color: #9ca3af; }
            50%, 100% { background-color: #d1d5db; }
        }
    </style>
</head>
<body class="antialiased">
    <div class="flex items-center justify-center h-screen p-4">
        <div class="bg-white dark:bg-slate-800/50 backdrop-blur-sm border border-slate-200 dark:border-slate-700 rounded-2xl shadow-2xl w-full max-w-2xl h-full max-h-[95vh] flex flex-col">
            <div class="bg-white/80 dark:bg-slate-800/80 backdrop-blur-sm p-4 rounded-t-2xl shadow-md flex items-center gap-4 border-b border-slate-200 dark:border-slate-700">
                <div class="p-2 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-cpu"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="14" x2="23" y2="14"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="14" x2="4" y2="14"></line></svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-slate-800 dark:text-white">SIASEK ChatBot</h1>
                    <p class="text-xs text-green-500 font-semibold flex items-center gap-1.5">
                        <span class="h-2 w-2 bg-green-500 rounded-full animate-pulse"></span>
                        Online
                    </p>
                </div>
            </div>
            <div id="chat-window" class="flex-1 p-6 overflow-y-auto space-y-4">
                @foreach ($messages as $message)
                    @if ($message->sender === 'user')
                    <div class="flex items-end gap-3 justify-end fade-in">
                        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-3 rounded-xl max-w-lg shadow-md">
                            <p class="text-sm">{!! nl2br(e($message->message)) !!}</p>
                            <p class="text-xs text-blue-200 mt-1 text-right">{{ $message->created_at->format('H:i') }}</p>
                        </div>
                    </div>
                    @else
                    <div class="flex items-end gap-3 fade-in">
                        <div class="bg-white dark:bg-slate-700 text-slate-800 dark:text-slate-200 p-3 rounded-xl max-w-lg shadow-md border border-slate-100 dark:border-slate-600">
                            <p class="text-sm">{!! nl2br(e($message->message)) !!}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 text-right">{{ $message->created_at->format('H:i') }}</p>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
            <div id="typing-indicator" class="px-6 pb-2 hidden">
                <div class="flex items-end gap-3 fade-in">
                    <div class="bg-white dark:bg-slate-700 p-3 rounded-xl shadow-md border border-slate-100 dark:border-slate-600">
                        <div class="dot-flashing"></div>
                    </div>
                </div>
            </div>
            <div class="p-4 bg-white/80 dark:bg-slate-800/80 backdrop-blur-sm border-t border-slate-200 dark:border-slate-700 rounded-b-2xl">
                <form id="chat-form" class="flex items-center gap-3">
                    <input type="text" id="message-input" placeholder="Ketik pesan Anda..." class="flex-1 p-3 bg-slate-100 dark:bg-slate-700 border border-transparent rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500 transition" autocomplete="off" required>
                    <button type="submit" id="send-button" class="bg-gradient-to-br from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white font-bold w-12 h-12 rounded-full transition shadow-lg flex items-center justify-center transform hover:scale-110">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-send -rotate-45 -translate-x-px translate-y-px"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script type="module">
        document.addEventListener('DOMContentLoaded', function () {
            const chatWindow = document.getElementById('chat-window');
            const chatForm = document.getElementById('chat-form');
            const messageInput = document.getElementById('message-input');
            const typingIndicator = document.getElementById('typing-indicator');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const sessionId = "{{ $sessionId }}";

            function scrollToBottom() {
                if(chatWindow) {
                    chatWindow.scrollTop = chatWindow.scrollHeight;
                }
            }
            scrollToBottom();

            function addMessage(message, sender, time) {
                const isUser = sender === 'user';
                const cleanMessage = message.replace(/</g, "&lt;").replace(/>/g, "&gt;");
                const messageHtml = `
                    <div class="flex items-end gap-3 ${isUser ? 'justify-end' : ''} fade-in">
                        <div class="${isUser ? 'bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-md' : 'bg-white dark:bg-slate-700 text-slate-800 dark:text-slate-200 shadow-md border border-slate-100 dark:border-slate-600'} p-3 rounded-xl max-w-lg">
                            <p class="text-sm">${cleanMessage.replace(/\n/g, '<br>')}</p>
                            <p class="text-xs ${isUser ? 'text-blue-200' : 'text-slate-500 dark:text-slate-400'} mt-1 text-right">${time}</p>
                        </div>
                    </div>`;
                chatWindow.insertAdjacentHTML('beforeend', messageHtml);
                scrollToBottom();
            }

            if (chatForm) {
                chatForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const userMessage = messageInput.value.trim();
                    if (!userMessage) return;

                    const time = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                    addMessage(userMessage, 'user', time);
                    
                    messageInput.value = '';
                    typingIndicator.classList.remove('hidden');
                    scrollToBottom();

                    try {
                        await fetch('/chat', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                            body: JSON.stringify({ message: userMessage })
                        });
                    } catch (error) {
                        console.error('Gagal mengirim pesan:', error);
                        addMessage('Gagal mengirim pesan. Periksa koneksi Anda.', 'bot', time);
                        typingIndicator.classList.add('hidden');
                    }
                });
            }

            function initializeEcho() {
                console.log('Laravel Echo ditemukan. Mencoba terhubung ke Pusher...');
                const channelName = `chat.${sessionId}`;
                console.log(`Mendengarkan pada channel privat: ${channelName}`);
                
                window.Echo.private(channelName)
                    .listen('.App.Events.ChatMessageSent', (e) => {
                        console.log('%cPesan diterima dari Pusher (via Class Namespace dengan titik):', 'color: green; font-weight: bold;', e);
                        typingIndicator.classList.add('hidden');
                        const time = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                        
                        if(e.message) {
                            addMessage(e.message, 'bot', time);
                        } else {
                            console.error('Struktur event tidak sesuai. Objek event:', e);
                        }
                    });
            }

            const echoCheckInterval = setInterval(() => {
                if (typeof window.Echo !== 'undefined') {
                    clearInterval(echoCheckInterval);
                    initializeEcho();
                }
            }, 100);

            setTimeout(() => {
                if (typeof window.Echo === 'undefined') {
                    clearInterval(echoCheckInterval);
                    console.error('Laravel Echo tidak terdefinisi setelah menunggu. Pastikan `npm install && npm run dev` telah dijalankan dan konfigurasi di `resources/js/bootstrap.js` sudah benar.');
                }
            }, 5000);
        });
    </script>
</body>
</html>
