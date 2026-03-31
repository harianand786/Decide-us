@extends('themes.pastel.layouts.app')
@section('title', 'Decide-Us Studio — Home')
@section('meta_desc', 'Decide-Us Studio — Romantic, heavenly photography for your most cherished moments.')

@section('content')

{{-- HERO --}}
<section class="p-hero p-section" style="padding-top:160px;">
    {{-- Arch-shaped hero image --}}
    <div class="p-hero-arch" style="margin-bottom:-80px;position:relative;z-index:2;">
        <div class="p-arch" style="height:100%;box-shadow:0 30px 80px rgba(180,140,140,0.2);">
            <div class="p-placeholder" style="height:100%;min-height:520px;">
                <span>Hero Photography</span>
            </div>
        </div>
        {{-- Floating stat badges --}}
        <div style="position:absolute;bottom:40px;left:-40px;background:rgba(255,255,255,0.8);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.7);border-radius:14px;padding:14px 20px;box-shadow:0 8px 30px rgba(180,140,140,0.15);">
            <div style="font-size:1.4rem;font-weight:700;color:#2D2926;font-family:'Cormorant',serif;">500+</div>
            <div style="font-size:0.7rem;color:#8C8882;letter-spacing:0.06em;">Sessions Captured</div>
        </div>
        <div style="position:absolute;top:40px;right:-30px;background:rgba(255,255,255,0.8);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.7);border-radius:14px;padding:14px 20px;box-shadow:0 8px 30px rgba(180,140,140,0.15);">
            <div style="font-size:1.4rem;font-weight:700;color:#2D2926;font-family:'Cormorant',serif;">100%</div>
            <div style="font-size:0.7rem;color:#8C8882;letter-spacing:0.06em;">Happy Couples</div>
        </div>
    </div>

    <div style="text-align:center;position:relative;z-index:1;padding-top:100px;">
        <p class="p-hero-eyebrow">Premium Photography Studio</p>
        <h1 class="p-hero-title">Your Moment,<br>Our <em>Masterpiece</em></h1>
        <p class="p-hero-subtitle">We believe every photograph should feel like a poem — soft, true, and impossible to forget.</p>
        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
            <a href="{{ route('pastel.portfolio') }}" class="p-btn p-btn-primary">View Our Work</a>
            <a href="{{ route('pastel.contact') }}" class="p-btn p-btn-outline">Book a Session</a>
        </div>
    </div>
</section>

{{-- FEATURED GALLERY (arch cards) --}}
<section class="p-section">
    <div style="text-align:center;margin-bottom:50px;">
        <p style="font-size:0.72rem;letter-spacing:0.22em;text-transform:uppercase;color:#9D7BAA;font-weight:500;margin-bottom:12px;">Featured Work</p>
        <h2 style="font-family:'Cormorant',serif;font-style:italic;font-weight:300;font-size:clamp(2rem,5vw,4.5rem);color:#2D2926;">Stories We've Told</h2>
    </div>

    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;align-items:start;">
        @foreach([['Weddings','380px','0px'],['Portraits','300px','50px'],['Pre-Wedding','400px','0px'],['Fashion','280px','70px']] as $item)
        <div class="p-gallery-item {{ $loop->even ? '' : '' }}" style="aspect-ratio:unset;">
            <div class="p-arch" style="height:{{ $item[1] }};margin-top:{{ $item[2] }};">
                <div class="p-placeholder" style="height:100%;"><span>{{ $item[0] }}</span></div>
            </div>
            <div class="p-gallery-overlay" style="opacity:1;background:none;position:static;padding:12px 0;">
                <div class="p-gallery-cat">{{ $item[0] }}</div>
                <span class="p-gallery-badge">View</span>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- SERVICES --}}
