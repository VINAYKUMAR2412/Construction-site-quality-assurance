@extends('layouts.cinematic')

@section('title', 'SUPER — Design & Engineering Studio')
@section('meta_description', 'A futuristic design studio crafting next-generation digital products with obsidian-grade precision and neon lime impact.')

@section('content')

{{-- Floating Shell Container --}}
<div class="ob-shell">

    @include('cinematic.partials.nav')

    @include('cinematic.partials.hero')

    @include('cinematic.partials.marquee')

    @include('cinematic.partials.bento')

    @include('cinematic.partials.process')

    @include('cinematic.partials.testimonials')

    @include('cinematic.partials.pricing')

    @include('cinematic.partials.newsletter')

    @include('cinematic.partials.footer')

</div>

{{-- Back to Top --}}
<button class="ob-back-to-top" id="back-to-top" aria-label="Back to top">↑</button>

@endsection
