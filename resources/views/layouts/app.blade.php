<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MBG Kost')</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/logo.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @stack('head')
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar @yield('navbar-class', '')">
    <div class="navbar-logo">
        <img src="{{ asset('assets/logo.png') }}" alt="MBG Logo">
    </div>
    <ul class="nav-menu">
        @yield('nav-links')
    </ul>
</nav>

@yield('content')

@stack('scripts')
</body>
</html>
