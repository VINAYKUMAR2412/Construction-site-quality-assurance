{{-- Marquee Strip — JetBrains Mono --}}
<div class="ob-marquee" aria-hidden="true">
    <div class="ob-marquee__track">
        @php
            $items = ['DEFECT TRACKING', 'REAL-TIME SYNC', 'QA COMPLIANCE', 'PHOTO EVIDENCE', 'SITE AUDITS', 'AUTO-REPORTING', 'SAFETY CHECKS'];
        @endphp
        @foreach($items as $item)
            <span class="ob-marquee__item">{{ $item }}</span>
        @endforeach
        @foreach($items as $item)
            <span class="ob-marquee__item">{{ $item }}</span>
        @endforeach
    </div>
</div>