<section class="p-section" style="background:rgba(255,255,255,0.3);backdrop-filter:blur(10px);">
    <div style="text-align:center;margin-bottom:50px;">
        <p style="font-size:0.72rem;letter-spacing:0.22em;text-transform:uppercase;color:#C97B84;font-weight:500;margin-bottom:12px;">What We Do</p>
        <h2 style="font-family:'Cormorant',serif;font-style:italic;font-weight:300;font-size:clamp(2rem,5vw,4.5rem);color:#2D2926;">Services</h2>
    </div>

    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;">
        @foreach([
            ['💍','Wedding Photography','Full-day coverage of your sacred moments, told with warmth and poetry.'],
            ['🌸','Portrait Sessions','Personal, editorial-style portrait sessions that reveal your truest self.'],
            ['✨','Fine Art & Fashion','Artistic photography rooted in visual storytelling and dream-like aesthetics.'],
        ] as $svc)
        <div class="p-card">
            <div class="p-service-icon">{{ $svc[0] }}</div>
            <h3 style="font-family:'Cormorant',serif;font-style:italic;font-size:1.5rem;font-weight:300;margin-bottom:10px;color:#2D2926;">{{ $svc[1] }}</h3>
            <p style="font-size:0.88rem;color:#8C8882;line-height:1.8;margin-bottom:18px;">{{ $svc[2] }}</p>
            <a href="{{ route('pastel.contact') }}" style="font-size:0.8rem;color:#C97B84;font-weight:500;">Learn More &rarr;</a>
        </div>
        @endforeach
    </div>
</section>

{{-- QUOTE --}}
<section class="p-quote">
    <span class="p-quote-mark">"</span>
    <p class="p-quote-text">Every photograph is a certificate of presence, a gentle proof that something beautiful happened.</p>
    <p class="p-quote-author">— Ananya & Rohit, Wedding Clients</p>
</section>

{{-- CTA BANNER --}}
<section class="p-section" style="padding-top:0;padding-bottom:80px;">
    <div class="p-cta-banner">
        <p style="font-size:0.72rem;letter-spacing:0.22em;text-transform:uppercase;color:rgba(255,255,255,0.65);margin-bottom:16px;">Let's Begin Your Story</p>
        <h2 style="font-family:'Cormorant',serif;font-style:italic;font-size:clamp(2.5rem,6vw,5rem);font-weight:300;color:#fff;margin-bottom:28px;">Ready to Create<br>Memories?</h2>
        <a href="{{ route('pastel.contact') }}" class="p-btn" style="background:rgba(255,255,255,0.25);color:#fff;border:1.5px solid rgba(255,255,255,0.4);backdrop-filter:blur(10px);">Book Your Session</a>
    </div>
</section>

{{-- FOOTER --}}
<footer class="p-footer">
    <div style="display:grid;grid-template-columns:1.5fr 1fr 1fr 1fr;gap:40px;margin-bottom:48px;">
        <div>
            <span class="p-footer-logo">Decide_Us</span>
            <p style="font-size:0.85rem;color:#8C8882;line-height:1.8;max-width:240px;">Premium photography studio capturing your most cherished moments with artistry and grace.</p>
            <div style="display:flex;gap:10px;margin-top:20px;">
                @foreach(['fab fa-instagram','fab fa-facebook-f','fab fa-pinterest-p'] as $icon)
                <a href="#" class="p-footer-social"><i class="{{ $icon }}"></i></a>
                @endforeach
            </div>
        </div>
        <div>
            <p style="font-size:0.72rem;letter-spacing:0.12em;text-transform:uppercase;color:#2D2926;font-weight:600;margin-bottom:16px;">Services</p>
            @foreach(['Weddings','Portraits','Fashion','Pre-Wedding'] as $l)
            <div style="margin-bottom:10px;"><a class="p-footer-link" href="#">{{ $l }}</a></div>
            @endforeach
        </div>
        <div>
            <p style="font-size:0.72rem;letter-spacing:0.12em;text-transform:uppercase;color:#2D2926;font-weight:600;margin-bottom:16px;">Studio</p>
            @foreach(['Portfolio','About Us','Journal','Contact'] as $l)
            <div style="margin-bottom:10px;"><a class="p-footer-link" href="#">{{ $l }}</a></div>
            @endforeach
        </div>
        <div>
            <p style="font-size:0.72rem;letter-spacing:0.12em;text-transform:uppercase;color:#2D2926;font-weight:600;margin-bottom:16px;">Contact</p>
            <p style="font-size:0.85rem;color:#8C8882;margin-bottom:8px;">studio@decideus.com</p>
            <p style="font-size:0.85rem;color:#8C8882;margin-bottom:8px;">+91 98765 43210</p>
            <p style="font-size:0.85rem;color:#8C8882;">Chennai, India</p>
        </div>
    </div>
    <div style="border-top:1px solid rgba(45,41,38,0.06);padding-top:24px;display:flex;justify-content:space-between;align-items:center;">
        <span style="font-size:0.8rem;color:#8C8882;">&copy; {{ date('Y') }} Decide-Us Studio</span>
        <span style="font-size:0.8rem;color:#8C8882;">Crafted with love in Chennai</span>
    </div>
</footer>

@endsection
