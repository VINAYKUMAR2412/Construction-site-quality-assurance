{{-- Newsletter CTA --}}
<section class="ob-newsletter" id="newsletter">
    <div class="ob-newsletter__container">
        <div class="ob-section-label mono-xs"><span class="ob-nav__status-dot"></span> INSIGHTS</div>
        <h2 class="ob-newsletter__title">Build better<br/>every day</h2>
        <p class="ob-newsletter__sub">Get weekly case studies on how top contractors are eliminating rework and improving site QA.</p>
        <form class="ob-newsletter__form" onsubmit="event.preventDefault();this.querySelector('.ob-newsletter__success').style.display='flex';this.querySelector('.ob-newsletter__input-group').style.display='none';">
            <div class="ob-newsletter__input-group">
                <input type="email" class="ob-newsletter__input" placeholder="name@contractor.com" required id="newsletter-email"/>
                <button type="submit" class="ob-btn ob-btn--lime">Subscribe</button>
            </div>
            <div class="ob-newsletter__success" style="display:none"><span style="color:var(--lime)">✓</span> You're on the list.</div>
        </form>
        <p class="ob-newsletter__disclaimer mono-xs">Join 5,000+ construction professionals. Unsubscribe anytime.</p>
    </div>
</section>
