<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_desc', 'Decide-Us Studio — Premium Photography')">
    <title>@yield('title', 'Decide-Us Studio')</title>

    <!-- Pastel CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/theme-pastel.css') }}">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    @stack('styles')
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        img { display: block; max-width: 100%; }
        a { color: inherit; text-decoration: none; }
    </style>
</head>
<body class="theme-pastel">

    {{-- Decorative blobs --}}
    <div class="p-blobs">
        <div class="p-blob p-blob-1"></div>
        <div class="p-blob p-blob-2"></div>
        <div class="p-blob p-blob-3"></div>
    </div>

    {{-- Floating Pill Navbar --}}
    <nav class="p-nav">
        <a href="{{ route('pastel.home') }}" class="p-nav-logo">Decide_Us</a>
        <button class="p-menu-toggle" aria-label="Toggle Menu" onclick="document.querySelector('ul.p-nav-links').classList.toggle('active')">
            <i class="fas fa-bars"></i>
        </button>
        <ul class="p-nav-links">
            <li><a href="{{ route('pastel.home') }}">Work</a></li>
            <li><a href="{{ route('pastel.portfolio') }}">Portfolio</a></li>
            <li><a href="{{ route('pastel.about') }}">About</a></li>
        </ul>
        <a href="{{ route('pastel.contact') }}" class="p-nav-links p-nav-cta" style="list-style:none;">Book Now</a>
    </nav>

    {{-- Page Content --}}
    <div class="p-content">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
