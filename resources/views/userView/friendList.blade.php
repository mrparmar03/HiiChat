<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Friends | Chat App</title>

    <link href='https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap' rel='stylesheet'>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f9fafb;
            min-height: 100vh;
        }

        .navbar {
            background: white;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .logo {
            font-size: 20px;
            font-weight: 600;
            color: #4f46e5;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-title {
            font-size: 26px;
            font-weight: 600;
            margin-bottom: 24px;
            color: #111827;
        }

        .friends-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .friend-card {
            background: white;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
            transition: 0.3s;
        }

        .friend-card:hover {
            transform: translateY(-4px);
        }

        .avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #4f46e5;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 18px;
            margin-bottom: 12px;
        }

        .friend-name {
            font-weight: 600;
            color: #111827;
        }

        .friend-email {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 12px;
        }

        .chat-btn {
            background: #4f46e5;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .chat-btn:hover {
            opacity: 0.9;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class='navbar'>
        <div class='logo'>👥 Friends</div>
        <a href='{{ route('dashboard') }}'>⬅ Back</a>
    </div>

    <!-- MAIN -->
    <div class='container'>
        <h2 class='page-title'>Your Friends</h2>

        @if ($friends->count())
            <div class='friends-grid'>
                @foreach ($friends as $friend)
                    <div class='friend-card'>
                        <div class='avatar'>
                            {{ strtoupper(substr($friend->name, 0, 1)) }}
                        </div>

                        <div class='friend-name'>{{ $friend->name }}</div>
                        <div class='friend-email'>{{ $friend->username }}</div>

                        <a href='{{ route('chat.open', $friend->id) }}'>
                            <button class='chat-btn'>💬 Start Chat</button>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <p>No friends found.</p>
        @endif
    </div>

</body>

</html>
