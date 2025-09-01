<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'University Portal') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon_io/favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon_io/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon_io/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon_io/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon_io/android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('favicon_io/android-chrome-512x512.png') }}">
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        integrity="sha512-papfnGiwjVn4tRhe/UqP4rjRL7hK6H5pG1mRZnCg7pGr70R0xNccq+G7KwJ0TPHXI3HkAynOxj5UGkFheO6X1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    @stack('styles')
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />


</head>
<body>
    <div>
        @auth
            @include('partials.nav')
            {{-- Sidebar --}}
            @include('partials.left-menu')
            {{-- Top Navbar --}}


            {{-- Main Content --}}

                <div class="main_content">
                    @yield('content')
                    {{-- @include('layouts.footer') --}}
                </div>



                {{-- @include('layouts.footer') --}}
    @else
        <main>
            @yield('content')
        </main>
    @endauth
</div>
<script src="{{ asset('js/sidebar.js') }}"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const sidebar = document.querySelector(".sidebar");
  const sidebarOpen = document.querySelector("#sidebarOpen");
  const overlay = document.createElement("div");

  // Create overlay
  overlay.classList.add("overlay");
  document.body.appendChild(overlay);

  sidebarOpen.addEventListener("click", () => {
    if (window.innerWidth < 768) {
      // Mobile: open drawer
      sidebar.classList.toggle("show");
      overlay.classList.toggle("active");
    } else {
      // Desktop: collapse sidebar
      sidebar.classList.toggle("close");
    }
  });

  // Close sidebar when clicking overlay (mobile only)
  overlay.addEventListener("click", () => {
    sidebar.classList.remove("show");
    overlay.classList.remove("active");
  });

  // Reset when resizing
  window.addEventListener("resize", () => {
    if (window.innerWidth >= 768) {
      sidebar.classList.remove("show");
      overlay.classList.remove("active");
    }
  });
});
</script>
 @stack('scripts')
</body>
</html>
