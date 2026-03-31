@extends('themes.brutalism.layouts.app')
@section('title', 'Portfolio — Decide-Us Studio')

@section('content')

{{-- PAGE HERO --}}
<section style="position:relative;height:55vh;overflow:hidden;background:#000;display:flex;align-items:flex-end;padding:60px 48px;">
    <div class="placeholder-img" style="position:absolute;inset:0;">
        <span>Portfolio Hero</span>
    </div>
    <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,0.85) 0%,rgba(0,0,0,0.2) 100%);"></div>
    <div style="position:relative;z-index:2;">
        <p style="font-size:0.65rem;letter-spacing:0.3em;text-transform:uppercase;color:rgba(255,255,255,0.4);margin-bottom:14px;">Portfolio</p>
        <h1 style="font-family:'Playfair Display',serif;font-style:italic;font-weight:300;font-size:clamp(3rem,8vw,7rem);color:#fff;line-height:1;margin-bottom:18px;">Our Work</h1>
        <div style="width:60px;height:1px;background:rgba(255,255,255,0.4);"></div>
    </div>
</section>

{{-- FILTER BAR --}}
<div class="b-filter-bar">
    @foreach(['All','Weddings','Portraits','Fashion','Pre-Wedding','Lifestyle'] as $f)
    <button class="b-filter-btn {{ $loop->first ? 'active' : '' }}" onclick="this.closest('.b-filter-bar').querySelectorAll('.b-filter-btn').forEach(b=>b.classList.remove('active'));this.classList.add('active')">{{ $f }}</button>
    @endforeach
</div>

{{-- MASONRY GALLERY --}}
<section style="background:#000;padding:48px;">
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:2px;">
        @php
        $items = [
            ['Wedding Ceremony','Weddings','380px'],
            ['Golden Hour Portraits','Portraits','560px'],
            ['Autumn Engagement','Pre-Wedding','380px'],
            ['Studio Fashion Shoot','Fashion','380px'],
            ['Candid Moments','Lifestyle','560px'],
            ['Fine Art Series','Fine Art','380px'],
            ['Destination Wedding','Weddings','480px'],
            ['Editorial Portraits','Portraits','380px'],
            ['Fashion Week','Fashion','480px'],
        ];
        @endphp

        @foreach($items as $item)
        <div class="b-grid-item" style="min-height:{{ $item[2] }};">
            <div class="placeholder-img" style="height:{{ $item[2] }};min-height:{{ $item[2] }};">
                <span>{{ $item[0] }}</span>
            </div>
            <div class="b-grid-overlay">
                <div class="b-grid-category">{{ $item[1] }}</div>
                <div class="b-grid-title">{{ $item[0] }}</div>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- LOAD MORE --}}
<div style="background:#000;padding:60px;text-align:center;border-top:1px solid rgba(255,255,255,0.05);">
    <button class="b-btn">Load More Work</button>
</div>

{{-- FOOTER --}}
<footer class="b-footer">
    <div class="b-footer-brand">DECIDE-US</div>
    <div class="b-footer-bottom">
        <span>&copy; {{ date('Y') }} Decide-Us Studio</span>
        <ul class="b-footer-links">
            <li><a href="{{ route('brutalism.home') }}">Home</a></li>
            <li><a href="{{ route('brutalism.about') }}">About</a></li>
            <li><a href="{{ route('brutalism.contact') }}">Contact</a></li>
        </ul>
    </div>
</footer>

@endsection
