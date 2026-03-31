@extends('themes.brutalism.layouts.app')
@section('title', 'About — Decide-Us Studio')

@section('content')

{{-- ABOUT HERO --}}
<section style="position:relative;height:50vh;overflow:hidden;background:#000;display:flex;align-items:flex-end;padding:60px 48px;">
    <div class="placeholder-img" style="position:absolute;inset:0;"><span>About Hero</span></div>
    <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,0.9) 0%,rgba(0,0,0,0.15) 100%);"></div>
    <div style="position:relative;z-index:2;">
        <p style="font-size:0.65rem;letter-spacing:0.3em;text-transform:uppercase;color:rgba(255,255,255,0.35);margin-bottom:14px;">About the Studio</p>
        <h1 style="font-family:'Playfair Display',serif;font-style:italic;font-weight:300;font-size:clamp(3rem,8vw,7rem);color:#fff;line-height:1;margin-bottom:18px;">Our Story</h1>
        <div style="width:60px;height:1px;background:rgba(255,255,255,0.4);"></div>
    </div>
</section>

{{-- PHILOSOPHY --}}
<section class="b-section" style="display:grid;grid-template-columns:1.2fr 0.8fr;gap:80px;align-items:center;">
    <div style="position:relative;">
        {{-- Ghost text --}}
        <div style="position:absolute;top:-60px;left:-30px;font-family:'Playfair Display',serif;font-style:italic;font-size:clamp(5rem,13vw,14rem);font-weight:300;color:transparent;-webkit-text-stroke:1px rgba(255,255,255,0.04);line-height:0.9;z-index:0;pointer-events:none;user-select:none;">Light.<br>Time.<br>Frame.</div>
        <div style="position:relative;z-index:1;">
            <p style="font-size:0.65rem;letter-spacing:0.25em;text-transform:uppercase;color:rgba(255,255,255,0.3);margin-bottom:24px;">Our Philosophy</p>
            <p style="font-size:1rem;font-weight:300;color:rgba(255,255,255,0.55);line-height:2;margin-bottom:20px;">Photography is not about cameras. It is about light, time, and the stories in between. Every frame we capture is a deliberate act — a negotiation between shadow and luminosity, between the fleeting and the permanent.</p>
            <p style="font-size:1rem;font-weight:300;color:rgba(255,255,255,0.45);line-height:2;">We have spent nearly a decade perfecting the art of visual storytelling for the South Indian wedding and portrait market. Our aesthetic is shaped by restraint, elegance, and raw emotional truth.</p>
        </div>
    </div>
    <div>
        <div class="placeholder-img" style="height:600px;"><span>Studio Philosophy</span></div>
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

{{-- TEAM --}}
<section class="b-section">
    <p style="font-size:0.65rem;letter-spacing:0.25em;text-transform:uppercase;color:rgba(255,255,255,0.3);margin-bottom:60px;">The Artists Behind The Lens</p>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:48px;">
        @foreach([['Harish V.','Lead Photographer'],['Priya M.','Portrait Specialist'],['Arjun R.','Cinematographer']] as $member)
        <div class="b-team-card">
            <div class="b-team-photo"><div class="placeholder-img" style="height:100%;min-height:360px;"><span>{{ $member[0] }}</span></div></div>
            <div class="b-team-name">{{ $member[0] }}</div>
            <div class="b-team-role">{{ $member[1] }}</div>
        </div>
        @endforeach
    </div>
</section>

{{-- CONTACT SECTION TEASER --}}
<section style="padding:80px 48px;background:#000;text-align:center;border-top:1px solid rgba(255,255,255,0.05);">
    <h2 style="font-family:'Playfair Display',serif;font-style:italic;font-weight:300;font-size:clamp(2.5rem,6vw,5rem);color:#fff;margin-bottom:32px;">Let's Create Together</h2>
    <a href="{{ route('brutalism.contact') }}" class="b-btn">Start a Conversation</a>
</section>

{{-- FOOTER --}}
<footer class="b-footer">
    <div class="b-footer-brand">DECIDE-US</div>
    <div class="b-footer-bottom">
        <span>&copy; {{ date('Y') }} Decide-Us Studio</span>
        <ul class="b-footer-links">
            <li><a href="{{ route('brutalism.home') }}">Home</a></li>
            <li><a href="{{ route('brutalism.portfolio') }}">Portfolio</a></li>
            <li><a href="{{ route('brutalism.contact') }}">Contact</a></li>
        </ul>
    </div>
</footer>

@endsection
