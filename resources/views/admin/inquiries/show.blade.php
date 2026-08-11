@extends('layouts.admin')

@section('title', 'Inquiry | LK Sofa Admin')

@section('content')
<section class="admin-head">
    <div>
        <p class="eyebrow">Inquiry</p>
        <h1>{{ $inquiry->name }}</h1>
    </div>
    <a class="btn btn-ghost" href="{{ route('admin.inquiries.index') }}">Back</a>
</section>

<section class="admin-grid-two">
    <div class="admin-panel inquiry-detail">
        <dl>
            <dt>Email</dt><dd>{{ $inquiry->email }}</dd>
            <dt>Phone</dt><dd>{{ $inquiry->phone ?: 'Not provided' }}</dd>
            <dt>Interested sofa</dt><dd>{{ $inquiry->interested_sofa ?: 'General enquiry' }}</dd>
            <dt>Status</dt><dd>{{ ucfirst($inquiry->status) }}</dd>
            <dt>Received</dt><dd>{{ $inquiry->created_at->format('M j, Y g:i A') }}</dd>
        </dl>
        <h2>Message</h2>
        <p>{{ $inquiry->message }}</p>
    </div>

    <div class="admin-panel">
        <form class="admin-form" method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}">
            @csrf
            @method('PATCH')
            <label for="status">Status</label>
            <select id="status" name="status">
                @foreach(['new', 'contacted', 'closed'] as $status)
                    <option value="{{ $status }}" @selected($inquiry->status === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">Update Status</button>
        </form>

        <form class="danger-form" method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Delete Inquiry</button>
        </form>
    </div>
</section>
@endsection
