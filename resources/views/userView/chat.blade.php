<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Chat with {{ $friend->name }}</title>

    <!-- Fonts -->
    <link href='https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap' rel='stylesheet'>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f9fafb;
            margin: 0;
            padding: 40px 0;
        }

        .chat-container {
            max-width: 420px;
            height: 600px;
            margin: auto;
            background: #fff;
            border-radius: 18px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .1);
        }

        .chat-header {
            padding: 16px;
            border-bottom: 1px solid #eee;
            font-weight: 600;
            text-align: center;
        }

        .chat-body {
            flex: 1;
            padding: 12px;
            overflow-y: auto;
        }

        .message {
            padding: 10px 14px;
            border-radius: 16px;
            margin-bottom: 8px;
            max-width: 70%;
            font-size: 14px;
            line-height: 1.4;
            word-wrap: break-word;
        }

        .me {
            background: #4f46e5;
            color: white;
            margin-left: auto;
        }

        .other {
            background: #f1f1f1;
            color: #111;
        }

        .chat-footer {
            display: flex;
            gap: 10px;
            padding: 12px;
            border-top: 1px solid #eee;
        }

        .chat-footer input {
            flex: 1;
            border-radius: 20px;
            padding: 10px 14px;
            border: 1px solid #ddd;
            outline: none;
            font-size: 14px;
        }

        .chat-footer button {
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 50%;
            width: 42px;
            height: 42px;
            cursor: pointer;
            font-size: 16px;
        }

        .chat-footer button:hover {
            opacity: 0.9;
        }
    </style>
</head>

<body>

    <div class='chat-container'>
        <div class='chat-header'>
            {{ $friend->name }}
        </div>

        <div id='chatBody' class='chat-body'></div>

        <div class='chat-footer'>
            <input id='messageInput' placeholder='Type a message...' autocomplete='off'>
            <button onclick='sendMessage()'>➤</button>
        </div>
    </div>

    <!-- ✅ Load Laravel Echo / Reverb correctly -->
    @vite(['resources/js/app.js'])

    <script>
        const userId = {{ auth()->id() }};
        const friendId = {{ $friendId }};
        const chatBody = document.getElementById('chatBody');
        const input = document.getElementById('messageInput');

        function appendMessage(msg) {
            const div = document.createElement('div');
            div.className = 'message ' + (msg.sender_id === userId ? 'me' : 'other');
            div.innerText = msg.message;
            chatBody.appendChild(div);
            chatBody.scrollTop = chatBody.scrollHeight;
        }

        // Load old messages
        fetch(`/chat/${friendId}`)
            .then(res => res.json())
            .then(data => {
                data.forEach(m => appendMessage(m));
            });

        // Send message
        function sendMessage() {
            const text = input.value.trim();
            if (!text) return;

            fetch('/chat/send', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        receiver_id: friendId,
                        message: text
                    })
                })
                .then(res => res.json())
                .then(msg => {
                    appendMessage(msg); // ✅ show immediately for sender
                });

            input.value = '';
        }

        // Send on Enter key
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        // Listen real-time messages
        Echo.private(`chat.${userId}`)
            .listen('.message.sent', (e) => {
                appendMessage(e.message);
            });
    </script>

</body>

</html>
