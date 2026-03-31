@extends('themes.pastel.layouts.app')
@section('title', 'Portfolio — Decide-Us Studio')

@section('content')

{{-- HERO --}}
<section style="padding:160px clamp(20px,6vw,80px) 80px;text-align:center;position:relative;">
    <p style="font-size:0.72rem;letter-spacing:0.22em;text-transform:uppercase;color:#9D7BAA;font-weight:500;margin-bottom:12px;">Photography Portfolio</p>
    <h1 style="font-family:'Cormorant',serif;font-style:italic;font-weight:300;font-size:clamp(3rem,8vw,7rem);color:#2D2926;line-height:1.05;margin-bottom:28px;">Our Beautiful<br><span style="background:linear-gradient(135deg,#C97B84,#9D7BAA);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;">Work</span></h1>
</section>

{{-- FILTER PILLS --}}
<div style="display:flex;justify-content:center;flex-wrap:wrap;gap:10px;padding:0 20px 50px;">
    @foreach(['All','Weddings','Portraits','Fashion','Pre-Wedding','Lifestyle'] as $f)
    <button onclick="this.parentElement.querySelectorAll('button').forEach(b=>b.removeAttribute('data-active'));this.dataset.active='1'" data-active="{{ $loop->first ? '1' : '' }}" style="padding:9px 22px;border-radius:50px;border:1.5px solid rgba(45,41,38,0.12);background:{{ $loop->first ? 'linear-gradient(135deg,#C97B84,#9D7BAA)' : 'rgba(255,255,255,0.6)' }};color:{{ $loop->first ? '#fff' : '#8C8882' }};font-size:0.82rem;font-weight:500;cursor:pointer;backdrop-filter:blur(10px);transition:all 0.3s ease;font-family:'DM Sans',sans-serif;">{{ $f }}</button>
    @endforeach
</div>

{{-- GALLERY GRID --}}
<section style="padding:0 clamp(20px,5vw,60px) 80px;">
    <div class="p-gallery-grid" style="gap:20px;">
        @php
        $photos = [
            ['Dreamy Woodland Wedding','Weddings'],
            ['Golden Hour Portraits','Portraits'],
            ['Editorial Fashion','Fashion'],
            ['Pre-Wedding Bliss','Pre-Wedding'],
            ['Candid Moments','Lifestyle'],
        ];
        @endphp

        @foreach($photos as $p)
        <div class="p-gallery-item">
            <div class="p-placeholder" style="height:100%;min-height:300px;">
                <span>{{ $p[0] }}</span>
            </div>
            <div class="p-gallery-overlay">
                <div class="p-gallery-cat">{{ $p[0] }}</div>
                <span class="p-gallery-badge">{{ $p[1] }}</span>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Second row --}}
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:20px;">
        @foreach([['Winter Portraits','Portraits'],['Destination Wedding','Weddings'],['Studio Shoot','Fashion'],['Family Portraits','Lifestyle']] as $p)
        <div class="p-gallery-item" style="aspect-ratio:3/4;">
            <div class="p-placeholder" style="height:100%;min-height:260px;">
                <span>{{ $p[0] }}</span>
            </div>
            <div class="p-gallery-overlay">
                <div class="p-gallery-cat">{{ $p[0] }}</div>
                <span class="p-gallery-badge">{{ $p[1] }}</span>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- LOAD MORE --}}
<div style="text-align:center;padding-bottom:80px;">
    <a href="#" class="p-btn p-btn-primary">Explore More Work</a>
</div>

{{-- FOOTER --}}
<footer class="p-footer">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:20px;">
        <span class="p-footer-logo">Decide_Us</span>
        <div style="display:flex;gap:10px;">
            @foreach(['fab fa-instagram','fab fa-facebook-f','fab fa-pinterest-p'] as $icon)
            <a href="#" class="p-footer-social"><i class="{{ $icon }}"></i></a>
            @endforeach
        </div>
    </div>
    <div style="border-top:1px solid rgba(45,41,38,0.06);padding-top:24px;display:flex;justify-content:space-between;align-items:center;">
        <span style="font-size:0.8rem;color:#8C8882;">&copy; {{ date('Y') }} Decide-Us Studio</span>
        <div style="display:flex;gap:24px;">
            <a class="p-footer-link" href="{{ route('pastel.home') }}">Home</a>
            <a class="p-footer-link" href="{{ route('pastel.about') }}">About</a>
            <a class="p-footer-link" href="{{ route('pastel.contact') }}">Contact</a>
        </div>
    </div>
</footer>

@endsection
