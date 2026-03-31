@extends('layouts.app')

@section('title', 'Decide_Us | Premium Photography')

@section('content')
<!-- Global Watermark -->
<style>
    .page-watermark {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 80%;
        max-width: 600px;
        opacity: 0.03;
        z-index: 0;
        pointer-events: none;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .page-watermark img {
        width: 100%;
        height: auto;
        filter: grayscale(100%);
    }
    /* Ensure content stays above watermark if needed */
    main { position: relative; z-index: 1; }
</style>
<div class="page-watermark">
    <img src="{{ asset('assets/images/logo.png') }}" alt="Decide-Us Watermark">
</div>

<!-- Hero Section -->
<header class="hero">
    <div class="bg-shape shape-1"></div>
    <div class="bg-shape shape-2"></div>
    <div class="container hero-content text-center">
        <h5 class="hero-subtitle fade-in-up">Luxury & Cinematic</h5>
        <h1 class="hero-title fade-in-up" style="transition-delay: 0.2s;">Rise Beyond<br>Moments</h1>
        <div class="mt-5 fade-in-up hero-actions" style="transition-delay: 0.4s;">
            <a href="{{ url('/portfolio') }}" class="btn btn-premium">View Portfolio</a>
            <a href="{{ url('/contact') }}" class="btn btn-premium btn-solid">Book a Session</a>
        </div>
    </div>
</header>

<!-- About Preview Section -->
<section class="section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 fade-in-up">
                <h2 class="section-title">The Decide_Us Vision</h2>
                <p class="text-muted mb-4">We believe every moment is a piece of art waiting to be captured. Our approach blends cinematic storytelling with elegant minimalism to create timeless visual legacies for our premium clientele.</p>
                <a href="{{ url('/about') }}" class="btn btn-premium mt-2">Discover Our Story</a>
            </div>
            <div class="col-lg-6 offset-lg-1 mt-5 mt-lg-0 fade-in-up" style="transition-delay: 0.8s;">
                <div class="gallery-item rounded shadow-sm" style="height: 500px; margin-bottom: 0;">
                    <img src="{{ asset('assets/images/hari_1.webp') }}" alt="Decide_Us Vision" class="gallery-img" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Gallery Preview -->
<section class="section bg-light">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h2 class="section-title section-title-center">Selected Works</h2>
            <p class="text-muted">A glimpse into our visual poetry.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4 fade-in-up" style="transition-delay: 0.1s;">
                <div class="gallery-item rounded shadow-sm" style="height: 500px;">
                    <img src="{{ asset('assets/images/vicky/vp_individual_1.jpeg') }}" alt="Royal Weddings" class="gallery-img" loading="lazy">
                    <div class="gallery-overlay">
                        <h4 class="gallery-title">Royal Weddings</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-in-up" style="transition-delay: 0.2s;">
                <div class="gallery-item rounded shadow-sm" style="height: 500px;">
                    <img src="{{ asset('assets/images/nandhakumar_2.jpg') }}" alt="Fashion Editorial" class="gallery-img" loading="lazy">
                    <div class="gallery-overlay">
                        <h4 class="gallery-title">Fashion Editorial</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-in-up" style="transition-delay: 0.3s;">
                <div class="gallery-item rounded shadow-sm" style="height: 500px;">
                    <img src="{{ asset('assets/images/nk_cinematic.jpg') }}" alt="Premium Events" class="gallery-img" loading="lazy">
                    <div class="gallery-overlay">
                        <h4 class="gallery-title">Premium Events</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-5 fade-in-up">
            <a href="{{ url('/portfolio') }}" class="btn btn-premium">View Full Gallery</a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section">
    <div class="container text-center max-w-700 m-auto fade-in-up">
        <h2 class="section-title section-title-center">Words of Elegance</h2>
        <div class="row justify-content-center mt-4">
            <div class="col-md-8">
                <p class="fs-4 fst-italic text-muted">"Working with Decide_Us was an absolute dream. They captured the essence of our day with such raw emotion and cinematic beauty."</p>
                <h5 class="mt-4" style="font-family: var(--font-heading);">— Eleanor & James Brooks</h5>
            </div>
        </div>
    </div>
</section>

<!-- Call-to-Action Section -->
<section class="section" style="background: var(--text-dark); color: #fff;">
    <div class="container text-center fade-in-up">
        <h2 class="display-5 text-white mb-4" style="font-family: var(--font-heading);">Ready to Rise?</h2>
        <p class="mb-5" style="color: #aaa; letter-spacing: 1px;">Let's create something timeless together.</p>
        <a href="{{ url('/contact') }}" class="btn btn-premium btn-solid" style="background: var(--accent-gold); border-color: var(--accent-gold);">Inquire Now</a>
    </div>
</section>
@endsection