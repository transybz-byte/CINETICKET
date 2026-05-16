<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineVerse - Hệ thống đặt vé thông minh</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans relative">
    <nav class="bg-blue-600 p-4 text-white shadow-lg">
        <div class="container mx-auto flex justify-between items-center px-4">
            <a href="/" class="text-2xl font-black tracking-wider uppercase italic">CINEVERSE</a>
            <div class="space-x-4">
                <a href="/" class="hover:underline font-medium">Trang chủ</a>
                <a href="/my-tickets" class="hover:underline text-yellow-300 font-bold">Vé của tôi</a>
            </div>
        </div>
    </nav>
    
    <div class="container mx-auto mt-8 mb-20 p-4">
        @yield('content')
    </div>

    <button onclick="toggleChat()" class="fixed bottom-6 right-6 bg-blue-600 text-white w-14 h-14 rounded-full shadow-2xl flex items-center justify-center hover:bg-blue-700 hover:scale-110 transition z-50">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
    </button>

    <div id="chat-window" class="hidden fixed bottom-24 right-6 w-80 bg-white rounded-2xl shadow-2xl border border-gray-200 flex flex-col overflow-hidden z-50">
        <div class="bg-blue-600 p-4 text-white flex justify-between items-center shadow-md z-10">
            <div class="flex items-center gap-2">
                <span class="text-2xl">🤖</span>
                <span class="font-bold">Trợ lý AI</span>
            </div>
            <button onclick="toggleChat()" class="text-blue-200 hover:text-white transition">✖</button>
        </div>
        
        <div id="chat-box" class="flex-1 p-4 h-80 overflow-y-auto bg-gray-50 flex flex-col gap-3">
            <div class="self-start bg-white p-3 rounded-xl rounded-tl-none shadow-sm border border-gray-100 text-sm max-w-[85%] text-gray-800">
                Xin chào! Em có thể giúp anh đặt vé nhanh không ạ? Cứ nhắn tên phim cho em nhé!
            </div>
        </div>

        <div class="p-3 bg-white border-t flex gap-2">
            <input type="text" id="chat-input" class="flex-1 border rounded-full px-4 py-2 text-sm focus:outline-none focus:border-blue-500" placeholder="Nhập tên phim..." onkeypress="handleKeyPress(event)">
            <button onclick="sendMessage()" class="bg-blue-600 text-white rounded-full p-2 w-10 h-10 flex items-center justify-center hover:bg-blue-700 transition">
                ➤
            </button>
        </div>
    </div>

    <script>
        function toggleChat() {
            const chatWindow = document.getElementById('chat-window');
            chatWindow.classList.toggle('hidden');
        }

        function handleKeyPress(e) {
            if (e.key === 'Enter') sendMessage();
        }

        function appendMessage(msg, isUser) {
            const chatBox = document.getElementById('chat-box');
            const div = document.createElement('div');
            if(isUser) {
                div.className = "self-end bg-blue-600 text-white p-3 rounded-xl rounded-tr-none shadow-sm text-sm max-w-[85%]";
                div.innerText = msg;
            } else {
                div.className = "self-start max-w-[90%]";
                div.innerHTML = msg; 
            }
            chatBox.appendChild(div);
            chatBox.scrollTop = chatBox.scrollHeight; 
        }

        function sendMessage() {
            const input = document.getElementById('chat-input');
            const message = input.value.trim();
            if (!message) return;

            // Hiển thị tin nhắn người dùng
            appendMessage(message, true);
            input.value = '';

            // Hiện trạng thái "Đang gõ..."
            const chatBox = document.getElementById('chat-box');
            const typingDiv = document.createElement('div');
            typingDiv.id = "typing-indicator";
            typingDiv.className = "self-start bg-white p-2 rounded-xl text-xs text-gray-400 italic shadow-sm";
            typingDiv.innerText = "Trợ lý đang gõ...";
            chatBox.appendChild(typingDiv);
            chatBox.scrollTop = chatBox.scrollHeight;

            // Gửi lên Server qua AJAX
            fetch('/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ message: message })
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('typing-indicator').remove();
                appendMessage(data.reply, false);
            })
            .catch(error => {
                document.getElementById('typing-indicator').remove();
                appendMessage("<span class='text-red-500'>Xin lỗi, hệ thống AI đang bận.</span>", false);
            });
        }
    </script>
</body>
</html>