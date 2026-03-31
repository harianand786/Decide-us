@extends('layouts.app')

@section('title', 'Pre-Wedding Gallery | Decide-Us Photography')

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

    /* ─── Masonry ──────────────────────────────────────────── */
    .masonry-section {
        background: #faf8f4;
        padding: 52px 32px;
    }

    .masonry-grid {
        columns: 3;
        column-gap: 18px;
        max-width: 1200px;
        margin: 0 auto;
    }

    @media(max-width:991px) {
        .masonry-grid {
            columns: 2;
        }
    }

    @media(max-width:479px) {
        .masonry-grid {
            columns: 1;
        }
    }

    .masonry-item {
        break-inside: avoid;
        margin-bottom: 18px;
        border-radius: 8px;
        overflow: hidden;
        display: block;
    }

    .masonry-img-wrap {
        position: relative;
        overflow: hidden;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, .07);
        cursor: pointer;
    }

    .masonry-img-wrap img {
        width: 100%;
        display: block;
        object-fit: cover;
        transition: transform .55s cubic-bezier(.25, .46, .45, .94);
        border-radius: 8px;
    }

    .masonry-img-wrap:hover img {
        transform: scale(1.06);
    }

    .masonry-overlay {
        position: absolute;
        inset: 0;
        background: rgba(201, 162, 39, .18);
        display: flex;
        align-items: flex-end;
        padding: 20px;
        opacity: 0;
        transition: opacity .4s;
        border-radius: 8px;
    }

    .masonry-img-wrap:hover .masonry-overlay {
        opacity: 1;
    }

    .masonry-overlay span {
        color: #fff;
        font-family: 'Playfair Display', serif;
        font-size: .92rem;
        letter-spacing: 1px;
        text-shadow: 0 1px 6px rgba(0, 0, 0, .5);
    }

    /* ─── CTA ──────────────────────────────────────────────── */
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
    <a href="{{ route('portfolio.prewedding') }}" class="active">Pre-Wedding</a>

    <a href="{{ route('portfolio.fashion') }}">Fashion</a>
    <a href="{{ route('portfolio.portraits') }}">Portraits</a>
</div>

{{-- Hero --}}
<div class="port-hero">
    <h1>Pre-Wedding</h1>
    <p>Love Stories Before the Big Day</p>
</div>

{{-- Masonry --}}
<section class="masonry-section">
    <div class="masonry-grid">
        @forelse($images as $img)
        <div class="masonry-item">
            <a href="{{ asset('storage/' . $img->image_path) }}" class="glightbox-prewedding" data-gallery="prewedding" data-title="{{ $img->title }}">
                <div class="masonry-img-wrap">
                    <img src="{{ asset('storage/' . $img->image_path) }}" alt="{{ $img->title }}"
                        onerror="this.closest('.masonry-item').style.display='none'" loading="lazy">
                    <div class="masonry-overlay"><span>{{ $img->title }}</span></div>
                </div>
            </a>
        </div>
        @empty
        <div class="text-center p-5 w-100" style="grid-column: 1 / -1;">
            No Pre-Wedding Images Uploaded Yet
        </div>
        @endforelse
    </div>
</section>

{{-- CTA --}}
<div class="port-cta">
    <h4>Capture Your Pre-Wedding Magic</h4>
    <a href="{{ route('contact') }}">Book a Session</a>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
    GLightbox({
        selector: '.glightbox-prewedding',
        touchNavigation: true,
        loop: true,
        zoomable: true
    });
</script>
@endpush