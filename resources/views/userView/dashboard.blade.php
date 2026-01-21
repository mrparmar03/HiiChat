<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Home | Chat App</title>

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

        /* NAVBAR */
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

        .nav-user {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .username {
            font-weight: 500;
            color: #111827;
        }

        .logout-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
        }

        /* MAIN */
        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome-card {
            background: white;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-bottom: 32px;
        }

        .welcome-title {
            font-size: 26px;
            font-weight: 600;
            color: #111827;
        }

        .welcome-sub {
            color: #6b7280;
            margin-top: 8px;
        }

        /* GRID */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-4px);
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #111827;
        }

        .card-desc {
            color: #6b7280;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 14px 20px;
            }
        }
    </style>
</head>

<body>

    {{-- AUTH CHECK --}}
    @auth
        <!-- NAVBAR -->
        <div class='navbar'>
            <div class='logo'>💬 Chat App</div>

            <div class='nav-user'>
                <span class='username'>Hi, {{ Auth::user()->name }}</span>

                <form method='POST' action='{{ route('logout') }}'>
                    @csrf
                    <button class='logout-btn'>Logout</button>
                </form>
            </div>
        </div>

        <!-- MAIN -->
        <div class='container'>
            <div class='welcome-card'>
                <h2 class='welcome-title'>Welcome back, {{ Auth::user()->name }} 👋</h2>
                <p class='welcome-sub'>You are logged in and ready to chat.</p>
            </div>

            <div class='grid'>
                <div class='card'>
                    <h3 class='card-title'>💬 Chats</h3>
                    <p class='card-desc'>Start or continue conversations with your friends.</p>
                </div>

                {{-- <div class='card'> --}}
                <a href='{{ route('friends.index') }}' class='card' style=" text-decoration: none;">
                    <h3 class='card-title'>👥 Friends</h3>
                    <p class='card-desc'>View and manage your friend list.</p>
                </a>
                {{-- </div> --}}

                <div class='card'>
                    <h3 class='card-title'>🟢 Online Status</h3>
                    <p class='card-desc'>See who is currently online.</p>
                </div>

                <div class='card'>
                    <h3 class='card-title'>⚙️ Settings</h3>
                    <p class='card-desc'>Update your profile and preferences.</p>
                </div>
            </div>
        </div>
    @else
        {{-- SAFETY FALLBACK --}}
        <script>
            window.location.href = '{{ route('login') }}';
        </script>
    @endauth

</body>

</html>
