@extends('layouts.app')

@section('title', 'Cart | LK Sofa')

@section('content')
<section class="page-head">
    <p class="eyebrow">{{ __('app.shopping_cart') }}</p>
    <h1>{{ __('app.your_cart') }}</h1>
    <p>{{ __('app.cart_intro') }}</p>
</section>

<section class="cart-page">
    @if($items->isEmpty())
        <div class="empty-state">
            <h2>{{ __('app.empty_cart') }}</h2>
            <p>Explore the collection and add a sofa when one feels right.</p>
            <a class="btn" href="{{ route('sofas.index') }}">{{ __('app.browse_sofas') }}</a>
        </div>
    @else
        <div class="cart-list">
            @foreach($items as $item)
                @php
                    $product = $item['product'];
                    $imagePath = 'images/' . $product->image;
                    $fallbackImage = preg_replace('/sofa(\d+)\.png$/', 'sofa-$1.svg', $imagePath);
                    $resolvedImage = file_exists(public_path($imagePath)) ? $imagePath : $fallbackImage;
                @endphp
                <article class="cart-item">
                    <img src="{{ asset($resolvedImage) }}" alt="{{ $product->name }}">
                    <div>
                        <p class="eyebrow">{{ $product->category }} Sofa</p>
                        <h2>{{ $product->name }}</h2>
                        <span>${{ number_format($product->price, 0) }}</span>
                        <small>{{ __('app.left', ['count' => $product->stock]) }}</small>
                    </div>
                    <form method="POST" action="{{ route('cart.update', $product) }}">
                        @csrf
                        @method('PATCH')
                        <label for="quantity-{{ $product->id }}">{{ __('app.quantity') }}</label>
                        <input id="quantity-{{ $product->id }}" name="quantity" type="number" min="0" max="{{ min(20, $product->stock) }}" value="{{ $item['quantity'] }}">
                        <button type="submit">{{ __('app.update') }}</button>
                    </form>
                    <strong>${{ number_format($item['line_total'], 0) }}</strong>
                    <form method="POST" action="{{ route('cart.remove', $product) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit">{{ __('app.remove') }}</button>
                    </form>
                </article>
            @endforeach
        </div>

        <aside class="cart-summary">
            <h2>{{ __('app.summary') }}</h2>
            <div><span>{{ __('app.items') }}</span><strong>{{ $cartCount }}</strong></div>
            <div><span>{{ __('app.subtotal') }}</span><strong>${{ number_format($subtotal, 0) }}</strong></div>
            <a class="btn" href="{{ route('checkout') }}">{{ __('app.checkout') }}</a>
            @guest
                <p class="checkout-account-note">{{ __('app.account_required_to_order') }}</p>
            @endguest
        </aside>
    @endif
</section>
@endsection
