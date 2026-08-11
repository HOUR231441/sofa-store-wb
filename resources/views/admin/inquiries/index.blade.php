@extends('layouts.admin')

@section('title', 'Inquiries | LK Sofa Admin')

@section('content')
<section class="admin-head">
    <div>
        <p class="eyebrow">Customers</p>
        <h1>Inquiries</h1>
    </div>
</section>

<div class="admin-panel">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Customer</th>
                <th>Interested Sofa</th>
                <th>Status</th>
                <th>Date</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($inquiries as $inquiry)
                <tr>
                    <td><strong>{{ $inquiry->name }}</strong><span>{{ $inquiry->email }}</span></td>
                    <td>{{ $inquiry->interested_sofa ?: 'General enquiry' }}</td>
                    <td><span class="status-pill">{{ ucfirst($inquiry->status) }}</span></td>
                    <td>{{ $inquiry->created_at->format('M j, Y') }}</td>
                    <td class="table-actions"><a href="{{ route('admin.inquiries.show', $inquiry) }}">Open</a></td>
                </tr>
            @empty
                <tr><td colspan="5">No inquiries yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $inquiries->links() }}
</div>
@endsection
