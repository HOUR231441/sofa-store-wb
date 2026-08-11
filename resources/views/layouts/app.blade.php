<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LK Sofa')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header">
    <a class="brand" href="{{ route('home') }}" aria-label="LK Sofa home">
        <span>LK</span>
        <span>SOFA</span>
    </a>
    <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="siteNav">
        <span></span>
        <span></span>
    </button>
    <nav id="siteNav">
        <a href="{{ route('home') }}">{{ __('app.home') }}</a>
        <a href="{{ route('sofas.index') }}">{{ __('app.sofas') }}</a>
        <a href="{{ route('contact') }}">{{ __('app.contact') }}</a>
        <a href="{{ route('cart.index') }}">{{ __('app.cart') }} ({{ array_sum(session('cart', [])) }})</a>
        @auth
            @if(auth()->user()->is_admin)
                <a href="{{ route('admin.dashboard') }}">{{ __('app.admin') }}</a>
            @endif
            <form class="nav-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">{{ __('app.logout') }}</button>
            </form>
        @else
            <a href="{{ route('login') }}">{{ __('app.login') }}</a>
            <a class="btn-small" href="{{ route('register') }}">{{ __('app.register') }}</a>
        @endauth
        <div class="language-switcher" aria-label="{{ __('app.language') }}">
            <form method="POST" action="{{ route('language.update', 'en') }}">
                @csrf
                <button @class(['active' => app()->getLocale() === 'en']) type="submit">{{ __('app.english') }}</button>
            </form>
            <form method="POST" action="{{ route('language.update', 'km') }}">
                @csrf
                <button @class(['active' => app()->getLocale() === 'km']) type="submit">{{ __('app.khmer') }}</button>
            </form>
        </div>
    </nav>
</header>
@if(session('status'))
    <div class="flash-message">{{ session('status') }}</div>
@endif
<main>@yield('content')</main>
<footer class="footer">
    <div>
        <h3>LK SOFA</h3>
        <p>{{ __('app.hero_copy') }}</p>
    </div>
    <div class="footer-links">
        <a href="{{ route('sofas.index', ['category' => 'Indoor']) }}">{{ __('app.indoor') }}</a>
        <a href="{{ route('sofas.index', ['category' => 'Outdoor']) }}">{{ __('app.outdoor') }}</a>
        <a href="{{ route('contact') }}">{{ __('app.contact') }}</a>
    </div>
</footer>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
