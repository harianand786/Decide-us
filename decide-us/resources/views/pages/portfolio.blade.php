@extends('layouts.app')

@section('title', 'Portfolio | Decide_Us Photography')

@section('content')

<!-- Fullscreen Cinematic Slideshow -->
<header class="portfolio-hero">
    <div class="slideshow-container">
        <!-- Slide 1 -->
        <div class="slide active" style="background-image: url('{{asset('assets/images/vicky/vp_reception_closup.jpeg')}}');"></div>
        <!-- Slide 2 -->
        <div class="slide" style="background-image: url('{{asset('assets/images/nm_3.jpeg')}}');"></div>
        <!-- Slide 3 -->
        <div class="slide" style="background-image: url('{{asset('assets/images/m.jpg')}}');"></div>
        <!-- Slide 4 -->
        <div class="slide" style="background-image: url('{{asset('assets/images/3rd.jpg')}}');"></div>

        <!-- Subtle Decide_Us Gradient Overlay -->
        <div class="Decide_Us-overlay"></div>
    </div>

    <div class="hero-content text-center text-white fade-in-up w-100">
        <h1 class="display-1 font-heading text-uppercase mb-4" style="letter-spacing: 5px; text-shadow: 0 4px 20px rgba(0,0,0,0.5);">Portfolio</h1>
        <p class="text-uppercase mb-5 mx-auto" style="letter-spacing: 3px; max-width: 600px; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">A Gallery of Timeless Elegance</p>

        <a href="#gallery-grid" class="btn btn-premium light-btn mb-4">View Story</a>

        <!-- Audio Toggle Control -->
        <div class="audio-control mt-4">
            <button type="button" id="audioToggle" class="btn text-white p-0 border-0 bg-transparent opacity-75 hover-opacity-100 transition-smooth" title="Toggle Ambient Sound">
                <i class="fas fa-volume-mute fs-4"></i>
            </button>
        </div>
    </div>

    <!-- Mouse Scroll Indicator -->
    <a href="#gallery-grid" class="scroll-indicator">
        <div class="mouse"></div>
        <i class="fas fa-chevron-down mt-2"></i>
    </a>
</header>

<!-- Hidden Audio Element -->
<!-- Using a royalty-free cinematic ambient track from Pixabay as a placeholder -->
<audio id="ambientAudio" loop>
    <source src="https://cdn.pixabay.com/download/audio/2022/10/25/audio_2e2b95fae8.mp3" type="audio/mpeg">
</audio>

<section id="gallery-grid" class="section pt-5">
    <div class="container-fluid px-4">
        <!-- Filters -->
        <div class="mb-5 fade-in-up">
            <ul class="list-inline portfolio-filters">
                <li class="list-inline-item"><a href="{{ route('portfolio') }}" class="text-dark text-decoration-none text-uppercase fw-bold" style="letter-spacing:1px; border-bottom: 2px solid var(--accent-gold);">All</a></li>
                <li class="list-inline-item"><a href="{{ route('portfolio.wedding') }}" class="text-muted text-decoration-none text-uppercase" style="letter-spacing:1px; transition: var(--transition-smooth);">Wedding</a></li>
                <li class="list-inline-item"><a href="{{ route('portfolio.prewedding') }}" class="text-muted text-decoration-none text-uppercase" style="letter-spacing:1px; transition: var(--transition-smooth);">Pre-wedding</a></li>
                <li class="list-inline-item"><a href="{{ route('portfolio.portraits') }}" class="text-muted text-decoration-none text-uppercase" style="letter-spacing:1px; transition: var(--transition-smooth);">Portraits</a></li>
                <li class="list-inline-item"><a href="{{ route('portfolio.fashion') }}" class="text-muted text-decoration-none text-uppercase" style="letter-spacing:1px; transition: var(--transition-smooth);">Fashion</a></li>
            </ul>
        </div>

        <!-- Masonry Grid Placeholder -->
        <div class="row g-3 fade-in-up">
            <div class="col-md-4">
                <div class="gallery-item rounded shadow-sm" style="height: 600px;">
                    <img src="{{ asset('assets/images/kolumam_3.jpg') }}" alt="Wedding" class="gallery-img">
                    <div class="gallery-overlay">
                        <h4 class="gallery-title">Wedding</h4>
                    </div>
                </div>
                <div class="gallery-item rounded shadow-sm" style="height: 600px;">
                    <img src="{{ asset('assets/images/nandhu_1.jpg') }}" alt="Fashion" class="gallery-img">
                    <div class="gallery-overlay">
                        <h4 class="gallery-title">Fashion</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="gallery-item rounded shadow-sm" style="height: 600px;">
                    <img src="{{ asset('assets/images/vicky/vp_3_11zon.jpeg') }}" alt="Portraits" class="gallery-img">
                    <div class="gallery-overlay">
                        <h4 class="gallery-title">Portraits</h4>
                    </div>
                </div>
                <div class="gallery-item rounded shadow-sm" style="height: 600px;">
                    <img src="{{ asset('assets/images/nandhakumar_2.jpg') }}" alt="Pre-Wedding" class="gallery-img">
                    <div class="gallery-overlay">
                        <h4 class="gallery-title">Pre-Wedding</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="gallery-item rounded shadow-sm" style="height: 600px;">
                    <img src="{{ asset('assets/images/nkw.jpeg') }}" alt="Vintage" class="gallery-img">
                    <div class="gallery-overlay">
                        <h4 class="gallery-title">Vintage</h4>
                    </div>
                </div>
                <div class="gallery-item rounded shadow-sm" style="height: 600px;">
                    <img src="{{ asset('assets/images/nandhhu_2.jpg') }}" alt="Cinematic" class="gallery-img">
                    <div class="gallery-overlay">
                        <h4 class="gallery-title">Cinematic</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Load More -->
        <div class="text-center mt-5 fade-in-up">
            <a href="{{ route('portfolio.wedding') }}" class="btn btn-premium">Load More</a>
        </div>
    </div>
</section>
@endsection