@extends('layouts.app')

@section('title', 'Checkout | LK Sofa')

@section('content')
<section class="page-head">
    <p class="eyebrow">{{ __('app.checkout') }}</p>
    <h1>{{ __('app.place_order') }}</h1>
    <p>{{ __('app.checkout_intro') }}</p>
</section>

<section class="checkout-page">
    <form class="panel-form" method="POST" action="{{ route('checkout.store') }}">
        @csrf
        <label for="customer_name">{{ __('app.name') }}</label>
        <input id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" required>
        @error('customer_name')<p class="field-error">{{ $message }}</p>@enderror

        <label for="customer_email">{{ __('app.email') }}</label>
        <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email', auth()->user()?->email) }}" required>
        @error('customer_email')<p class="field-error">{{ $message }}</p>@enderror

        <label for="customer_phone">{{ __('app.phone') }}</label>
        <input id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="+855 12 345 678">
        @error('customer_phone')<p class="field-error">{{ $message }}</p>@enderror

        <label for="shipping_address">{{ __('app.delivery_address') }}</label>
        <textarea id="shipping_address" name="shipping_address" required>{{ old('shipping_address') }}</textarea>
        @error('shipping_address')<p class="field-error">{{ $message }}</p>@enderror

        <label for="notes">{{ __('app.order_notes') }}</label>
        <textarea id="notes" name="notes" placeholder="Preferred delivery date, fabric notes, or room details">{{ old('notes') }}</textarea>
        @error('notes')<p class="field-error">{{ $message }}</p>@enderror

        <button class="btn" type="submit">{{ __('app.place_order') }}</button>
    </form>

    <aside class="cart-summary">
        <h2>{{ __('app.order_summary') }}</h2>
        @foreach($items as $item)
            <div>
                <span>{{ $item['product']->name }} x {{ $item['quantity'] }} ({{ __('app.left', ['count' => $item['product']->stock]) }})</span>
                <strong>${{ number_format($item['line_total'], 0) }}</strong>
            </div>
        @endforeach
        <div class="summary-total"><span>{{ __('app.subtotal') }}</span><strong>${{ number_format($subtotal, 0) }}</strong></div>
    </aside>
</section>
@endsection
