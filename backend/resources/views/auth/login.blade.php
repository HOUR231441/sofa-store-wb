@extends('layouts.app')
@section('title', 'Login | LK Sofa')
@section('content')
<section class="auth-box">
    <p class="eyebrow">Account</p>
    <h1>Welcome back</h1>
    <p>Log in to continue to checkout and place your order.</p>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" required>
        @error('email')<p class="field-error">{{ $message }}</p>@enderror

        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="Password" required>
        @error('password')<p class="field-error">{{ $message }}</p>@enderror

        <label class="check-row">
            <input name="remember" type="checkbox" value="1">
            <span>Remember me</span>
        </label>

        <button class="btn" type="submit">Login</button>
    </form>
    <a href="{{ route('register') }}">New customer? Register to order</a>
</section>
@endsection
