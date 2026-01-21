<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>@yield('title') | Chat App</title>

    <link href='https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap' rel='stylesheet'>
    <link rel='stylesheet' href='{{ asset('assets/css/auth.css') }}'>
</head>

<body>

    <div class='auth-wrapper'>
        @yield('content')
    </div>

    <script src='{{ asset('assets/js/auth.js') }}'></script>
</body>

</html>
