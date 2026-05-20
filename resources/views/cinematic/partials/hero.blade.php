{{-- Hero — Split Grid --}}
<section class="ob-hero" id="hero" style="position: relative; overflow: hidden; z-index: 0;">
    {{-- Video Background --}}
    <video 
        src="https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20260418_080021_d598092b-c4c2-4e53-8e46-94cf9064cd50.mp4"
        autoplay loop muted playsinline
        style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; z-index:-1;"
    ></video>

    {{-- Dark Gradient Overlay to ensure text legibility over the video --}}
    <div style="position:absolute; inset:0; background: linear-gradient(to right, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0.85) 100%); z-index:-1;"></div>

    <div class="ob-hero__grid" style="z-index: 1;">
        {{-- Left: Giant Typography --}}
        <div class="ob-hero__left">
            <div class="ob-hero__label">
                <span class="ob-nav__status-dot"></span>
                <span>REAL-TIME SITE ASSURANCE</span>
            </div>
            <h1 class="ob-hero__title" style="font-size: clamp(3rem, 6vw, 6rem);">
                Daily update on<br/>
                <span class="ob-hero__title-accent">construction</span><br/>
                quality assurance.
            </h1>
            <p class="ob-hero__sub" style="font-family: var(--font-body); font-size: 1.1rem; line-height: 1.5; color: rgba(255,255,255,0.8);">
                Daily Update on Construction Quality Assurance at Site: Designing a system for real-time updates on construction quality assurance.
            </p>
            <div class="ob-hero__actions" style="margin-top: 2rem;">
                <a href="#work" class="ob-btn ob-btn--lime" id="hero-cta" style="box-shadow: 0 0 20px rgba(204,255,0,0.2);">Explore Features</a>
                <a href="#process" class="ob-btn ob-btn--ghost" style="backdrop-filter: blur(4px);">How it works →</a>
            </div>
        </div>

        {{-- Right: Floating Mockup with Liquid Glass Enhancements --}}
        <div class="ob-hero__right">
            <div class="ob-hero__mockup liquid-glass" style="background: rgba(10,10,10,0.6); backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
                {{-- Browser shell --}}
                <div class="ob-hero__shell">
                    <div class="ob-hero__shell-dots">
                        <span></span><span></span><span></span>
                    </div>
                    <div class="ob-hero__shell-url">
                        <span class="mono-xs">qasync.app/site-alpha</span>
                    </div>
                </div>
                <div class="ob-hero__shell-body">
                    {{-- Floating metric cards --}}
                    <div class="ob-hero__float-card ob-hero__float-card--1 liquid-glass-strong" style="border: 1px solid rgba(255,255,255,0.1);">
                        <div class="mono-xs" style="color:rgba(255,255,255,0.7)">DEFECTS</div>
                        <div style="font-size:1.75rem;font-weight:700;color:#ccff00">-45%</div>
                    </div>
                    <div class="ob-hero__float-card ob-hero__float-card--2 liquid-glass-strong" style="border: 1px solid rgba(255,255,255,0.1);">
                        <div class="mono-xs" style="color:rgba(255,255,255,0.7)">INSPECTIONS</div>
                        <div style="font-size:1.5rem;font-weight:700">142</div>
                    </div>
                    <div class="ob-hero__float-card ob-hero__float-card--3 liquid-glass-strong" style="border: 1px solid rgba(255,255,255,0.1);">
                        <div class="ob-hero__ai-tag">
                            <span class="ob-nav__status-dot"></span>
                            AI Audit
                        </div>
                    </div>
                    {{-- Mini bar chart --}}
                    <div class="ob-hero__bars">
                        <div class="ob-hero__bar" style="height:40%"></div>
                        <div class="ob-hero__bar" style="height:65%"></div>
                        <div class="ob-hero__bar" style="height:85%"></div>
                        <div class="ob-hero__bar ob-hero__bar--accent" style="height:100%; box-shadow: 0 0 15px rgba(204,255,0,0.4);"></div>
                        <div class="ob-hero__bar" style="height:70%"></div>
                        <div class="ob-hero__bar" style="height:50%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="ob-hero__scroll">
        <span class="mono-xs">SCROLL</span>
        <div class="ob-hero__scroll-line"></div>
    </div>
</section>
