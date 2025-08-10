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
        .prose ul { padding-left: 1.25rem; margin-top: 0.5rem; margin-bottom: 0.5rem; }
        .prose li { margin-bottom: 0.25rem; }
        .prose p { margin-bottom: 0.5rem; }
    </style>
</head>
<body class="antialiased">
    <div class="flex items-center justify-center h-screen p-4">
        <div class="bg-white dark:bg-slate-800/50 backdrop-blur-sm border border-slate-200 dark:border-slate-700 rounded-2xl shadow-2xl w-full max-w-2xl h-full max-h-[95vh] flex flex-col">
            <div class="bg-white/80 dark:bg-slate-800/80 backdrop-blur-sm p-4 rounded-t-2xl shadow-md flex items-center justify-between gap-4 border-b border-slate-200 dark:border-slate-700">
                <div class="flex items-center gap-4">
                    <div class="p-2 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-cpu"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="14" x2="23" y2="14"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="14" x2="4" y2="14"></line></svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-slate-800 dark:text-white">SIASEK ChatBot</h1>
                        <p class="text-xs text-green-500 font-semibold flex items-center gap-1.5">
                            <span class="h-2 w-2 bg-green-500 rounded-full"></span>
                            Online
                        </p>
                    </div>
                </div>
                {{-- PERUBAHAN: Tombol untuk membersihkan chat --}}
                <button id="clear-chat-btn" class="p-2 rounded-full hover:bg-slate-200 dark:hover:bg-slate-700 transition" title="Mulai percakapan baru">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                </button>
            </div>
            <div id="chat-window" class="flex-1 p-6 overflow-y-auto space-y-4">
                @foreach ($messages as $message)
                    @if ($message->sender === 'user')
                    <div class="flex items-end gap-3 justify-end fade-in">
                        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-3 rounded-xl max-w-lg shadow-md">
                            <div class="text-sm prose prose-sm prose-invert max-w-none">{!! \Illuminate\Support\Str::markdown(str_replace('(File terlampir)', '', $message->message), ['html_input' => 'strip']) !!}</div>
                            @if(str_contains($message->message, '(File terlampir)'))
                                <div class="mt-2 pt-2 border-t border-blue-400/50 text-xs flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                                    <span>File terlampir</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    @else
                    <div class="flex items-end gap-3 fade-in">
                        <div class="bg-white dark:bg-slate-700 text-slate-800 dark:text-slate-200 p-3 rounded-xl max-w-lg shadow-md border border-slate-100 dark:border-slate-600">
                            @if(Illuminate\Support\Str::startsWith($message->message, 'image::'))
                                <img src="data:image/png;base64,{{ Illuminate\Support\Str::after($message->message, 'image::') }}" alt="Generated Image" class="rounded-lg">
                            @else
                                <div class="text-sm prose prose-sm dark:prose-invert max-w-none">{!! \Illuminate\Support\Str::markdown($message->message, ['html_input' => 'strip']) !!}</div>
                            @endif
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
            <div id="file-preview-container" class="px-6 pb-2 hidden">
                 <div class="bg-slate-100 dark:bg-slate-700 p-2 rounded-lg text-sm text-slate-600 dark:text-slate-300 flex items-center justify-between">
                    <span id="file-name" class="truncate"></span>
                    <button id="remove-file-btn" class="text-slate-500 hover:text-red-500">&times;</button>
                 </div>
            </div>
            <div class="p-4 bg-white/80 dark:bg-slate-800/80 backdrop-blur-sm border-t border-slate-200 dark:border-slate-700 rounded-b-2xl">
                <form id="chat-form" class="flex items-center gap-3">
                    <label for="file-upload" class="cursor-pointer p-3 rounded-full hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.49"></path></svg>
                    </label>
                    <input id="file-upload" type="file" class="hidden" accept="image/png, image/jpeg, image/webp, image/heic, image/heif, application/pdf, text/plain">
                    <input type="text" id="message-input" placeholder="Ketik pesan Anda atau minta gambar..." class="flex-1 p-3 bg-slate-100 dark:bg-slate-700 border border-transparent rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500 transition" autocomplete="off" required>
                    <button type="submit" id="send-button" class="bg-gradient-to-br from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white font-bold w-12 h-12 rounded-full transition shadow-lg flex items-center justify-center transform hover:scale-110">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-send -rotate-45 -translate-x-px translate-y-px"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                    </button>
                </form>
                <p class="text-xs text-slate-500 dark:text-slate-400 text-center mt-2">
                    File yang didukung: Gambar, PDF, Teks (.txt)
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chatWindow = document.getElementById('chat-window');
            const chatForm = document.getElementById('chat-form');
            const messageInput = document.getElementById('message-input');
            const typingIndicator = document.getElementById('typing-indicator');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            const fileUploadInput = document.getElementById('file-upload');
            const filePreviewContainer = document.getElementById('file-preview-container');
            const fileNameSpan = document.getElementById('file-name');
            const removeFileBtn = document.getElementById('remove-file-btn');
            let selectedFile = null;

            // PERUBAHAN: Dapatkan elemen tombol clear chat
            const clearChatBtn = document.getElementById('clear-chat-btn');

            function scrollToBottom() {
                if(chatWindow) {
                    chatWindow.scrollTop = chatWindow.scrollHeight;
                }
            }
            scrollToBottom();

            function formatMessage(text) {
                let html = text
                    .replace(/</g, "&lt;").replace(/>/g, "&gt;")
                    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                    .replace(/`([^`]+)`/g, '<code class="bg-slate-200 dark:bg-slate-600 px-1 py-0.5 rounded">$1</code>')
                    .replace(/(\r\n|\r|\n){2,}/g, '</p><p>')
                    .replace(/(\r\n|\r|\n)/g, '<br>');

                html = html.replace(/^\s*[*\-]\s(.*)/gm, '<li>$1</li>');
                html = html.replace(/<\/li><br>/g, '</li>');
                html = html.replace(/(<li>.*<\/li>)/g, '<ul>$1</ul>');
                html = html.replace(/<\/ul><ul>/g, '');

                return `<p>${html}</p>`.replace(/<p><\/p>/g, '');
            }

            function addMessage(content, type, sender, time, fileName = null) {
                const isUser = sender === 'user';
                let formattedMessage;

                if (type === 'image') {
                    formattedMessage = `<img src="data:image/png;base64,${content}" alt="Generated Image" class="rounded-lg">`;
                } else {
                    const messageText = isUser ? content.replace(/\n/g, '<br>') : formatMessage(content);
                    const proseClass = isUser ? 'prose-invert' : 'dark:prose-invert';
                    formattedMessage = `<div class="text-sm prose prose-sm ${proseClass} max-w-none">${messageText}</div>`;
                }

                const fileAttachmentHtml = fileName ? `
                    <div class="mt-2 pt-2 border-t border-blue-400/50 text-xs flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        <span class="truncate">${fileName}</span>
                    </div>
                ` : '';

                const messageHtml = `
                    <div class="flex items-end gap-3 ${isUser ? 'justify-end' : ''} fade-in">
                        <div class="${isUser ? 'bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-md' : 'bg-white dark:bg-slate-700 text-slate-800 dark:text-slate-200 shadow-md border border-slate-100 dark:border-slate-600'} p-3 rounded-xl max-w-lg">
                            ${formattedMessage}
                            ${fileAttachmentHtml}
                            <p class="text-xs ${isUser ? 'text-blue-200' : 'text-slate-500 dark:text-slate-400'} mt-1 text-right">${time}</p>
                        </div>
                    </div>`;
                chatWindow.insertAdjacentHTML('beforeend', messageHtml);
                scrollToBottom();
            }

            fileUploadInput.addEventListener('change', (e) => {
                if (e.target.files.length > 0) {
                    selectedFile = e.target.files[0];
                    fileNameSpan.textContent = selectedFile.name;
                    filePreviewContainer.classList.remove('hidden');
                }
            });

            removeFileBtn.addEventListener('click', () => {
                selectedFile = null;
                fileUploadInput.value = '';
                filePreviewContainer.classList.add('hidden');
            });

            if (chatForm) {
                chatForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const userMessage = messageInput.value.trim();
                    if (!userMessage) return;

                    const userTime = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                    addMessage(userMessage, 'text', 'user', userTime, selectedFile ? selectedFile.name : null);
                    
                    messageInput.value = '';
                    typingIndicator.classList.remove('hidden');
                    scrollToBottom();

                    const payload = { message: userMessage };
                    
                    if (selectedFile) {
                        const reader = new FileReader();
                        reader.readAsDataURL(selectedFile);
                        reader.onload = async () => {
                            payload.file = reader.result;
                            payload.mimeType = selectedFile.type;
                            await sendRequest(payload);
                            removeFileBtn.click();
                        };
                    } else {
                        await sendRequest(payload);
                    }
                });
            }

            // PERUBAHAN: Tambahkan event listener untuk tombol clear chat
            if (clearChatBtn) {
                clearChatBtn.addEventListener('click', async () => {
                    // Cara sederhana: konfirmasi bawaan browser
                    if (confirm('Apakah Anda yakin ingin memulai percakapan baru? Riwayat chat ini akan dihapus.')) {
                        try {
                            const response = await fetch('/clear-chat', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken,
                                    'Accept': 'application/json'
                                }
                            });
                            const data = await response.json();
                            if (data.success) {
                                // Muat ulang halaman untuk menampilkan chat yang kosong
                                window.location.reload();
                            } else {
                                throw new Error(data.message || 'Gagal membersihkan chat.');
                            }
                        } catch (error) {
                            console.error('Gagal membersihkan chat:', error);
                            alert('Gagal membersihkan riwayat percakapan.');
                        }
                    }
                });
            }

            async function sendRequest(payload) {
                try {
                    const response = await fetch('/chat', {
                        method: 'POST',
                        headers: { 
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });

                    typingIndicator.classList.add('hidden');
                    const data = await response.json();

                    if (!response.ok) {
                        const errorMessage = data.reply && data.reply.content ? data.reply.content : `HTTP error! status: ${response.status}`;
                        throw new Error(errorMessage);
                    }
                    
                    if (data.reply) {
                        const botTime = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                        addMessage(data.reply.content, data.reply.type, 'bot', botTime);
                    }

                } catch (error) {
                    console.error('Gagal mengirim atau menerima pesan:', error);
                    addMessage(error.message, 'text', 'bot', new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }));
                    typingIndicator.classList.add('hidden');
                }
            }
        });
    </script>
</body>
</html>
