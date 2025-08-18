<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">

        {{-- Sidebar Toggle Button --}}
        <button type="button" id="sidebarCollapse" class="btn btn-primary">
            <i class="fa fa-bars"></i>
            <span class="visually-hidden">Toggle Menu</span>
        </button>

        {{-- Mobile Toggle Button --}}
        <button class="navbar-toggler ms-auto" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            {{-- Left Side --}}
            @auth
                @php
                    $latest_school_session = \App\Models\SchoolSession::latest()->first();
                    $current_school_session_name = $latest_school_session ? $latest_school_session->session_name : null;
                @endphp
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        @if (session()->has('browse_session_name') &&
                            session('browse_session_name') !== $current_school_session_name)
                            <a class="nav-link text-danger disabled">
                                <i class="bi bi-exclamation-diamond-fill me-2"></i>
                                Browsing as Academic Session {{ session('browse_session_name') }}
                            </a>
                        @elseif (\App\Models\SchoolSession::latest()->count() > 0)
                            <a class="nav-link disabled">
                                Current Academic Session {{ $current_school_session_name }}
                            </a>
                        @else
                            <a class="nav-link text-danger disabled">
                                <i class="bi bi-exclamation-diamond-fill me-2"></i>
                                Create an Academic Session.
                            </a>
                        @endif
                    </li>
                </ul>
            @endauth

            {{-- Right Side --}}
            <ul class="navbar-nav ms-auto">
                @guest
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                        </li>
                    @endif
                @else
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="badge bg-light text-dark">{{ ucfirst(Auth::user()->role) }}</span>
                            {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('password.edit') }}">
                                    <i class="bi bi-key me-2"></i> Change Password
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-door-open me-2"></i> {{ __('Logout') }}
                                </a>
                            </li>
                        </ul>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<script src="{{ asset('nav/js/jquery.min.js') }}"></script>
    <script src="{{ asset('nav/js/popper.js') }}"></script>
    <script src="{{ asset('nav/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('nav/js/main.js') }}"></script>
