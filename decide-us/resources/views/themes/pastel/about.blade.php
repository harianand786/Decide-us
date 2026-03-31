@extends('themes.pastel.layouts.app')
@section('title', 'About — Decide-Us Studio')

@section('content')

{{-- HERO --}}
<section style="padding:160px clamp(20px,6vw,80px) 80px;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;">
        {{-- Left --}}
        <div>
            <span style="display:inline-block;background:linear-gradient(135deg,rgba(201,123,132,0.12),rgba(157,123,170,0.12));color:#9D7BAA;font-size:0.72rem;letter-spacing:0.08em;font-weight:600;padding:5px 14px;border-radius:30px;margin-bottom:20px;">Our Story</span>
            <h1 style="font-family:'Cormorant',serif;font-style:italic;font-weight:300;font-size:clamp(3rem,7vw,6rem);color:#2D2926;line-height:1.05;margin-bottom:24px;">About<br>Decide-Us</h1>
            <p style="font-size:0.95rem;color:#8C8882;line-height:1.9;margin-bottom:20px;">We are a premium photography studio based in Chennai, passionate about capturing the poetry hidden in everyday human experience — the quiet tears of a mother, the stolen glance between two souls in love, the defiant light that breaks through a monsoon afternoon.</p>
            <p style="font-size:0.95rem;color:#8C8882;line-height:1.9;">Founded in 2016, we have grown from a one-person passion project into a team of dedicated visual artists serving clients across South India and beyond.</p>
        </div>
        {{-- Right --}}
        <div style="position:relative;">
            <div class="p-arch" style="height:520px;box-shadow:0 20px 60px rgba(180,140,140,0.18);">
                <div class="p-placeholder" style="height:100%;"><span>About Hero</span></div>
            </div>
            <div style="position:absolute;bottom:-20px;left:-20px;background:rgba(255,255,255,0.8);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.7);border-radius:14px;padding:16px 22px;box-shadow:0 8px 30px rgba(180,140,140,0.12);">
                <div style="font-size:1.4rem;font-weight:300;color:#2D2926;font-family:'Cormorant',serif;font-style:italic;">Award Winning</div>
                <div style="font-size:0.7rem;color:#8C8882;letter-spacing:0.06em;">12 Industry Recognitions</div>
            </div>
        </div>
    </div>
</section>

{{-- MISSION + TESTIMONIAL --}}
<section style="padding:60px clamp(20px,6vw,80px);display:grid;grid-template-columns:2fr 1fr;gap:28px;">
    {{-- Mission Card --}}
    <div class="p-card" style="border-left:4px solid;border-image:linear-gradient(to bottom,#C97B84,#9D7BAA) 1;">
        <p style="font-size:0.72rem;letter-spacing:0.15em;text-transform:uppercase;color:#9D7BAA;font-weight:600;margin-bottom:14px;">Our Mission</p>
        <h2 style="font-family:'Cormorant',serif;font-style:italic;font-size:2.2rem;font-weight:300;color:#2D2926;margin-bottom:16px;">To tell your story<br>with truth and beauty</h2>
        <p style="font-size:0.9rem;color:#8C8882;line-height:1.9;">We approach every session with deep listening and creative intentionality. Our photography is not posed — it is felt. We create the conditions for real emotions to emerge, then we capture them before they vanish.</p>
    </div>

    {{-- Testimonial mini card --}}
    <div class="p-card" style="display:flex;flex-direction:column;justify-content:space-between;">
        <div>
            <div style="font-size:2.5rem;color:rgba(201,123,132,0.3);font-family:'Cormorant',serif;line-height:1;margin-bottom:8px;">"</div>
            <p style="font-size:0.88rem;color:#2D2926;line-height:1.8;font-style:italic;font-family:'Cormorant',serif;">They didn't just photograph our wedding — they transformed it into a timeless story.</p>
        </div>
        <div style="margin-top:24px;">
            <div style="color:#C97B84;font-size:0.75rem;margin-bottom:4px;">★★★★★</div>
            <div style="font-size:0.82rem;font-weight:600;color:#2D2926;">Priya & Arjun</div>
            <div style="font-size:0.75rem;color:#8C8882;">Wedding Clients, Chennai</div>
        </div>
    </div>
</section>

{{-- TEAM --}}
<section class="p-section">
    <div style="text-align:center;margin-bottom:50px;">
        <p style="font-size:0.72rem;letter-spacing:0.22em;text-transform:uppercase;color:#C97B84;font-weight:500;margin-bottom:12px;">The Artists</p>
        <h2 style="font-family:'Cormorant',serif;font-style:italic;font-weight:300;font-size:clamp(2rem,5vw,4rem);color:#2D2926;">Behind The Lens</h2>
    </div>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:28px;">
        @foreach([['Harish V.','Lead Photographer','Weddings & Editorial'],['Priya M.','Portrait Specialist','Fine Art & Portraits'],['Arjun R.','Cinematographer','Films & Story']] as $m)
        <div class="p-team-card">
            <div class="p-team-photo">
                <div class="p-placeholder" style="height:100%;min-height:320px;"><span>{{ $m[0] }}</span></div>
            </div>
            <h3 style="font-family:'Cormorant',serif;font-style:italic;font-size:1.5rem;font-weight:300;color:#2D2926;margin-bottom:4px;">{{ $m[0] }}</h3>
            <p class="p-team-badge">{{ $m[1] }}</p>
            <p style="font-size:0.8rem;color:#8C8882;margin-top:8px;">{{ $m[2] }}</p>
            <div style="margin-top:14px;display:flex;justify-content:center;gap:10px;">
                @foreach(['fab fa-instagram','fab fa-linkedin-in'] as $ic)
                <a href="#" class="p-footer-social" style="width:32px;height:32px;font-size:0.7rem;"><i class="{{ $ic }}"></i></a>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- VALUES --}}
<section style="padding:40px clamp(20px,6vw,80px) 80px;">
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;">
        @foreach([['📷','Authenticity','We honor the real.'],['💛','Warmth','Every session, we care deeply.'],['🌟','Excellence','Craft in every detail.'],['🏆','Recognition','12 awards and counting.']] as $v)
        <div class="p-card" style="text-align:center;padding:28px 20px;">
            <div class="p-service-icon" style="margin:0 auto 14px;">{{ $v[0] }}</div>
            <h4 style="font-size:1rem;font-weight:600;color:#2D2926;margin-bottom:6px;">{{ $v[1] }}</h4>
            <p style="font-size:0.82rem;color:#8C8882;">{{ $v[2] }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- FOOTER --}}
<footer class="p-footer">
    <div style="border-top:1px solid rgba(45,41,38,0.06);padding-top:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
        <span class="p-footer-logo" style="font-size:1.4rem;margin-bottom:0;">Decide_Us</span>
        <span style="font-size:0.8rem;color:#8C8882;">&copy; {{ date('Y') }} Decide-Us Studio</span>
        <div style="display:flex;gap:20px;">
            <a class="p-footer-link" href="{{ route('pastel.home') }}">Home</a>
            <a class="p-footer-link" href="{{ route('pastel.portfolio') }}">Portfolio</a>
            <a class="p-footer-link" href="{{ route('pastel.contact') }}">Contact</a>
        </div>
    </div>
</footer>

@endsection
