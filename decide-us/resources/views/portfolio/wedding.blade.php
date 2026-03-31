@extends('layouts.app')

@section('title', 'Wedding Gallery | Decide-Us Photography')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">
<style>
    /* ─── Category Nav ─────────────────────────────────────── */
    .cat-nav {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 140px 0 20px;
        background: #fff;
        position: relative;
        z-index: 10;
    }

    .cat-nav a {
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        text-decoration: none;
        color: #999;
        padding: 6px 0;
        border-bottom: 2px solid transparent;
        transition: .25s;
    }

    .cat-nav a:hover {
        color: #c9a227;
    }

    .cat-nav a.active {
        color: #c9a227;
        border-bottom-color: #c9a227;
    }

    /* ─── Page Hero (text only) ────────────────────────────── */
    .port-hero {
        background: #fff;
        padding: 40px 20px 32px;
        text-align: center;
        border-bottom: 1px solid #f0e8d0;
    }

    .port-hero h1 {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 2.6rem;
        font-weight: 700;
        color: #1a1a1a;
        letter-spacing: 4px;
        margin: 0 0 10px;
    }

    .port-hero p {
        color: #aaa;
        font-size: .85rem;
        letter-spacing: 2px;
        margin: 0;
    }

    /* ─── Clean Swiper Styles ──────────────────────────────── */
    .wedding-gallery-container {
        max-width: 1080px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .swiper-main {
        width: 100%;
        height: 580px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 12px 48px rgba(0, 0, 0, .10);
        margin-bottom: 15px;
        background: #f9f5ec;
    }

    .swiper-main .swiper-slide {
        background-position: center;
        background-size: cover;
    }

    .swiper-main img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Arrows */
    .swiper-button-prev,
    .swiper-button-next {
        color: #c9a227 !important;
        background: rgba(255, 255, 255, .9) !important;
        width: 48px !important;
        height: 48px !important;
        border-radius: 50% !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, .15) !important;
    }

    .swiper-button-prev::after,
    .swiper-button-next::after {
        font-size: 1.1rem !important;
        font-weight: 800 !important;
    }

    /* Thumbs */
    .swiper-thumb {
        height: 80px;
        box-sizing: border-box;
        padding: 4px 0;
    }

    .swiper-thumb .swiper-slide {
        width: 120px;
        height: 100%;
        opacity: 0.4;
        cursor: pointer;
        border-radius: 6px;
        overflow: hidden;
        transition: 0.3s;
    }

    .swiper-thumb .swiper-slide-thumb-active {
        opacity: 1;
        border: 2px solid #c9a227;
    }

    .swiper-thumb img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* CTA */
    .port-cta {
        background: #fff;
        border-top: 1px solid #f0e8d0;
        padding: 52px 20px;
        text-align: center;
        margin-top: 60px;
    }

    .port-cta h4 {
        font-family: 'Playfair Display', serif;
        color: #c9a227;
        letter-spacing: 3px;
        margin-bottom: 18px;
    }

    .port-cta a {
        background: #c9a227;
        color: #fff;
        padding: 13px 38px;
        border-radius: 4px;
        font-weight: 600;
        letter-spacing: 1px;
        text-decoration: none;
        display: inline-block;
        box-shadow: 0 4px 18px rgba(201, 162, 39, .3);
        transition: .3s;
    }

    .port-cta a:hover {
        background: #b8911e;
        color: #fff;
        transform: translateY(-2px);
    }

    @media (max-width: 767px) {
        .swiper-main {
            height: 350px;
        }

        .swiper-thumb {
            height: 60px;
        }

        .port-hero h1 {
            font-size: 1.8rem;
        }
    }
</style>
@endpush

@section('content')

{{-- Category Nav --}}
<div class="cat-nav">
    <a href="{{ route('portfolio') }}" class="{{ request()->routeIs('portfolio') ? 'active' : '' }}">All</a>
    <a href="{{ route('portfolio.wedding') }}" class="{{ request()->routeIs('portfolio.wedding') ? 'active' : '' }}">Wedding</a>
    <a href="{{ route('portfolio.prewedding') }}" class="{{ request()->routeIs('portfolio.prewedding') ? 'active' : '' }}">Pre-Wedding</a>
    <a href="{{ route('portfolio.fashion') }}" class="{{ request()->routeIs('portfolio.fashion') ? 'active' : '' }}">Fashion</a>
    <a href="{{ route('portfolio.portraits') }}" class="{{ request()->routeIs('portfolio.portraits') ? 'active' : '' }}">Portraits</a>
</div>

{{-- Hero --}}
<div class="port-hero">
    <h1>Wedding</h1>
    <p>Cinematic Stories of Forever</p>
</div>

{{-- Swiper Container --}}
<section class="wedding-gallery-container">
    @if($images->isEmpty())
    <div class="text-center p-5" style="color:#aaa; font-style:italic;">
        No Wedding Images Uploaded Yet
    </div>
    @else
    <!-- Swiper Main -->
    <div class="swiper swiper-main">
        <div class="swiper-wrapper">
            @foreach($images as $img)
            <div class="swiper-slide">
                <a href="{{ asset('storage/'.$img->image_path) }}" class="glightbox-wedding" data-gallery="wedding" data-title="{{ $img->title }}">
                    <img src="{{ asset('storage/'.$img->image_path) }}" alt="{{ $img->title }}">
                </a>
            </div>
            @endforeach
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>

    <!-- Swiper Thumbs -->
    <div class="swiper swiper-thumb">
        <div class="swiper-wrapper">
            @foreach($images as $img)
            <div class="swiper-slide">
                <img src="{{ asset('storage/'.$img->image_path) }}" alt="{{ $img->title }}" loading="lazy">
            </div>
            @endforeach
        </div>
    </div>
    @endif
</section>

{{-- CTA --}}
<div class="port-cta">
    <h4>Ready to Tell Your Story?</h4>
    <a href="{{ route('contact') }}">Book Your Wedding</a>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Initialize Thumbs Swiper
        var swiperThumb = new Swiper(".swiper-thumb", {
            spaceBetween: 10,
            slidesPerView: "auto",
            freeMode: true,
            watchSlidesProgress: true,
            centerInsufficientSlides: true,
        });

        // Initialize Main Swiper
        var swiperMain = new Swiper(".swiper-main", {
            spaceBetween: 10,
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            thumbs: {
                swiper: swiperThumb,
            },
            autoplay: {
                delay: 4000,
                disableOnInteraction: false
            },
            effect: 'slide',
            speed: 600,
        });

        // Initialize Lightbox
        GLightbox({
            selector: '.glightbox-wedding',
            touchNavigation: true,
            loop: true
        });
    });
</script>
@endpush