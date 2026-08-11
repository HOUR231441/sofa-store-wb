@extends('layouts.app')

@section('title', 'LK Sofa | Luxury Sofas')

@section('content')

<section class="hero">
    <div class="hero-copy">
        <p class="eyebrow">{{ __('app.premium_collection') }}</p>

        <h1>{{ __('app.hero_title') }}</h1>
        <p>{{ __('app.hero_copy') }}</p>

        <div class="hero-actions">
            <a class="btn" href="{{ route('sofas.index') }}">{{ __('app.view_sofas') }}</a>
            <a class="btn btn-ghost" href="{{ route('contact') }}">{{ __('app.request_quote') }}</a>
        </div>
    </div>

    <div class="hero-card">
        <img src="{{ asset('images/sofa1.png') }}" alt="Sofa">
        <div class="hero-note">
            <span>New collection</span>
            <strong>10 designer pieces</strong>
        </div>
    </div>
</section>

<section class="trust-strip" aria-label="Store highlights">
    <div><strong>Indoor & outdoor</strong><span>Curated for every room</span></div>
    <div><strong>Certified materials</strong><span>FSC and OEKO-TEX options</span></div>
    <div><strong>Design support</strong><span>Quotations and room guidance</span></div>
</section>

<section class="section">
    <div class="section-title">
        <div>
            <p class="eyebrow">{{ __('app.featured') }}</p>
            <h2>{{ __('app.customer_favorites') }}</h2>
        </div>
        <a href="{{ route('sofas.index') }}">{{ __('app.browse_all_sofas') }}</a>
    </div>

    <div class="grid">
        @foreach($featured as $product)
            @include('products.card', ['product' => $product])
        @endforeach
    </div>
</section>

<section class="split-section">
    <div>
        <p class="eyebrow">Made for real rooms</p>
        <h2>Choose by space, not just by style.</h2>
    </div>
    <div class="feature-list">
        <a href="{{ route('sofas.index', ['category' => 'Indoor']) }}">
            <span>01</span>
            <strong>{{ __('app.indoor') }} {{ __('app.sofas') }}</strong>
            <small>Sectionals, compact seats, and refined lounge silhouettes.</small>
        </a>
        <a href="{{ route('sofas.index', ['category' => 'Outdoor']) }}">
            <span>02</span>
            <strong>{{ __('app.outdoor') }} {{ __('app.sofas') }}</strong>
            <small>Weather-ready comfort for patios, terraces, and gardens.</small>
        </a>
    </div>
</section>

@endsection
