@extends('layouts.app')
@section('title', $product->name . ' | LK Sofa')
@section('content')
@php
    $imagePath = 'images/' . $product->image;
    $fallbackImage = preg_replace('/sofa(\d+)\.png$/', 'sofa-$1.svg', $imagePath);
    $resolvedImage = file_exists(public_path($imagePath)) ? $imagePath : $fallbackImage;
@endphp
<section class="detail">
    <div class="detail-image"><img src="{{ asset($resolvedImage) }}" alt="{{ $product->name }}"></div>
    <div class="detail-copy">
        <p class="eyebrow">{{ $product->category }} Sofa</p>
        <h1>{{ $product->name }}</h1>
        <p>{{ $product->description }}</p>
        <div class="price-line">${{ number_format($product->price, 0) }}</div>
        <div class="stock-line @if($product->stock === 0) is-sold-out @endif">
            @if($product->stock > 0)
                {{ __('app.in_stock', ['count' => $product->stock]) }}
            @else
                {{ __('app.sold_out') }}
            @endif
        </div>
        <dl>
            <dt>{{ __('app.designer') }}</dt><dd>{{ $product->designer }}</dd>
            <dt>Material</dt><dd>{{ $product->material }}</dd>
            <dt>Dimensions</dt><dd>{{ $product->dimensions }}</dd>
            <dt>Certification</dt><dd>{{ $product->certification }}</dd>
        </dl>
        <form class="cart-add-form" method="POST" action="{{ route('cart.add', $product) }}">
            @csrf
            <label for="quantity">{{ __('app.quantity') }}</label>
            <div>
                <input id="quantity" name="quantity" type="number" min="1" max="{{ min(20, max($product->stock, 1)) }}" value="1" @disabled($product->stock === 0)>
                <button class="btn" type="submit" @disabled($product->stock === 0)>
                    {{ $product->stock > 0 ? __('app.add_to_cart') : __('app.sold_out') }}
                </button>
            </div>
            @error('quantity')<p class="field-error">{{ $message }}</p>@enderror
        </form>
        <div class="detail-actions">
            <a class="btn" href="{{ route('contact', ['product' => $product->name]) }}">{{ __('app.request_information') }}</a>
            <a class="btn btn-ghost" href="{{ route('sofas.index') }}">{{ __('app.back_to_sofas') }}</a>
        </div>
    </div>
</section>
<section class="section">
    <div class="section-title">
        <div>
            <p class="eyebrow">Similar style</p>
            <h2>Related products</h2>
        </div>
    </div>
    <div class="grid">
        @foreach($related as $item)
            @include('products.card', ['product' => $item])
        @endforeach
    </div>
</section>
@endsection
