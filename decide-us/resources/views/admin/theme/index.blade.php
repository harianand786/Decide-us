@extends('admin.layouts.admin')
@section('title', 'Theme Engine')
@section('page-title', 'Theme Engine')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    /* ═══════════════════════════════════════════════
   THEME ENGINE — ADMIN PANEL
═══════════════════════════════════════════════ */
    .theme-engine-wrapper {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* ── Page Header ── */
    .engine-header {
        margin-bottom: 36px;
    }

    .engine-header h1 {
        font-size: 1.6rem;
        font-weight: 700;
        color: #0f0f1a;
        margin: 0;
    }

    .engine-header p {
        color: #7c7c9a;
        font-size: 0.9rem;
        margin: 6px 0 0;
    }

    .live-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(34, 197, 94, 0.1);
        color: #16a34a;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 30px;
        letter-spacing: 0.02em;
    }

    .live-badge .dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #22c55e;
        animation: pulseDot 1.8s infinite;
    }

    @keyframes pulseDot {

        0%,
        100% {
            opacity: 1;
            transform: scale(1)
        }

        50% {
            opacity: .5;
            transform: scale(.7)
        }
    }

    /* ── Cards Grid ── */
    .themes-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 28px;
    }

    @media(max-width:992px) {
        .themes-grid {
            grid-template-columns: repeat(2, 1fr)
        }
    }

    @media(max-width:640px) {
        .themes-grid {
            grid-template-columns: 1fr
        }
    }

    /* ── Individual Card ── */
    .theme-card {
        border-radius: 20px;
        overflow: hidden;
        border: 2px solid transparent;
        background: #fff;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        transition: transform .35s cubic-bezier(.34, 1.56, .64, 1), box-shadow .35s ease, border-color .25s ease;
        position: relative;
        cursor: default;
    }

    .theme-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(0, 0, 0, .10);
    }

    .theme-card.is-active {
        border-color: #7c3aed;
        box-shadow: 0 0 0 4px rgba(124, 58, 237, .15), 0 12px 35px rgba(0, 0, 0, .09);
    }

    /* ── Active Badge ── */
    .card-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 5;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 4px 11px;
        border-radius: 30px;
        letter-spacing: .04em;
        opacity: 0;
        transform: scale(.7);
        transition: all .3s cubic-bezier(.34, 1.56, .64, 1);
    }

    .card-badge.show {
        opacity: 1;
        transform: scale(1);
    }

    .badge-active {
        background: #7c3aed;
        color: #fff;
    }

    /* ═══════════════════════════════════════
   MINI PREVIEW WINDOWS
═══════════════════════════════════════ */
    .card-preview-window {
        height: 200px;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .mini-nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px;
        flex-shrink: 0;
    }

    .mini-nav-logo {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: .08em;
        opacity: .9;
    }

    .mini-nav-links {
        display: flex;
        gap: 10px;
    }

    .mini-nav-link {
        width: 18px;
        height: 3px;
        border-radius: 2px;
        opacity: .5;
    }

    .mini-hero {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        padding: 14px 16px 16px;
        gap: 8px;
    }

    .mini-eyebrow {
        height: 5px;
        width: 28%;
        border-radius: 3px;
        opacity: .5;
    }

    .mini-title {
        height: 18px;
        width: 72%;
        border-radius: 4px;
    }

    .mini-subtitle {
        height: 8px;
        width: 44%;
        border-radius: 4px;
        opacity: .55;
    }

    .mini-btn {
        height: 22px;
        width: 74px;
        margin-top: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .5rem;
        font-weight: 700;
        letter-spacing: .07em;
        text-transform: uppercase;
        opacity: .95;
    }

    /* ── Classic Preview ── */
    .preview-classic .card-preview-window {
        background: #f9f9f9;
    }

    .preview-classic .mini-nav {
        background: #0a0a0a;
    }

    .preview-classic .mini-nav-logo {
        color: #D4AF37;
        font-family: 'Georgia', serif;
    }

    .preview-classic .mini-nav-link {
        background: #fff;
    }

    .preview-classic .mini-hero {
        background: #fff;
    }

    .preview-classic .mini-eyebrow {
        background: #D4AF37;
    }

    .preview-classic .mini-title {
        background: #1a1a1a;
    }

    .preview-classic .mini-subtitle {
        background: #888;
    }

    .preview-classic .mini-btn {
        background: #1a1a1a;
        color: #fff;
        border-radius: 0;
    }

    /* ── Brutalism Preview ── */
    .preview-brutalism .card-preview-window {
        background: #000;
    }

    .preview-brutalism .mini-nav {
        background: #000;
        border-bottom: 1px solid rgba(255, 255, 255, .07);
    }

    .preview-brutalism .mini-nav-logo {
        color: #fff;
        font-family: 'Arial Black', sans-serif;
        letter-spacing: .18em;
    }

    .preview-brutalism .mini-nav-link {
        background: rgba(255, 255, 255, .2);
    }

    .preview-brutalism .mini-hero {
        background: #000;
        position: relative;
        overflow: hidden;
    }

    /* Ghost text behind hero */
    .preview-brutalism .mini-hero::before {
        content: 'DECIDE US';
        position: absolute;
        font-family: 'Arial Black', sans-serif;
        font-size: 3rem;
        color: transparent;
        -webkit-text-stroke: 1px rgba(255, 255, 255, .07);
        white-space: nowrap;
        letter-spacing: -.02em;
        top: 50%;
        left: -5px;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .preview-brutalism .mini-eyebrow {
        background: rgba(255, 255, 255, .2);
    }

    .preview-brutalism .mini-title {
        background: #fff;
        border-radius: 0;
    }

    .preview-brutalism .mini-subtitle {
        background: rgba(255, 255, 255, .3);
        border-radius: 0;
    }

    .preview-brutalism .mini-btn {
        background: transparent;
        color: #fff;
        border-radius: 0;
        border: 1px solid rgba(255, 255, 255, .35);
    }

    /* ── Pastel Preview ── */
    .preview-pastel .card-preview-window {
        background: #f0f0f5;
        background-image: radial-gradient(ellipse 70% 50% at 20% 0%, rgba(244, 197, 197, 0.6) 0%, transparent 70%),
            radial-gradient(ellipse 50% 40% at 80% 80%, rgba(184, 212, 237, 0.5) 0%, transparent 70%);
    }

    .preview-pastel .mini-nav {
        background: rgba(255, 255, 255, .7);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid rgba(255, 255, 255, .6);
        border-radius: 0 0 14px 14px;
        margin: 0 10px;
        margin-bottom: auto;
    }

    .preview-pastel .mini-nav-logo {
        color: #2D2926;
        font-style: italic;
        font-family: 'Georgia', serif;
        font-weight: 400;
    }

    .preview-pastel .mini-nav-link {
        background: #c7b4bb;
        border-radius: 3px;
    }

    .preview-pastel .mini-hero {
        background: transparent;
        align-items: center;
        text-align: center;
    }

    /* Arch shape */
    .preview-pastel .mini-hero::before {
        content: '';
        position: absolute;
        width: 50px;
        height: 75px;
        border-radius: 50px 50px 0 0;
        background: linear-gradient(135deg, rgba(244, 197, 197, 0.7), rgba(184, 212, 237, 0.5));
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255, 255, 255, .5);
        top: 14px;
        left: 50%;
        transform: translateX(-50%);
    }

    .preview-pastel .mini-eyebrow {
        background: #C97B84;
        margin: 0 auto;
        border-radius: 4px;
        position: relative;
        z-index: 2;
    }

    .preview-pastel .mini-title {
        background: linear-gradient(135deg, #C97B84, #9D7BAA);
        margin: 0 auto;
        border-radius: 6px;
        position: relative;
        z-index: 2;
    }

    .preview-pastel .mini-subtitle {
        background: #8C8882;
        margin: 0 auto;
        border-radius: 3px;
        position: relative;
        z-index: 2;
    }

    .preview-pastel .mini-btn {
        background: linear-gradient(135deg, #C97B84, #9D7BAA);
        color: #fff;
        border-radius: 30px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    /* ── Card Info Section ── */
    .card-info {
        padding: 20px 22px 22px;
        border-top: 1px solid rgba(0, 0, 0, .05);
    }

    .card-vibe {
        font-size: .68rem;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #9b9bb5;
        margin-bottom: 5px;
    }

    .card-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: #0f0f1a;
        margin: 0 0 5px;
    }

    .card-desc {
        font-size: .82rem;
        color: #6c6c88;
        margin: 0 0 16px;
        line-height: 1.5;
    }

    /* ── Live Preview Link ── */
    .card-live-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 16px;
        font-size: .75rem;
        font-weight: 600;
        color: #7c3aed;
        text-decoration: none;
        background: rgba(124, 58, 237, .07);
        padding: 5px 12px;
        border-radius: 20px;
        transition: background .2s ease;
    }

    .card-live-link:hover {
        background: rgba(124, 58, 237, .14);
        color: #6d28d9;
    }

    .card-live-link.hidden {
        display: none;
    }

    /* ── Card Action Buttons ── */
    .card-actions {
        display: flex;
        gap: 10px;
    }

    .btn-preview-theme {
        flex: 1;
        padding: 9px 14px;
        border: 1.5px solid #e0e0f0;
        background: transparent;
        color: #6c6c88;
        border-radius: 10px;
        font-size: .82rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .25s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        text-decoration: none;
    }

    .btn-preview-theme:hover {
        border-color: #f59e0b;
        color: #f59e0b;
        background: rgba(245, 158, 11, .05);
    }

    .btn-apply-theme {
        flex: 1;
        padding: 9px 14px;
        border: none;
        background: #7c3aed;
        color: #fff;
        border-radius: 10px;
        font-size: .82rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .25s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        box-shadow: 0 4px 12px rgba(124, 58, 237, .25);
    }

    .btn-apply-theme:hover {
        background: #6d28d9;
        box-shadow: 0 6px 20px rgba(124, 58, 237, .35);
        transform: translateY(-1px);
    }

    .btn-apply-theme:disabled,
    .btn-preview-theme:disabled {
        opacity: .45;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    /* ── Saving Overlay ── */
    #saving-overlay {
        position: fixed;
        inset: 0;
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(5px);
        z-index: 10000;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 16px;
        opacity: 0;
        visibility: hidden;
        transition: all .3s ease;
    }

    #saving-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .saving-spinner {
        width: 48px;
        height: 48px;
        border: 3px solid rgba(124, 58, 237, .15);
        border-top-color: #7c3aed;
        border-radius: 50%;
        animation: spin .8s linear infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    .saving-text {
        font-size: .9rem;
        font-weight: 600;
        color: #333;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
</style>
@endpush

@section('content')
<div class="theme-engine-wrapper">

    {{-- Page Header --}}
    <div class="engine-header d-flex justify-content-between align-items-center">
        <div>
            <h1>🎨 Theme Engine</h1>
            <p>Select your website's active design system. Changes apply globally and instantly.</p>
        </div>
        <div class="live-badge">
            <span class="dot"></span>
            Live: <strong id="live-theme-name" class="ms-1">{{ $themes[$activeTheme]['name'] ?? 'Classic Studio' }}</strong>
        </div>
    </div>

    {{-- Theme Cards --}}
    <div class="themes-grid">
        @foreach ($themes as $themeKey => $theme)
        @php $isActive = $activeTheme === $themeKey; @endphp
        <div class="theme-card preview-{{ str_replace('theme-', '', $themeKey) }} {{ $isActive ? 'is-active' : '' }}"
            id="card-{{ $themeKey }}">

            {{-- Active badge --}}
            <div class="card-badge badge-active {{ $isActive ? 'show' : '' }}" id="badge-active-{{ $themeKey }}">
                ✓ Active
            </div>

            {{-- Mini Preview --}}
            <div class="card-preview-window">
                <div class="mini-nav">
                    <div class="mini-nav-logo">Decide_Us</div>
                    <div class="mini-nav-links">
                        <div class="mini-nav-link"></div>
                        <div class="mini-nav-link"></div>
                        <div class="mini-nav-link"></div>
                    </div>
                </div>
                <div class="mini-hero">
                    <div class="mini-eyebrow"></div>
                    <div class="mini-title"></div>
                    <div class="mini-subtitle"></div>
                    <div class="mini-btn">View Work</div>
                </div>
            </div>

            {{-- Card Info --}}
            <div class="card-info">
                <div class="card-vibe">{{ $theme['vibe'] }}</div>
                <h3 class="card-name">{{ $theme['name'] }}</h3>
                <p class="card-desc">{{ $theme['description'] }}</p>

                @if ($theme['is_separate'])
                <a href="{{ $theme['preview_url'] }}" target="_blank" class="card-live-link">
                    <i class="fas fa-external-link-alt"></i> Open Live Preview
                </a>
                @endif

                <div class="card-actions">
                    <a href="{{ $theme['preview_url'] }}" target="_blank"
                        class="btn-preview-theme {{ !$theme['is_separate'] ? 'd-none' : '' }}">
                        <i class="fas fa-eye"></i> Preview
                    </a>
                    <button class="btn-apply-theme {{ $theme['is_separate'] ? 'flex-grow-1' : '' }}"
                        onclick="applyTheme('{{ $themeKey }}', '{{ $theme['css_file'] }}', '{{ $theme['name'] }}')"
                        id="btn-apply-{{ $themeKey }}"
                        {{ $isActive ? 'disabled' : '' }}>
                        <i class="fas fa-check"></i>
                        {{ $isActive ? 'Currently Active' : 'Set as Active' }}
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Info Note --}}
    <div class="mt-4 p-3 rounded-3" style="background:rgba(124,58,237,.06);border:1px solid rgba(124,58,237,.12);">
        <p class="mb-0" style="font-size:.82rem;color:#555;font-family:'Plus Jakarta Sans',sans-serif;">
            <i class="fas fa-info-circle me-2" style="color:#7c3aed;"></i>
            <strong>Brutalism</strong> and <strong>Ethereal Pastel</strong> are separate full websites. Use "Open Live Preview" to visit them. <strong>"coming soon"</strong> in live...!
        </p>
    </div>

