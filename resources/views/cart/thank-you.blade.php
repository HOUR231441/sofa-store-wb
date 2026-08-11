@extends('layouts.app')

@section('title', 'Order Placed | LK Sofa')

@section('content')
<section class="auth-box order-success">
    <p class="eyebrow">{{ __('app.order_placed') }}</p>
    <h1>Thank you, {{ $order->customer_name }}.</h1>
    <p>Your order #{{ $order->id }} has been received. We will contact you at {{ $order->customer_email }} to confirm availability and delivery details.</p>
    <div class="cart-summary">
        <h2>{{ __('app.order_summary') }}</h2>
        <div><span>{{ __('app.items') }}</span><strong>{{ $order->items->sum('quantity') }}</strong></div>
        <div><span>{{ __('app.subtotal') }}</span><strong>${{ number_format($order->subtotal, 0) }}</strong></div>
    </div>
    <a class="btn" href="{{ route('sofas.index') }}">{{ __('app.continue_shopping') }}</a>
</section>
@endsection
