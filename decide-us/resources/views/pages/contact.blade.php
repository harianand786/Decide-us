@extends('layouts.app')

@section('title', 'Contact | Decide_Us Photography')

@section('content')
<!-- Global Watermark -->
<style>
    .page-watermark {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 80%;
        max-width: 600px;
        opacity: 0.03;
        z-index: 0;
        pointer-events: none;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .page-watermark img {
        width: 100%;
        height: auto;
        filter: grayscale(100%);
    }
    main { position: relative; z-index: 1; }
</style>
<div class="page-watermark">
    <img src="{{ asset('assets/images/logo.png') }}" alt="Decide-Us Watermark">
</div>

<!-- Page Header -->
<section class="section pb-0 mt-5 pt-5">
    <div class="container text-center pt-5 fade-in-up">
        <h1 class="display-3 font-heading text-uppercase">Inquire</h1>
        <p class="text-muted text-uppercase mt-2" style="letter-spacing: 2px;">Let's Connect</p>
    </div>
</section>

<!-- Contact Form Section -->
<section class="section pt-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-5 mb-lg-0 fade-in-up">
                <h2 class="font-heading mb-4">We would love to hear from you.</h2>
                <p class="text-muted mb-5">Please fill out the form, and our studio manager will be in touch within
                    24-48 hours. For direct inquiries, feel free to email or call us.</p>

                <div class="mb-4">
                    <h6 class="text-uppercase text-muted" style="letter-spacing: 1px;">Email</h6>
                    <a class="fs-5" href="mailto:decideus@gmail.com">decideus@gmail.com</a>
                </div>
                <div class="mb-4">
                    <h6 class="text-uppercase text-muted" style="letter-spacing: 1px;">Phone</h6>
                    <a class="fs-5" href="tel:6379445002">+91 63794 45002</a>
                </div>
                <div class="mb-4">
                    <h6 class="text-uppercase text-muted" style="letter-spacing: 1px;">Studio</h6>
                    <p class="fs-6 text-muted">1A, 1st Floor, 1st Cross Street, Sivanandha Colony, <br>Coimbatore - 641001</p>
                </div>
            </div>
            <div class="col-lg-6 offset-lg-1 fade-in-up" style="transition-delay: 0.2s;">
                @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif

                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <form action="{{ route('inquiry.store') }}" method="POST" class="bg-light p-5 premium-card">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Name</label>
                            <input type="text" name="name"
                                class="form-control rounded-0 border-0 border-bottom bg-transparent px-0 shadow-none"
                                placeholder="Enter your name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Email</label>
                            <input type="email" name="email"
                                class="form-control rounded-0 border-0 border-bottom bg-transparent px-0 shadow-none"
                                placeholder="Enter your email">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Phone</label>
                            <input type="tel" name="phone"
                                class="form-control rounded-0 border-0 border-bottom bg-transparent px-0 shadow-none"
                                placeholder="Enter Your Number">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Event Date</label>
                            <input type="date" name="event_date"
                                class="form-control rounded-0 border-0 border-bottom bg-transparent px-0 shadow-none">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small text-uppercase">Event Type</label>
                            <select name="event_type"
                                class="form-select rounded-0 border-0 border-bottom bg-transparent px-0 shadow-none">
                                <option selected>Wedding</option>
                                <option>Pre-Wedding</option>
                                <option>Fashion/Editorial</option>
                                <option>Private Event</option>
                            </select>
                        </div>
                        <div class="col-12 mt-4">
                            <label class="form-label text-muted small text-uppercase">Message (Details, Location,
                                etc.)</label>
                            <textarea name="message" class="form-control rounded-0 border-0 border-bottom bg-transparent px-0 shadow-none"
                                rows="4"></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-premium w-100">Submit Inquiry</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Map Placeholder -->
        <div class="row mt-5 pt-5 fade-in-up">
            <div class="col-12">
                <div style="height:400px; overflow:hidden; border-radius:10px;">

                    <iframe
                        src="https://www.google.com/maps?q=coimbatore,TamilNadu&output=embed"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        loading="lazy"
                        allowfullscreen="">
                    </iframe>

                </div>
            </div>
        </div>

    </div>
    </div>
    </div>
</section>
@endsection