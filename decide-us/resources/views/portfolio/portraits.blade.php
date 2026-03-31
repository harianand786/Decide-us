@extends('layouts.app')

@section('title', 'Portraits Gallery | Decide-Us Photography')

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

    /* ─── Hint ─────────────────────────────────────────────── */
    .port-hint {
        text-align: center;
        padding: 24px 20px 0;
        background: #faf8f4;
    }

    .port-hint span {
        font-size: .75rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #bbb;
    }

    /* ─── Portrait Gallery ─────────────────────────────────── */
    .portraits-section {
        background: #faf8f4;
        padding: 32px 32px 52px;
    }

    .portraits-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        max-width: 1100px;
        margin: 0 auto;
    }

    @media(max-width:991px) {
        .portraits-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width:479px) {
        .portraits-grid {
            grid-template-columns: 1fr;
        }
    }

    .portrait-card {
        position: relative;
        overflow: hidden;
        border-radius: 8px;
        aspect-ratio: 3 / 4;
        cursor: pointer;
        box-shadow: 0 4px 24px rgba(0, 0, 0, .08);
        transition: box-shadow .35s;
    }

    .portrait-card:hover {
        box-shadow: 0 8px 36px rgba(201, 162, 39, .22);
    }

    .portrait-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        border-radius: 8px;
        transition: transform .55s cubic-bezier(.25, .46, .45, .94);
    }

    .portrait-card:hover img {
        transform: scale(1.05);
    }

    /* Gold border reveal on hover */
    .portrait-card::after {
        content: '';
        position: absolute;
        inset: 0;
        border: 2px solid #c9a227;
        border-radius: 8px;
        opacity: 0;
        transition: opacity .35s;
        pointer-events: none;
    }

    .portrait-card:hover::after {
        opacity: 1;
    }

    .portrait-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, .6) 0%, transparent 100%);
        padding: 22px 16px 16px;
        transform: translateY(100%);
        transition: transform .4s;
        border-radius: 0 0 8px 8px;
    }

    .portrait-card:hover .portrait-overlay {
        transform: translateY(0);
    }

    .portrait-num {
        font-size: .62rem;
        font-weight: 700;
        letter-spacing: 3px;
        color: #c9a227;
        display: block;
        margin-bottom: 4px;
    }

    .portrait-overlay h5 {
        font-family: 'Playfair Display', serif;
        font-size: .9rem;
        font-weight: 600;
        color: #fff;
        margin: 0 0 2px;
    }

    .portrait-overlay span {
        font-size: .75rem;
        color: rgba(255, 255, 255, .7);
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

    <a href="{{ route('portfolio.fashion') }}">Fashion</a>
    <a href="{{ route('portfolio.portraits') }}" class="active">Portraits</a>
</div>

{{-- Hero --}}
<div class="port-hero">
    <h1>Portraits</h1>
    <p>The Soul Behind Every Face</p>
</div>

{{-- Hint --}}
<div class="port-hint">
    <span>Click any image to open fullscreen &nbsp;·&nbsp; Use ← → to navigate</span>
</div>

{{-- Gallery --}}
<section class="portraits-section">
    <div class="portraits-grid">
        @forelse($images as $index => $img)
        <a href="{{ asset('storage/' . $img->image_path) }}"
            class="glightbox-portraits" data-gallery="portraits"
            data-title="{{ $img->title }}">
            <div class="portrait-card">
                <img src="{{ asset('storage/' . $img->image_path) }}" alt="{{ $img->title }}"
                    onerror="this.closest('a').style.display='none'">
                <div class="portrait-overlay">
                    <span class="portrait-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h5>{{ $img->title }}</h5>
                </div>
            </div>
        </a>
        @empty
        <div class="text-center p-5 w-100" style="grid-column: 1 / -1;">
            No Portrait Images Uploaded Yet
        </div>
        @endforelse
    </div>
</section>

{{-- CTA --}}
<div class="port-cta">
    <h4>Let Your Portrait Tell Your Story</h4>
    <a href="{{ route('contact') }}">Book a Session</a>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
    GLightbox({
        selector: '.glightbox-portraits',
        touchNavigation: true,
        loop: true,
        zoomable: true,
        keyboardNavigation: true,
        openEffect: 'zoom',
        closeEffect: 'zoom',
    });
</script>
@endpush