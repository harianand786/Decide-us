<!-- Footer Component (resources/views/components/footer.blade.php) -->
<footer class="premium-footer {{ request()->is('/') ? '' : 'mt-5' }}">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="footer-logo">Decide_Us</div>
                <p class="text-muted mt-2 small">Rising beyond moments. Capturing timeless luxury and raw emotion.</p>
            </div>
            <div class="col-md-4 mb-4 mb-md-0 text-md-center">
                <ul class="list-inline mb-0">
                    <li class="list-inline-item mx-2"><a href="{{ url('/portfolio') }}" class="footer-link">Portfolio</a></li>
                    <li class="list-inline-item mx-2"><a href="{{ url('/contact') }}" class="footer-link">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4 text-md-end">
                <style>
                    .social-icons {
                        display: flex;
                        justify-content: flex-end;
                        align-items: center;
                    }

                    @media (max-width: 767px) {
                        .social-icons {
                            justify-content: center;
                            margin-top: 1rem;
                        }
                    }

                    .social-icons a {
                        transition: transform 0.3s ease, opacity 0.3s ease;
                        display: inline-block;
                        text-decoration: none;
                    }

                    .social-icons a:hover {
                        transform: scale(1.15);
                        opacity: 0.8;
                    }

                    .icon-instagram {
                        color: #E1306C !important;
                    }

                    .icon-pinterest {
                        color: #E60023 !important;
                    }

                    .icon-facebook {
                        color: #1877F2 !important;
                    }
                </style>
                <div class="social-icons">
                    <a href="https://www.instagram.com/decide_us?igsh=MW81MWVoeTBsbTdydw==" target="_blank" rel="noopener noreferrer" class="mx-2 fs-5 icon-instagram">
                        <i class="fab fa-instagram"></i>
                    </a>

                    <a href="https://pin.it/6ozQgKVVC" target="_blank" rel="noopener noreferrer" class="mx-2 fs-5 icon-pinterest">
                        <i class="fab fa-pinterest"></i>
                    </a>

                    <a href="https://www.facebook.com/share/1Ah4zJkXcQ/" target="_blank" rel="noopener noreferrer" class="mx-2 fs-5 icon-facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="row mt-5 pt-4 border-top">
            <div class="col-12 text-center text-muted small">
                &copy; {{ date('Y') }} Decide_Us Photography. All rights reserved.
            </div>
        </div>
    </div>
</footer>