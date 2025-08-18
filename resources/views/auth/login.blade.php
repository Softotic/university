@extends('layouts.app')

@section('content')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endpush
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>

<div class="wrapper">
    <div class="title"><span>{{ __('Login') }}</span></div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Field -->
        <div class="row">
            <i class="fas fa-envelope"></i>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}" required autofocus
                   placeholder="Email Address"
                   class="@error('email') is-invalid @enderror">
        </div>

        <!-- Password Field -->
        <div class="row" style="position: relative;">
            <i class="fas fa-lock"></i>
            <input id="password" type="password" name="password"
                   required placeholder="Password"
                   class="@error('password') is-invalid @enderror">
            <i class="fas fa-eye eye-icon" id="togglePassword"></i>
        </div>

        <div class="mb-3 form-check">
            <input
                class="form-check-input"
                type="checkbox"
                name="remember"
                id="remember"
                {{ old('remember') ? 'checked' : '' }}
            >
            <label class="form-check-label " for="remember">
                {{ __('Remember Me') }}
            </label>
        </div>
        <!-- Forgot Password -->
        <div class="pass">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
            @endif
        </div>



        <!-- Submit Button -->
        <div class="row button">
            <input type="submit" value="{{ __('Login') }}">
        </div>

        <!-- Register Link -->
        <div class="signup-link">
            {{ __('Not a member?') }} <a href="{{ route('register') }}">{{ __('Register Now') }}</a>
        </div>
    </form>
</div>

<script src="{{ asset('js/eye.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            html: `{!! implode('<br>', $errors->all()) !!}`,
            confirmButtonColor: '#16a085'
        });
    </script>
@endif
@endsection
