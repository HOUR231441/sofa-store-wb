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
@if(session('cart_notification'))
    @php($cartNotification = session('cart_notification'))
    <aside class="order-notification" role="status" aria-live="polite" aria-label="{{ __('app.product_selected') }}">
        <div class="order-notification-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                <path d="M10 21h4"></path>
                <path d="m9 12 2 2 4-4"></path>
            </svg>
        </div>
        <div class="order-notification-copy">
            <span>{{ __('app.product_selected') }}</span>
            <strong>{{ __('app.you_chose_product', ['product' => $cartNotification['product_name']]) }}</strong>
            <small>{{ __('app.selected_quantity', ['quantity' => $cartNotification['quantity']]) }}</small>
        </div>
        <button class="order-notification-close" type="button" aria-label="{{ __('app.close_notification') }}">&times;</button>
    </aside>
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
