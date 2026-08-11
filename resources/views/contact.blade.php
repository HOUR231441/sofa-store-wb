@extends('layouts.app')
@section('title', 'Contact | LK Sofa')
@section('content')
<section class="form-page">
    <div>
        <p class="eyebrow">Contact</p>
        <h1>Plan a sofa for your room.</h1>
        <p>Send a product enquiry, request a quotation, or ask for help choosing the right size and material.</p>
        <div class="contact-list">
            <span>Mon-Fri / 9:00-18:00</span>
            <span>hello@lksofa.test</span>
            <span>Phnom Penh showroom consultations</span>
        </div>
    </div>
    <form class="panel-form" method="POST" action="{{ route('contact.store') }}">
        @csrf
        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name', auth()->user()?->name) }}" placeholder="Your name" required>
        @error('name')<p class="field-error">{{ $message }}</p>@enderror

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" placeholder="you@example.com" required>
        @error('email')<p class="field-error">{{ $message }}</p>@enderror

        <label for="phone">Phone</label>
        <input id="phone" name="phone" type="text" value="{{ old('phone') }}" placeholder="+855 12 345 678">
        @error('phone')<p class="field-error">{{ $message }}</p>@enderror

        <label for="interested_sofa">Interested sofa</label>
        <input id="interested_sofa" name="interested_sofa" type="text" value="{{ old('interested_sofa', request('product')) }}" placeholder="Product name or room type">
        @error('interested_sofa')<p class="field-error">{{ $message }}</p>@enderror

        <label for="message">Message</label>
        <textarea id="message" name="message" placeholder="Tell us what sofa you like" required>{{ old('message') }}</textarea>
        @error('message')<p class="field-error">{{ $message }}</p>@enderror

        <button class="btn" type="submit">Send Enquiry</button>
    </form>
</section>
@endsection
