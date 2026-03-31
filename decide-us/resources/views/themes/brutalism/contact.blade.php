@extends('themes.brutalism.layouts.app')
@section('title', 'Contact — Decide-Us Studio')

@section('content')

{{-- HEADER --}}
<section style="padding:180px 48px 60px;background:#000;border-bottom:1px solid rgba(255,255,255,0.05);">
    <p style="font-size:0.65rem;letter-spacing:0.3em;text-transform:uppercase;color:rgba(255,255,255,0.3);margin-bottom:20px;">Get in Touch</p>
    <h1 style="font-family:'Bebas Neue',sans-serif;font-size:clamp(5rem,15vw,18rem);line-height:0.85;color:#fff;letter-spacing:-0.01em;">Let's Create<br>Together</h1>
</section>

{{-- CONTACT BODY --}}
<section class="b-section" style="display:grid;grid-template-columns:1fr 1fr;gap:100px;">
    {{-- Contact Info --}}
    <div>
        <p style="font-size:0.65rem;letter-spacing:0.25em;text-transform:uppercase;color:rgba(255,255,255,0.3);margin-bottom:40px;">Reach Us</p>

        @foreach([
            ['fas fa-envelope','studio@decideus.com','Email'],
            ['fas fa-phone','+91 98765 43210','Phone'],
            ['fas fa-map-marker-alt','Chennai, Tamil Nadu, India','Studio'],
            ['fab fa-instagram','@decideus.studio','Instagram'],
        ] as $c)
        <div style="display:flex;align-items:flex-start;gap:20px;margin-bottom:36px;padding-bottom:36px;border-bottom:1px solid rgba(255,255,255,0.05);">
            <i class="{{ $c[0] }}" style="color:rgba(255,255,255,0.25);font-size:0.85rem;margin-top:3px;"></i>
            <div>
                <div style="font-size:0.65rem;letter-spacing:0.18em;text-transform:uppercase;color:rgba(255,255,255,0.25);margin-bottom:6px;">{{ $c[2] }}</div>
                <div style="font-size:0.95rem;font-weight:300;color:rgba(255,255,255,0.7);">{{ $c[1] }}</div>
            </div>
        </div>
        @endforeach

        <div style="margin-top:16px;">
            <p style="font-size:0.65rem;letter-spacing:0.18em;text-transform:uppercase;color:rgba(255,255,255,0.25);margin-bottom:12px;">Studio Hours</p>
            <p style="font-size:0.9rem;font-weight:300;color:rgba(255,255,255,0.5);">Mon – Sat: 10am – 7pm IST</p>
        </div>
    </div>

    {{-- Contact Form --}}
    <div>
        <p style="font-size:0.65rem;letter-spacing:0.25em;text-transform:uppercase;color:rgba(255,255,255,0.3);margin-bottom:40px;">Send a Message</p>
        <form>
            <input type="text" class="b-input" placeholder="Your Name">
            <input type="email" class="b-input" placeholder="Email Address">
            <input type="text" class="b-input" placeholder="Type of Session">
            <textarea class="b-input" rows="5" placeholder="Tell me about your vision..." style="resize:none;"></textarea>
            <button type="submit" class="b-btn-filled b-btn" style="margin-top:12px;">Send Message</button>
        </form>
    </div>
</section>

{{-- FOOTER --}}
<footer class="b-footer">
    <div class="b-footer-brand">DECIDE-US</div>
    <div class="b-footer-bottom">
        <span>&copy; {{ date('Y') }} Decide-Us Studio</span>
        <ul class="b-footer-links">
            <li><a href="{{ route('brutalism.home') }}">Home</a></li>
            <li><a href="{{ route('brutalism.portfolio') }}">Portfolio</a></li>
            <li><a href="{{ route('brutalism.about') }}">About</a></li>
        </ul>
    </div>
</footer>

@endsection
