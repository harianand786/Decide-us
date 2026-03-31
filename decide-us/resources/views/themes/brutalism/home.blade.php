@extends('themes.brutalism.layouts.app')
@section('title', 'Decide-Us Studio — Home')
@section('meta_desc', 'Decide-Us Studio — Premium Photography. We do not take photographs. We make them.')

@section('content')

{{-- HERO --}}
<section class="b-hero">
    {{-- Giant ghost background text --}}
    <div class="b-hero-bg-text">DECIDE&nbsp;US</div>

    {{-- Central portrait photo --}}
    <div class="b-hero-image">
        <div class="placeholder-img" style="height:100%;">
            <span>Photography Coming Soon</span>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="b-hero-scroll">Scroll</div>
</section>

{{-- ZERO-GAP PORTFOLIO GRID --}}
<section style="background:#000;">
    <div class="b-grid">
        @php
        $categories = ['Weddings','Portraits','Fashion','Pre-Wedding','Lifestyle','Fine Art'];
        @endphp

        @foreach($categories as $cat)
        <div class="b-grid-item">
            <div class="placeholder-img" style="height:100%;min-height:380px;">
                <span>{{ $cat }}</span>
            </div>
            <div class="b-grid-overlay">
                <div class="b-grid-category">Photography</div>
                <div class="b-grid-title">{{ $cat }}</div>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- STATEMENT --}}
<section class="b-statement">
    <div class="b-statement-text">
        We do not<br>
        take photographs.<br>
        <em>We make them.</em>
    </div>
</section>

{{-- SERVICES --}}
<section class="b-section" style="display:grid;grid-template-columns:1fr 1fr;gap:0;border-bottom:1px solid rgba(255,255,255,0.06);">
    <div style="border-right:1px solid rgba(255,255,255,0.06);padding-right:60px;">
        <p style="font-size:0.65rem;letter-spacing:0.25em;text-transform:uppercase;color:rgba(255,255,255,0.3);margin-bottom:40px;">What We Offer</p>
        @foreach(['Wedding Photography','Portrait Sessions','Editorial & Fashion','Pre-Wedding Films'] as $svc)
        <div style="display:flex;align-items:center;justify-content:space-between;padding:22px 0;border-bottom:1px solid rgba(255,255,255,0.05);">
            <span style="font-family:'Playfair Display',Georgia,serif;font-style:italic;font-size:1.4rem;font-weight:300;color:#fff;">{{ $svc }}</span>
            <span style="font-size:0.65rem;letter-spacing:0.12em;text-transform:uppercase;color:rgba(255,255,255,0.3);">View &rarr;</span>
        </div>
        @endforeach
    </div>
    <div style="padding-left:60px;display:flex;flex-direction:column;justify-content:center;">
        <p style="font-size:0.65rem;letter-spacing:0.25em;text-transform:uppercase;color:rgba(255,255,255,0.3);margin-bottom:24px;">Studio Bio</p>
        <p style="font-size:0.9rem;font-weight:300;color:rgba(255,255,255,0.5);line-height:1.9;margin-bottom:36px;">
            Decide-Us Studio exists at the intersection of art and emotion. We believe every frame should communicate something deeper than the surface — a quiet truth, a fleeting glance, a held breath.
        </p>
        <a href="{{ route('brutalism.about') }}" class="b-btn" style="width:fit-content;">Our Story &rarr;</a>
    </div>
</section>

{{-- STATS --}}
<div class="b-stats">
    @foreach([['500+','Sessions Captured'],['8','Years of Art'],['12','Industry Awards'],['3','Cities']] as $s)
    <div class="b-stat">
        <div class="b-stat-num">{{ $s[0] }}</div>
        <div class="b-stat-label">{{ $s[1] }}</div>
    </div>
    @endforeach
</div>

{{-- CTA --}}
<section class="b-section" style="text-align:center;padding-top:120px;padding-bottom:120px;">
    <p style="font-size:0.65rem;letter-spacing:0.3em;text-transform:uppercase;color:rgba(255,255,255,0.3);margin-bottom:24px;">Ready to Begin</p>
    <div style="font-family:'Bebas Neue',sans-serif;font-size:clamp(5rem,14vw,16rem);line-height:0.85;color:#fff;margin-bottom:60px;letter-spacing:-0.01em;">BOOK</div>
    <a href="{{ route('brutalism.contact') }}" class="b-btn-filled b-btn">Start a Conversation</a>
</section>

{{-- FOOTER --}}
<footer class="b-footer">
    <div class="b-footer-brand">DECIDE-US</div>
    <div class="b-footer-bottom">
        <span>&copy; {{ date('Y') }} Decide-Us Studio. All Rights Reserved.</span>
        <ul class="b-footer-links">
            <li><a href="{{ route('brutalism.portfolio') }}">Portfolio</a></li>
            <li><a href="{{ route('brutalism.about') }}">About</a></li>
            <li><a href="{{ route('brutalism.contact') }}">Contact</a></li>
            <li><a href="#">Instagram</a></li>
        </ul>
    </div>
</footer>

@endsection
