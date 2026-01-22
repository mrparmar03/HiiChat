<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Chat App</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            background: #111;
            display: flex;
        }

        /* LEFT SIDEBAR */
        .sidebar {
            width: 360px;
            background: #1f1f1f;
            color: white;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 16px;
            font-weight: 600;
            font-size: 18px;
            border-bottom: 1px solid #333;
        }

        .search-box {
            padding: 12px;
        }

        .search-box input {
            width: 100%;
            padding: 10px;
            border-radius: 20px;
            border: none;
            outline: none;
            background: #2a2a2a;
            color: white;
        }

        .friends-list {
            flex: 1;
            overflow-y: auto;
        }

        .friend-item {
            display: flex;
            gap: 12px;
            padding: 12px 16px;
            cursor: pointer;
        }

        .friend-item:hover {
            background: #2a2a2a;
        }

        .avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #4f46e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .friend-info {
            flex: 1;
        }

        .friend-name {
            font-weight: 500;
        }

        .friend-last {
            font-size: 13px;
            color: #aaa;
        }

        /* CHAT AREA */
        .chat {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #ece5dd;
        }

        .chat-header {
            padding: 16px;
            background: #202c33;
            color: white;
            font-weight: 600;
        }

        .chat-body {
            flex: 1;
            padding: 16px;
            overflow-y: auto;
            background-image: url("https://i.imgur.com/9yG6F7X.png");
        }

        .message {
            max-width: 60%;
            padding: 10px 14px;
            margin-bottom: 8px;
            border-radius: 12px;
            font-size: 14px;
        }

        .me {
            background: #d9fdd3;
            margin-left: auto;
        }

        .other {
            background: white;
        }

        .chat-footer {
            display: flex;
            gap: 10px;
            padding: 12px;
            background: #202c33;
        }

        .chat-footer input {
            flex: 1;
            padding: 10px 14px;
            border-radius: 20px;
            border: none;
            outline: none;
        }

        .chat-footer button {
            background: #00a884;
            color: white;
            border: none;
            border-radius: 50%;
            width: 42px;
            height: 42px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-header">WhatsApp</div>

        <div class="search-box">
            <input placeholder="Search or start new chat">
        </div>

        <div class="friends-list">
            @foreach ($friends as $friend)
                <a href="{{ route('chat.newopen', $friend->id) }}" style="text-decoration:none;color:inherit">
                    <div class="friend-item">
                        <div class="avatar">{{ strtoupper(substr($friend->name, 0, 1)) }}</div>
                        <div class="friend-info">
                            <div class="friend-name">{{ $friend->name }}</div>
                            <div class="friend-last">Click to chat</div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- CHAT WINDOW -->
    <div class="chat">
        @if (isset($friend))
            <div class="chat-header">{{ $friend->name }}</div>

            <div id="chatBody" class="chat-body"></div>

            <div class="chat-footer">
                <input id="messageInput" placeholder="Type a message...">
                <button id="sendBtn">➤</button>
            </div>
        @else
            <div style="margin:auto;color:#555">Select a chat</div>
        @endif
    </div>

    <script>
        window.chatConfig = {
            userId: {{ auth()->id() }},
            friendId: {{ $friendId ?? 'null' }},
            csrf: "{{ csrf_token() }}"
        };
    </script>

    @vite(['resources/js/app.js'])

</body>

</html>
