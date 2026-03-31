<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Phoenix | Premium Photography')</title>
<link rel="icon" type="image/jpeg" href="{{ asset('assets/images/logo.png') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <!-- Assuming asset() helper or standard relative path is configured in Laravel -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Theme CSS (dynamically loaded by AppServiceProvider) -->
    <link id="theme-stylesheet" rel="stylesheet" href="{{ asset('assets/css/' . ($activeThemeCss ?? 'theme-classic.css')) }}">

    @stack('styles')
</head>
<body data-theme="{{ $activeTheme ?? 'theme-classic' }}">

    <!-- Include Header Component -->
    @include('components.header')

    <!-- Main Content Area -->
    <main>
        @yield('content')
    </main>

    <!-- Include Footer Component -->
    @include('components.footer')

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    @stack('scripts')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Thank You!',
    text: "{{ session('success') }}",
    confirmButtonColor: '#3085d6',
});
</script>
@endif

<!-- Floating Book Now Animation -->
<style>
    .floating-book-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #C5A059; /* Custom Accent Gold */
        color: #ffffff !important;
        padding: 14px 28px;
        border-radius: 50px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(197, 160, 89, 0.4);
        z-index: 1050;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        animation: pulse-glow-gold 2s infinite;
    }

    .floating-book-btn:hover {
        background: #b38f4a;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(197, 160, 89, 0.6);
        animation: none;
    }

    .floating-book-btn i {
        font-size: 15px;
    }

    @keyframes pulse-glow-gold {
        0% { box-shadow: 0 0 0 0 rgba(197, 160, 89, 0.7); }
        70% { box-shadow: 0 0 0 15px rgba(197, 160, 89, 0); }
        100% { box-shadow: 0 0 0 0 rgba(197, 160, 89, 0); }
    }

    @media (max-width: 768px) {
        .floating-book-btn {
            bottom: 20px;
            right: 20px;
            padding: 12px 20px;
            font-size: 12px;
        }
    }
</style>

<a href="{{ url('/contact') }}" class="floating-book-btn" title="Book a Session">
    <i class="far fa-calendar-check"></i> Book Now
</a>

</body>
</html>
