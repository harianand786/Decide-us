<!-- Header Component (resources/views/components/header.blade.php) -->
@php
// Determine if the current page has a dark image hero at the top (Home & Portfolio)
$isImageHeroPage = request()->is('/') || request()->is('portfolio*');
// Set initial class depending on background
$initialBgClass = $isImageHeroPage ? 'navbar-transparent' : 'navbar-light-bg';
@endphp

<style>
    /* Navbar Base Resets & Transitions */
    #globalNavbar {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        padding: 12px 0 !important;
        /* Decrease navbar height */
        background: transparent !important;
    }

    /* Minimal logo sizing */
    #globalNavbar .navbar-brand img {
        height: 50px !important;
        transition: all 0.3s ease !important;
    }

    #globalNavbar.scrolled .navbar-brand img {
        height: 42px !important;
        /* Even smaller when scrolled */
    }

    /* Transparent Dark over images */
    #globalNavbar.navbar-transparent {
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0)) !important;
        border: none !important;
        box-shadow: none !important;
    }

    #globalNavbar.navbar-transparent .navbar-brand,
    #globalNavbar.navbar-transparent .navbar-brand span,
    #globalNavbar.navbar-transparent .nav-link {
        color: #ffffff !important;
        text-shadow: 0 1px 4px rgba(0, 0, 0, 0.8);
        /* visibility over images */
    }

    #globalNavbar.navbar-transparent .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
    }

    @media (max-width: 991px) {
        #globalNavbar.navbar-transparent .navbar-collapse {
            background: rgba(0, 0, 0, 0.85) !important;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 10px;
        }
    }

    /* Light background (Dark text) */
    #globalNavbar.navbar-light-bg {
        background: transparent !important;
        box-shadow: none !important;
    }

    #globalNavbar.navbar-light-bg .navbar-brand,
    #globalNavbar.navbar-light-bg .navbar-brand span,
    #globalNavbar.navbar-light-bg .nav-link {
        color: #1a1a1a !important;
        /* Dark text on light background */
        text-shadow: none !important;
    }

    #globalNavbar.navbar-light-bg .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%280, 0, 0, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
    }

    /* Scrolled State (Phoenix Theme Solid Color) */
    #globalNavbar.scrolled {
        background: #0a0a0aff !important;
        /* Phoenix orange tone */
        padding: 8px 0 !important;
        /* Slightly reduce padding for compact look */
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
        /* Subtle shadow */
    }

    /* Override text directly for scrolled state to force white text */
    #globalNavbar.scrolled .navbar-brand,
    #globalNavbar.scrolled .navbar-brand span,
    #globalNavbar.scrolled .nav-link {
        color: #ffffff !important;
        text-shadow: none !important;
    }

    #globalNavbar.scrolled .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
    }

    /* Hover & Active Links */
    #globalNavbar .nav-link {
        font-weight: 500;
        text-transform: uppercase;
        font-size: 0.9rem;
        letter-spacing: 1px;
        transition: opacity 0.2s ease !important;
        position: relative;
    }

    #globalNavbar .nav-link:hover,
    #globalNavbar .nav-link.active {
        opacity: 0.75 !important;
    }

    /* Hide old underlines from global style.css */
    #globalNavbar .nav-link::after {
        display: none !important;
    }
</style>

<nav id="globalNavbar" class="navbar navbar-expand-lg fixed-top {{ $initialBgClass }}">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Decide_Us Logo" class="me-2">
            <span>Decide_Us</span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ url('/about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('portfolio') ? 'active' : '' }}" href="{{ url('/portfolio') }}">Portfolio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const customNav = document.getElementById('globalNavbar');
        const isImageHero = {{ $isImageHeroPage ? 'true' : 'false' }};

        // This supplements any existing logic to ensure correct transparent/light classes
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                // Scrolled is handled by main.js, but just in case:
                customNav.classList.add('scrolled');
                customNav.classList.remove('navbar-light-bg');
                customNav.classList.remove('navbar-transparent');
            } else {
                customNav.classList.remove('scrolled');
                if (isImageHero) {
                    customNav.classList.add('navbar-transparent');
                } else {
                    customNav.classList.add('navbar-light-bg');
                }
            }
        });
    });
</script>