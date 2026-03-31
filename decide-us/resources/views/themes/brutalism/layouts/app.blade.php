<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_desc', 'Decide-Us Studio — Premium Photography')">
    <title>@yield('title', 'Decide-Us Studio')</title>

    <!-- Brutalism CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/theme-brutalism.css') }}">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    @stack('styles')
    <style>
        /* Normalize */
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        img { display: block; max-width: 100%; }
        a { color: inherit; }
    </style>
</head>
<body class="theme-brutalism">

    {{-- Navbar --}}
    <nav class="b-nav">
        <a href="{{ route('brutalism.home') }}" class="b-nav-logo">Decide_Us</a>
        <button class="b-menu-toggle" aria-label="Toggle Menu" onclick="document.querySelector('.b-nav-links').classList.toggle('active')">
            <i class="fas fa-bars"></i>
        </button>
        <ul class="b-nav-links">
            <li><a href="{{ route('brutalism.home') }}">Work</a></li>
            <li><a href="{{ route('brutalism.portfolio') }}">Portfolio</a></li>
            <li><a href="{{ route('brutalism.about') }}">About</a></li>
            <li><a href="{{ route('brutalism.contact') }}">Contact</a></li>
        </ul>
    </nav>

    {{-- Page Content --}}
    @yield('content')

    @stack('scripts')
</body>
</html>
