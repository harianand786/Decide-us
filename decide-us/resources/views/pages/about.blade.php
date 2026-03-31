@extends('layouts.app')

@section('title', 'About | Decide_Us Photography')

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
    main { position: relative; z-index: 1; }
</style>
<div class="page-watermark">
    <img src="{{ asset('assets/images/logo.png') }}" alt="Decide-Us Watermark">
</div>

<!-- Page Header -->
<section class="section pb-0 mt-5 pt-5" style="background:#ffffff;">
    <div class="container text-center pt-5">

        <h1 style="
            font-size:48px;
            font-weight:700;
            color:#000;
            letter-spacing:3px;
            text-transform:uppercase;
            margin-bottom:10px;
        ">
            Our Story
        </h1>

        <p style="
            color:#555;
            letter-spacing:2px;
            font-size:14px;
            text-transform:uppercase;
        ">
            The Journey of Decide_Us
        </p>

    </div>
</section>

<!-- Brand Story Section -->
<section class="section">
    <div class="container">
        <div class="row align-items-center mb-5 pb-5 border-bottom">
            <div class="col-lg-6 mb-4 mb-lg-0 text-center">
                <img src="{{ asset('assets/images/decideus_logo_favicon.jpeg') }}"
                    alt="Decide_Us Logo"
                    class="img-fluid"
                    style="max-height:500px;">
            </div>

            <div class="col-lg-5 offset-lg-1" style="transition-delay: 0.2s;">
                <h2 class="section-title">Rising from the Lens</h2>
                <p class="text-muted mb-4">Decide_Us Photography was born from a desire to do more than just press a shutter button. It was founded to create cinematic narratives out of raw emotions. We specialize in luxury weddings, premium events, and high-fashion editorials.</p>
                <p class="text-muted">Our style is defined by natural light, deep emotional contrast, and elegant minimalism. We don't just capture moments; we immortalize them.</p>
            </div>
        </div>

        <!-- Mission & Vision -->
        <div class="row mt-5 pt-4 text-center">
            <div class="col-md-6 mb-4">
                <h3 class="font-heading mb-3">Our Mission</h3>
                <p class="text-muted">To provide an unparalleled luxury photography experience, capturing authenticity with creative excellence.</p>
            </div>
            <div class="col-md-6 mb-4" style="transition-delay: 0.2s;">
                <h3 class="font-heading mb-3">Our Vision</h3>
                <p class="text-muted">To be the most coveted photography brand for exclusive events and extraordinary minds globally.</p>
            </div>
        </div>

        <!-- Our Partners Auto-Scroll Slider Section -->
        <style>
            /* Auto-Scroll Marquee CSS */
            .partners-slider {
                position: relative;
                overflow: hidden;
                padding: 40px 0;
                background: #fffefe44;
                display: flex;
                align-items: center;
            }

            .partners-slider::before,
            .partners-slider::after {
                content: "";
                position: absolute;
                top: 0;
                width: 150px;
                height: 100%;
                z-index: 2;
                pointer-events: none;
            }

            .partners-slider::before {
                left: 0;
                background: linear-gradient(to right, #ffffff 0%, rgba(255, 255, 255, 0) 100%);
            }

            .partners-slider::after {
                right: 0;
                background: linear-gradient(to left, #ffffff 0%, rgba(255, 255, 255, 0) 100%);
            }

            .partners-track {
                display: flex;
                width: calc(200px * 14);
                /* 200px width * 14 total images (7 original + 7 duplicate) */
                animation: scrollPartners 30s linear infinite;
            }

            .partners-track:hover {
                animation-play-state: paused;
            }

            .partner-logo {
                width: 200px;
                flex-shrink: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 0 30px;
                transition: transform 0.3s ease, filter 0.3s ease;
                filter: grayscale(100%) opacity(0.6);
                cursor: pointer;
            }

            .partner-logo:hover {
                transform: scale(1.1);
                filter: grayscale(0%) opacity(1);
            }

            .partner-logo img {
                max-width: 100%;
                max-height: 80px;
                object-fit: contain;
            }

            @keyframes scrollPartners {
                0% {
                    transform: translateX(0);
                }

                100% {
                    transform: translateX(calc(-200px * 7));
                }

                /* Shift by exactly 7 items */
            }

            /* Responsive slider */
            @media (max-width: 768px) {

                .partners-slider::before,
                .partners-slider::after {
                    width: 80px;
                }

                .partner-logo {
                    width: 150px;
                    padding: 0 15px;
                }

                .partners-track {
                    width: calc(150px * 14);
                }

                @keyframes scrollPartners {
                    0% {
                        transform: translateX(0);
                    }

                    100% {
                        transform: translateX(calc(-150px * 7));
                    }
                }
            }
        </style>

        <div class="row mt-5 pt-4 border-top">
            <div class="col-12 text-center mt-4">
                <h2 style="font-size: 42px; color:black; text-transform: capitalize; font-weight:700; margin-bottom: 10px;">Our Partners</h2>

                <div class="mt-4 partners-slider">
                    <div class="partners-track">
                        <!-- Original set of 7 logos -->
                        <div class="partner-logo"><img src="{{asset('assets/images/logo.png')}}" alt="Partner 1"></div>
                        <div class="partner-logo"><img src="{{asset('assets/images/logo.png')}}" alt="Partner 2"></div>
                        <div class="partner-logo"><img src="{{asset('assets/images/logo.png')}}" alt="Partner 3"></div>
                        <div class="partner-logo"><img src="{{asset('assets/images/logo.png')}}" alt="Partner 4"></div>
                        <div class="partner-logo"><img src="{{asset('assets/images/logo.png')}}" alt="Partner 5"></div>
                        <div class="partner-logo"><img src="{{asset('assets/images/logo.png')}}" alt="Partner 6"></div>
                        <div class="partner-logo"><img src="{{asset('assets/images/logo.png')}}" alt="Partner 7"></div>

                        <!-- Duplicate set for infinite seamless scrolling -->
                        <div class="partner-logo"><img src="{{asset('assets/images/logo.png')}}" alt="Partner 1"></div>
                        <div class="partner-logo"><img src="{{asset('assets/images/logo.png')}}" alt="Partner 2"></div>
                        <div class="partner-logo"><img src="{{asset('assets/images/logo.png')}}" alt="Partner 3"></div>
                        <div class="partner-logo"><img src="{{asset('assets/images/logo.png')}}" alt="Partner 4"></div>
                        <div class="partner-logo"><img src="{{asset('assets/images/logo.png')}}" alt="Partner 5"></div>
                        <div class="partner-logo"><img src="{{asset('assets/images/logo.png')}}" alt="Partner 6"></div>
                        <div class="partner-logo"><img src="{{asset('assets/images/logo.png')}}" alt="Partner 7"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection