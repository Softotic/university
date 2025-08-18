<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

 <title>{{ config('app.name', 'University Portal') }}</title>
 <!-- Favicons -->
<link rel="icon" type="image/x-icon" href="{{ asset('favicon_io/favicon.ico') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon_io/favicon-16x16.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon_io/favicon-32x32.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon_io/apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon_io/android-chrome-192x192.png') }}">
<link rel="icon" type="image/png" sizes="512x512" href="{{ asset('favicon_io/android-chrome-512x512.png') }}">

<!-- Bootstrap JS -->
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
{{-- <script src="{{ asset('js/app.js') }}" defer></script> --}}

<!-- Fonts -->
<link rel="dns-prefetch" href="//fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css?family=Nunito&display=swap" rel="stylesheet">

<!-- Google Fonts (Poppins) -->
<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900&display=swap" rel="stylesheet">

<!-- Font Awesome (Latest v6) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
      integrity="sha512-papfnGiwjVn4tRhe/UqP4rjRL7hK6H5pG1mRZnCg7pGr70R0xNccq+G7KwJ0TPHXI3HkAynOxj5UGkFheO6X1w=="
      crossorigin="anonymous" referrerpolicy="no-referrer" />

<!-- (Optional) Older Font Awesome v4 for legacy icons -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

<!-- Custom CSS -->
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">

</head>
<body>
    <div id="app">
        @auth
        <div class="wrapper d-flex align-items-stretch">
            {{-- Sidebar --}}
            @include('partials.left-menu')

            <!-- Page Content -->
            <div id="content" class="flex-grow-1 d-flex flex-column">
                {{-- Top Navbar --}}
                @include('partials.nav')

                {{-- Main Content --}}
                <main class="flex-grow-1 p-4" style="margin-left: 100px;">
                    @yield('content')
                </main>

                {{-- Footer --}}
                @include('layouts.footer')
            </div>
        </div>
    @else
        <main>
            @yield('content')
        </main>
    @endauth
</div>
<script>
    $(document).ready(function () {
        // Sidebar toggle
        $('#sidebarCollapse').on('click', function () {
            $('#sidebar').toggleClass('active');
        });
    });
</script>



</body>
</html>
