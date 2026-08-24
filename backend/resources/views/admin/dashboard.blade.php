@extends('layouts.admin')

@section('title', 'Dashboard | LK Sofa Admin')

@section('content')
<section class="admin-head">
    <div>
        <p class="eyebrow">{{ __('app.admin') }}</p>
        <h1>{{ __('app.dashboard') }}</h1>
    </div>
    <a class="btn" href="{{ route('admin.products.create') }}">{{ __('app.add_product') }}</a>
</section>

<section class="metric-grid">
    <article><span>{{ __('app.products') }}</span><strong>{{ $productCount }}</strong></article>
    <article><span>{{ __('app.orders') }}</span><strong>{{ $orderCount }}</strong></article>
    <article><span>{{ __('app.pending_orders') }}</span><strong>{{ $pendingOrderCount }}</strong></article>
    <article><span>{{ __('app.sales') }}</span><strong>${{ number_format($salesTotal, 0) }}</strong></article>
    <article><span>{{ __('app.customers') }}</span><strong>{{ $customerCount }}</strong></article>
</section>

<section class="admin-grid-two">
    <div class="admin-panel">
        <div class="admin-panel-head">
            <h2>{{ __('app.recent_orders') }}</h2>
            <a href="{{ route('admin.orders.index') }}">{{ __('app.view_all_link') }}</a>
        </div>
        <div class="admin-list">
            @forelse($recentOrders as $order)
                <a href="{{ route('admin.orders.show', $order) }}">
                    <strong>Order #{{ $order->id }} / {{ $order->customer_name }}</strong>
                    <span>${{ number_format($order->subtotal, 0) }} / {{ ucfirst($order->status) }}</span>
                </a>
            @empty
                <p>{{ __('app.empty_cart') }}</p>
            @endforelse
        </div>
    </div>

    <div class="admin-panel">
        <div class="admin-panel-head">
            <h2>{{ __('app.recent_inquiries') }}</h2>
            <a href="{{ route('admin.inquiries.index') }}">{{ __('app.view_all_link') }}</a>
        </div>
        <div class="admin-list">
            @forelse($recentInquiries as $inquiry)
                <a href="{{ route('admin.inquiries.show', $inquiry) }}">
                    <strong>{{ $inquiry->name }}</strong>
                    <span>{{ $inquiry->interested_sofa ?: 'General enquiry' }} / {{ ucfirst($inquiry->status) }}</span>
                </a>
            @empty
                <p>No inquiries yet.</p>
            @endforelse
        </div>
    </div>

    <div class="admin-panel">
        <div class="admin-panel-head">
            <h2>{{ __('app.recent_products') }}</h2>
            <a href="{{ route('admin.products.index') }}">{{ __('app.manage') }}</a>
        </div>
        <div class="admin-list">
            @foreach($recentProducts as $product)
                <a href="{{ route('admin.products.edit', $product) }}">
                    <strong>{{ $product->name }}</strong>
                    <span>{{ $product->category }} / ${{ number_format($product->price, 0) }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
