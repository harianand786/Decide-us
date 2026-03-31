@extends('layouts.app')

@section('title', 'Fashion Gallery | Decide-Us Photography')

@push('styles')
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

    /* ─── Hero ─────────────────────────────────────────────── */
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

    /* ─── Fashion Section ──────────────────────────────────── */
    .fashion-section {
        background: #faf8f4;
        padding: 52px 32px;
    }

    .fashion-grid-wrap {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Hero row: large + small */
    .fashion-hero-row {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 18px;
        margin-bottom: 18px;
    }

    @media(max-width:767px) {
        .fashion-hero-row {
            grid-template-columns: 1fr;
        }
    }

    /* Standard grid */
    .fashion-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }

    @media(max-width:1199px) {
        .fashion-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media(max-width:767px) {
        .fashion-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width:479px) {
        .fashion-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Card */
    .fashion-card {
        position: relative;
        overflow: hidden;
        border-radius: 8px;
        cursor: pointer;
        box-shadow: 0 4px 20px rgba(0, 0, 0, .08);
    }

    .fashion-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .55s cubic-bezier(.25, .46, .45, .94);
    }

    .fashion-card:hover img {
        transform: scale(1.07);
    }

    .fashion-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(201, 162, 39, .55) 0%, rgba(201, 162, 39, .05) 55%, transparent 100%);
        display: flex;
        align-items: flex-end;
        padding: 20px 18px;
        opacity: 0;
        transition: opacity .4s;
    }

    .fashion-card:hover .fashion-overlay {
        opacity: 1;
    }

    .fashion-overlay-text {
        color: #fff;
        transform: translateY(10px);
        transition: transform .4s;
    }

    .fashion-card:hover .fashion-overlay-text {
        transform: translateY(0);
    }

    .fashion-tag {
        display: inline-block;
        background: #fff;
        color: #c9a227;
        font-size: .62rem;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        padding: 2px 9px;
        border-radius: 2px;
        margin-bottom: 6px;
    }

    .fashion-overlay-text h5 {
        font-family: 'Playfair Display', serif;
        font-size: .95rem;
        font-weight: 600;
        margin: 0;
        text-shadow: 0 1px 4px rgba(0, 0, 0, .3);
    }

    /* ─── CTA ─────────────────────────────────────────────── */
    .port-cta {
        background: #fff;
        border-top: 1px solid #f0e8d0;
        padding: 52px 20px;
        text-align: center;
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
</style>
@endpush

@section('content')

{{-- Category Nav --}}
<div class="cat-nav">
    <a href="{{ route('portfolio') }}">All</a>
    <a href="{{ route('portfolio.wedding') }}">Wedding</a>
    <a href="{{ route('portfolio.prewedding') }}">Pre-Wedding</a>

    <a href="{{ route('portfolio.fashion') }}" class="active">Fashion</a>
    <a href="{{ route('portfolio.portraits') }}">Portraits</a>
</div>

{{-- Hero --}}
<div class="port-hero">
    <h1>Fashion</h1>
    <p>Where Art Meets Elegance</p>
</div>

{{-- Gallery --}}
<section class="fashion-section">
    <div class="fashion-grid-wrap">

        @if($images->isEmpty())
        <div class="text-center p-5 w-100">
            No Fashion Images Uploaded Yet
        </div>
        @else
        {{-- Hero row --}}
        <div class="fashion-hero-row">
            @if($heroLarge = $images->first())
            <a href="{{ asset('storage/' . $heroLarge->image_path) }}"
                class="glightbox-fashion" data-gallery="fashion" data-title="{{ $heroLarge->title }}" style="display:block; height:100%;">
                <div class="fashion-card" style="height:100%; min-height:460px;">
                    <img src="{{ asset('storage/' . $heroLarge->image_path) }}" alt="{{ $heroLarge->title }}"
                        onerror="this.closest('.fashion-card').style.background='#f0ebd8'">
                    <div class="fashion-overlay">
                        <div class="fashion-overlay-text">
                            <span class="fashion-tag">Fashion</span>
                            <h5>{{ $heroLarge->title }}</h5>
                        </div>
                    </div>
                </div>
            </a>
            @endif
            <div style="display:flex;flex-direction:column;gap:18px;">
                @foreach($images->slice(1, 2) as $heroSmall)
                <a href="{{ asset('storage/' . $heroSmall->image_path) }}"
                    class="glightbox-fashion" data-gallery="fashion" data-title="{{ $heroSmall->title }}" style="display:block; flex:1;">
                    <div class="fashion-card" style="height:100%; min-height:221px;">
                        <img src="{{ asset('storage/' . $heroSmall->image_path) }}" alt="{{ $heroSmall->title }}"
                            onerror="this.closest('.fashion-card').style.background='#f0ebd8'">
                        <div class="fashion-overlay">
                            <div class="fashion-overlay-text">
                                <span class="fashion-tag">Fashion</span>
                                <h5>{{ $heroSmall->title }}</h5>
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

        {{-- Standard grid --}}
        @if($images->count() > 3)
        <div class="fashion-grid">
            @foreach($images->slice(3) as $f)
            <a href="{{ asset('storage/' . $f->image_path) }}"
                class="glightbox-fashion" data-gallery="fashion" data-title="{{ $f->title }}">
                <div class="fashion-card" style="aspect-ratio: 3/4; height:100%;">
                    <img src="{{ asset('storage/' . $f->image_path) }}" alt="{{ $f->title }}"
                        onerror="this.closest('.fashion-card').style.background='#f0ebd8'" loading="lazy">
                    <div class="fashion-overlay">
                        <div class="fashion-overlay-text">
                            <span class="fashion-tag">Fashion</span>
                            <h5>{{ $f->title }}</h5>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @endif
        @endif

    </div>
</section>

{{-- CTA --}}
<div class="port-cta">
    <h4>Book a Fashion Shoot</h4>
    <a href="{{ route('contact') }}">Contact Us</a>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
    GLightbox({
        selector: '.glightbox-fashion',
        touchNavigation: true,
        loop: true
    });
</script>
@endpush