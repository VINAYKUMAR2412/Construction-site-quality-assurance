{{-- Obsidian & Lime Navigation --}}
<nav class="ob-nav" id="main-nav">
    {{-- Logo --}}
    <a href="{{ url('/') }}" class="ob-nav__logo" id="nav-logo">
        <span class="ob-nav__logo-box">Q</span>
        <span class="ob-nav__logo-text">QASYNC</span>
    </a>

    {{-- Center pill nav --}}
    <div class="ob-nav__pill" id="nav-pill" style="backdrop-filter: blur(10px); background: rgba(0,0,0,0.5);">
        <a href="#work" class="ob-nav__link">Features</a>
        <a href="#process" class="ob-nav__link">Workflow</a>
        <a href="#pricing" class="ob-nav__link">Pricing</a>
        @if (Route::has('login'))
            @auth
                <a href="{{ route('sites.create') }}" class="ob-nav__link">Add Site</a>
            @else
                <a href="{{ route('login') }}" class="ob-nav__link">Login</a>
            @endauth
        @endif
    </div>

    {{-- Right: status + CTA --}}
    <div class="ob-nav__right">
        <div class="ob-nav__status">
            <span class="ob-nav__status-dot"></span>
            <span>SYSTEM ONLINE</span>
        </div>
        <a href="#contact" class="ob-nav__cta" id="nav-cta">Book Demo</a>
    </div>

    {{-- Mobile toggle --}}
    <button class="ob-nav__toggle" id="nav-toggle" aria-label="Toggle menu">
        <span></span><span></span>
    </button>
</nav>

{{-- Mobile overlay --}}
<div class="ob-nav__mobile" id="mobile-overlay">
    <a href="#work">Features</a>
    <a href="#process">Workflow</a>
    <a href="#pricing">Pricing</a>
    <a href="#contact">Demo</a>
    <div class="ob-nav__status" style="margin-top:2rem">
        <span class="ob-nav__status-dot"></span>
        <span>SYSTEM ONLINE</span>
    </div>
</div>
