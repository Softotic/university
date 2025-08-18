<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>University</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
</head>
<body>

<div class="buttons">
    @if (Route::has('login'))
            @auth
                <a class="button" href="{{ url('/home') }}">Go to Dashboard</a>
            @else
                <a class="button" href="{{ route('login') }}">Login</a>
            @endauth
        @endif
</div>
<script src="{{ asset('js/eye.js') }}"></script>
</body>
</html>
