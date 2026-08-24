@extends('layouts.admin')

@section('title', 'Orders | LK Sofa Admin')

@section('content')
<section class="admin-head">
    <div>
        <p class="eyebrow">{{ __('app.sales_label') }}</p>
        <h1>{{ __('app.orders') }}</h1>
    </div>
</section>

<div class="admin-panel">
    <table class="admin-table">
        <thead>
            <tr>
                <th>{{ __('app.orders') }}</th>
                <th>{{ __('app.customer') }}</th>
                <th>{{ __('app.items') }}</th>
                <th>Total</th>
                <th>{{ __('app.status') }}</th>
                <th>{{ __('app.date') }}</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td><strong>#{{ $order->id }}</strong><span>{{ $order->customer_email }}</span></td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->items_count }}</td>
                    <td>${{ number_format($order->subtotal, 0) }}</td>
                    <td><span @class(['status-pill', 'status-danger' => $order->status === 'cancelled'])>{{ ucfirst($order->status) }}</span></td>
                    <td>{{ $order->created_at->format('M j, Y') }}</td>
                    <td class="table-actions"><a href="{{ route('admin.orders.show', $order) }}">{{ __('app.open') }}</a></td>
                </tr>
            @empty
                <tr><td colspan="7">No orders yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $orders->links() }}
</div>
@endsection
