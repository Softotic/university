
@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endpush
<nav class="navbar navbar-expand-lg navbar-light ">
    <div class="container-fluid">

        {{-- Sidebar Toggle --}}
        <div class="logo_item d-flex align-items-center">
            <i class="bx bx-menu" id="sidebarOpen"></i>
            <img src="{{ asset('favicon_io/android-chrome-192x192.png') }}" alt="Logo" class="ms-2" style="height:30px;">
            <span class="fw-bold ms-2">University</span>
        </div>

        {{-- Mobile Toggle --}}
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <i class="bx bx-menu fs-1"></i>
        </button>

        {{-- Navbar Content --}}
        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            {{-- Left Side --}}
            @auth
                @php
                    $latest_school_session = \App\Models\SchoolSession::latest()->first();
                    $current_school_session_name = $latest_school_session ? $latest_school_session->session_name : null;
                @endphp
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        @if (session()->has('browse_session_name') && session('browse_session_name') !== $current_school_session_name)
                            <a class="nav-link text-danger disabled">
                                <i class="bi bi-exclamation-diamond-fill me-2"></i>
                                Browsing as Academic Session {{ session('browse_session_name') }}
                            </a>
                        @elseif (\App\Models\SchoolSession::latest()->count() > 0)
                            <a class="nav-link disabled text-success">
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

            {{-- Search Bar --}}
            <div class="search_bar d-none d-lg-block me-auto">
                <input type="text" placeholder="Search" class="form-control" />
            </div>

            {{-- Right Side --}}
            <ul class="navbar-nav ms-auto align-items-center">
                {{-- Dark Mode + Notifications --}}
                <li class="nav-item me-3">
                    <i class="bx bx-sun fs-4 cursor-pointer text-white" id="darkLight"></i>
                </li>
                <li class="nav-item me-3 text-white">
                    <i class="bx bx-bell fs-4 cursor-pointer"></i>
                </li>

                {{-- Guest --}}
                @guest
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                        </li>
                    @endif
                @else
                    {{-- User Dropdown --}}
                    <li class="nav-item dropdown" id="userDropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center"
                        href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #fff !important;">
                            <span class="badge bg-light text-dark me-2">{{ ucfirst(Auth::user()->role) }}</span>
                            <span class="me-2 text-light">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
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
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const dropdownLi = document.getElementById("userDropdown");
        const dropdownToggle = dropdownLi.querySelector('[data-bs-toggle="dropdown"]');

        dropdownLi.addEventListener("click", function (e) {
            // Prevent default link behavior
            e.preventDefault();

            // Bootstrap Dropdown instance
            const dropdown = bootstrap.Dropdown.getOrCreateInstance(dropdownToggle);

            // Toggle it
            dropdown.toggle();
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
