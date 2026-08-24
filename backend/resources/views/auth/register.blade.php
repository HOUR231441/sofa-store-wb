@extends('layouts.app')
@section('title', 'Register | LK Sofa')
@section('content')
<section class="auth-box">
    <p class="eyebrow">Account</p>
    <h1>Register</h1>
    <p>Create an account to continue to checkout and place your order.</p>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Your name" required>
        @error('name')<p class="field-error">{{ $message }}</p>@enderror

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" required>
        @error('email')<p class="field-error">{{ $message }}</p>@enderror

        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="Password" required>
        @error('password')<p class="field-error">{{ $message }}</p>@enderror

        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Repeat password" required>

        <button class="btn" type="submit">Register</button>
    </form>
    <a href="{{ route('login') }}">Already registered? Log in</a>
</section>
@endsection
