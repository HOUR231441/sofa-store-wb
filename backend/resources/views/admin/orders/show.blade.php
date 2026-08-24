@extends('layouts.admin')

@section('title', 'Order #' . $order->id . ' | LK Sofa Admin')

@section('content')
<section class="admin-head">
    <div>
        <p class="eyebrow">{{ __('app.orders') }}</p>
        <h1>#{{ $order->id }}</h1>
    </div>
    <a class="btn btn-ghost" href="{{ route('admin.orders.index') }}">Back</a>
</section>

<section class="admin-grid-two">
    <div class="admin-panel inquiry-detail">
        <h2>{{ __('app.customer') }}</h2>
        <dl>
            <dt>{{ __('app.name') }}</dt><dd>{{ $order->customer_name }}</dd>
            <dt>{{ __('app.email') }}</dt><dd>{{ $order->customer_email }}</dd>
            <dt>{{ __('app.phone') }}</dt><dd>{{ $order->customer_phone ?: 'Not provided' }}</dd>
            <dt>{{ __('app.status') }}</dt><dd>{{ ucfirst($order->status) }}</dd>
            <dt>Received</dt><dd>{{ $order->created_at->format('M j, Y g:i A') }}</dd>
            <dt>Address</dt><dd>{{ $order->shipping_address }}</dd>
            <dt>Notes</dt><dd>{{ $order->notes ?: 'No notes' }}</dd>
        </dl>
    </div>

    <div class="admin-panel">
        <form class="admin-form" method="POST" action="{{ route('admin.orders.update', $order) }}">
            @csrf
            @method('PATCH')
            <label for="status">{{ __('app.order_status') }}</label>
            <select id="status" name="status">
                @foreach(['pending', 'confirmed', 'delivered', 'cancelled'] as $status)
                    <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">{{ __('app.update_status') }}</button>
        </form>
    </div>
</section>

<div class="admin-panel order-items-panel">
    <h2>{{ __('app.items') }}</h2>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Unit price</th>
                <th>Qty</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td><strong>{{ $item->product_name }}</strong><span>{{ $item->product_slug }}</span></td>
                    <td>${{ number_format($item->unit_price, 0) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->line_total, 0) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="admin-total-line">
        <span>{{ __('app.subtotal') }}</span>
        <strong>${{ number_format($order->subtotal, 0) }}</strong>
    </div>
</div>
@endsection
