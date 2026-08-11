<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin | LK Sofa')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="admin-body">
<aside class="admin-sidebar">
    <a class="admin-brand" href="{{ route('admin.dashboard') }}">LK Admin</a>
    <nav>
        <a href="{{ route('admin.dashboard') }}">{{ __('app.dashboard') }}</a>
        <a href="{{ route('admin.products.index') }}">{{ __('app.products') }}</a>
        <a href="{{ route('admin.orders.index') }}">{{ __('app.orders') }}</a>
        <a href="{{ route('admin.inquiries.index') }}">{{ __('app.inquiries') }}</a>
        <a href="{{ route('home') }}">{{ __('app.storefront') }}</a>
    </nav>
    <div class="language-switcher admin-language" aria-label="{{ __('app.language') }}">
        <form method="POST" action="{{ route('language.update', 'en') }}">
            @csrf
            <button @class(['active' => app()->getLocale() === 'en']) type="submit">{{ __('app.english') }}</button>
        </form>
        <form method="POST" action="{{ route('language.update', 'km') }}">
            @csrf
            <button @class(['active' => app()->getLocale() === 'km']) type="submit">{{ __('app.khmer') }}</button>
        </form>
    </div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">{{ __('app.logout') }}</button>
    </form>
</aside>

<main class="admin-main">
    @if(session('status'))
        <div class="flash-message admin-flash">{{ session('status') }}</div>
    @endif

    @yield('content')
</main>
</body>
</html>
