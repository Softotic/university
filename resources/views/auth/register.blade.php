@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>


<div class="wrapper">
    <div class="title"><span>{{ __('Register') }}</span></div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="row">
            <i class="fas fa-user"></i>
            <input id="name" type="text" name="name" placeholder="Full Name"
                   value="{{ old('name') }}" required autofocus
                   class="@error('name') is-invalid @enderror">
            @error('name')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="row">
            <i class="fas fa-envelope"></i>
            <input id="email" type="email" name="email" placeholder="Email Address"
                   value="{{ old('email') }}" required
                   class="@error('email') is-invalid @enderror">
            @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="row" style="position: relative;">
            <i class="fas fa-lock"></i>
            <input id="password" type="password" name="password" placeholder="Password"
                   required class="@error('password') is-invalid @enderror">
            <i class="fas fa-eye eye-icon" id="togglePassword"></i>
            @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="row" style="position: relative;">
            <i class="fas fa-lock"></i>
            <input id="password-confirm" type="password" name="password_confirmation"
                   placeholder="Confirm Password" required>
            <i class="fas fa-eye eye-icon" id="togglePasswordConfirm"></i>
        </div>

        <div class="row button">
            <input type="submit" value="{{ __('Register') }}">
        </div>

        <div class="signup-link">
            {{ __('Already have an account?') }} <a href="{{ route('login') }}">{{ __('Login') }}</a>
        </div>
    </form>
</div>

<script src="{{ asset('js/eye.js') }}"></script>
@endsection
