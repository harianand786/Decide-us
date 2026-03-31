// Sticky Navbar
window.addEventListener('scroll', function () {
    const navbar = document.querySelector('.navbar');
    // We only apply scrolled class if we scroll past 50px
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        // If we are back at top and it's home or portfolio, remove it.
        // The blades have {{ request()->is() ? '' : 'scrolled' }} logic initialized on page load for internal pages.
        navbar.classList.remove('scrolled');
    }
});

// Scroll Fade Animations
document.addEventListener('DOMContentLoaded', function () {
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.15
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const fadeElements = document.querySelectorAll('.fade-in-up');
    fadeElements.forEach(el => observer.observe(el));
});

// Portfolio Fullscreen Cinematic Slideshow
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.slide');
    if (slides.length > 0) {
        let currentSlide = 0;
        // Change slide every 6 seconds to allow the subtle zoom (Ken burns) to play out nicely
        setInterval(() => {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }, 6000);
    }
});

// Portfolio Ambient Audio Control
document.addEventListener('DOMContentLoaded', function () {
    const audio = document.getElementById('ambientAudio');
    const toggleBtn = document.getElementById('audioToggle');

    if (audio && toggleBtn) {
        // Force audio volume to 40% so it's ambient and not jarring
        audio.volume = 0.4;

        toggleBtn.addEventListener('click', function () {
            if (audio.paused) {
                audio.play();
                toggleBtn.innerHTML = '<i class="fas fa-volume-up fs-4"></i>';
            } else {
                audio.pause();
                toggleBtn.innerHTML = '<i class="fas fa-volume-mute fs-4"></i>';
            }
        });
    }
});

// Smooth Scroll for Anchors (like "View Story" button and Mouse indicator)
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80, // Offset for fixed navbar
                    behavior: 'smooth'
                });
            }
        });
    });
});
