@extends('themes.pastel.layouts.app')
@section('title', 'Contact — Decide-Us Studio')

@section('content')

{{-- HEADER --}}
<section style="padding:160px clamp(20px,6vw,80px) 70px;text-align:center;">
    <p style="font-size:0.72rem;letter-spacing:0.22em;text-transform:uppercase;color:#9D7BAA;font-weight:500;margin-bottom:12px;">Get In Touch</p>
    <h1 style="font-family:'Cormorant',serif;font-style:italic;font-weight:300;font-size:clamp(3rem,8vw,7rem);color:#2D2926;line-height:1.05;margin-bottom:12px;">
        <span style="background:linear-gradient(135deg,#C97B84,#9D7BAA);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;">Let's Create</span><br>Together
    </h1>
    <p style="font-size:0.95rem;color:#8C8882;max-width:450px;margin:0 auto;">We'd love to hear about your story. Drop us a message and we'll get back to you within 24 hours.</p>
</section>

{{-- CONTACT BODY --}}
<section style="padding:0 clamp(20px,6vw,80px) 80px;display:grid;grid-template-columns:1fr 1.6fr;gap:40px;">

    {{-- Contact Info Glass Cards --}}
    <div style="display:flex;flex-direction:column;gap:16px;">
        @foreach([
            ['📧','Email Us','studio@decideus.com','For bookings, enquiries'],
            ['📞','Call Us','+91 98765 43210','Mon–Sat, 10am to 7pm IST'],
            ['📍','Find Us','Chennai, Tamil Nadu, India','South India based'],
            ['📸','Instagram','@decideus.studio','See our latest work'],
        ] as $c)
        <div class="p-card p-contact-card" style="padding:20px 24px;">
            <div class="p-contact-icon">{{ $c[0] }}</div>
            <div>
                <div style="font-size:0.72rem;letter-spacing:0.1em;text-transform:uppercase;color:#9D7BAA;font-weight:600;margin-bottom:3px;">{{ $c[1] }}</div>
                <div style="font-size:0.92rem;color:#2D2926;font-weight:500;margin-bottom:2px;">{{ $c[2] }}</div>
                <div style="font-size:0.78rem;color:#8C8882;">{{ $c[3] }}</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Contact Form Card --}}
    <div class="p-card" style="padding:40px;">
        <p style="font-size:0.72rem;letter-spacing:0.15em;text-transform:uppercase;color:#9D7BAA;font-weight:600;margin-bottom:28px;">Send a Message</p>
        <form>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:0;">
                <div>
                    <label style="font-size:0.72rem;letter-spacing:0.08em;text-transform:uppercase;color:#8C8882;display:block;margin-bottom:6px;">First Name</label>
                    <input type="text" class="p-input" placeholder="Priya" style="margin-bottom:0;">
                </div>
                <div>
                    <label style="font-size:0.72rem;letter-spacing:0.08em;text-transform:uppercase;color:#8C8882;display:block;margin-bottom:6px;">Last Name</label>
                    <input type="text" class="p-input" placeholder="Sharma" style="margin-bottom:0;">
                </div>
            </div>
            <div style="margin-top:14px;">
                <label style="font-size:0.72rem;letter-spacing:0.08em;text-transform:uppercase;color:#8C8882;display:block;margin-bottom:6px;">Email</label>
                <input type="email" class="p-input" placeholder="hello@example.com" style="margin-bottom:0;">
            </div>
            <div style="margin-top:14px;">
                <label style="font-size:0.72rem;letter-spacing:0.08em;text-transform:uppercase;color:#8C8882;display:block;margin-bottom:6px;">Type of Session</label>
                <select class="p-input" style="margin-bottom:0;cursor:pointer;">
                    <option>— Select —</option>
                    <option>Wedding Photography</option>
                    <option>Portrait Session</option>
                    <option>Pre-Wedding</option>
                    <option>Fashion / Editorial</option>
                    <option>Other</option>
                </select>
            </div>
            <div style="margin-top:14px;">
                <label style="font-size:0.72rem;letter-spacing:0.08em;text-transform:uppercase;color:#8C8882;display:block;margin-bottom:6px;">Your Message</label>
                <textarea class="p-input" placeholder="Tell us about your vision — dates, locations, the feelings you want to capture..." rows="5" style="resize:none;margin-bottom:0;"></textarea>
            </div>
            <div style="margin-top:24px;">
                <button type="submit" class="p-btn p-btn-primary" style="width:100%;justify-content:center;display:flex;align-items:center;gap:8px;">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </div>
        </form>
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
            <a class="p-footer-link" href="{{ route('pastel.about') }}">About</a>
        </div>
    </div>
</footer>

@endsection