</div>

{{-- Saving Overlay --}}
<div id="saving-overlay">
    <div class="saving-spinner"></div>
    <div class="saving-text">Updating Theme Engine...</div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const CSRF = '{{ csrf_token() }}';
    const APPLY_URL = '{{ route("admin.theme.update") }}';
    let currentActiveTheme = '{{ $activeTheme }}';

    function applyTheme(themeKey, cssFile, themeName) {
        if (themeKey === currentActiveTheme) return;
        document.getElementById('saving-overlay').classList.add('active');

        fetch(APPLY_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                },
                body: JSON.stringify({
                    theme: themeKey
                })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    // Update old active card
                    const oldCard = document.getElementById('card-' + currentActiveTheme);
                    if (oldCard) {
                        oldCard.classList.remove('is-active');
                        const oldBadge = document.getElementById('badge-active-' + currentActiveTheme);
                        if (oldBadge) oldBadge.classList.remove('show');
                        const oldBtn = document.getElementById('btn-apply-' + currentActiveTheme);
                        if (oldBtn) {
                            oldBtn.disabled = false;
                            oldBtn.innerHTML = '<i class="fas fa-check"></i> Set as Active';
                        }
                    }

                    // Mark new active card
                    currentActiveTheme = themeKey;
                    const newCard = document.getElementById('card-' + themeKey);
                    if (newCard) newCard.classList.add('is-active');
                    const newBadge = document.getElementById('badge-active-' + themeKey);
                    if (newBadge) newBadge.classList.add('show');
                    const newBtn = document.getElementById('btn-apply-' + themeKey);
                    if (newBtn) {
                        newBtn.disabled = true;
                        newBtn.innerHTML = '<i class="fas fa-check"></i> Currently Active';
                    }

                    // Update live badge
                    document.getElementById('live-theme-name').textContent = themeName;

                    setTimeout(() => {
                        document.getElementById('saving-overlay').classList.remove('active');
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: `✨ ${themeName} is now active!`,
                            showConfirmButton: false,
                            timer: 3500,
                            timerProgressBar: true,
                        });
                    }, 400);
                } else {
                    throw new Error('API failure');
                }
            })
            .catch(() => {
                document.getElementById('saving-overlay').classList.remove('active');
                Swal.fire({
                    icon: 'error',
                    title: 'Failed',
                    text: 'Could not update theme. Try again.'
                });
            });
    }
</script>
@endpush