@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-12">
            {{-- Page Header --}}
            <h1 class="fw-bold display-6 text-primary mb-0 text-center">
                    <i class="bi bi-person-lines-fill me-2"></i> Teacher Profile
                </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('teacher.list.show') }}">Teacher List</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>
            </nav>

            <div class="row g-4">
                {{-- Photo Column --}}
                <div class="col-md-3 text-center">
                    <div class="card shadow-sm border-0 rounded-3 mb-4">
                        <div class="p-3">
                            <img src="{{ isset($teacher->photo) ? asset('/storage'.$teacher->photo) : asset('imgs/profile.png') }}"
                                 class="rounded-3 img-fluid mb-3"
                                 style="max-height: 180px;"
                                 alt="Profile photo">
                        </div>
                        <div class="card-body">
                            <h4 class="fw-bold mb-1">{{ $teacher->first_name }} {{ $teacher->last_name }}</h4>
                            <div class="d-flex flex-column align-items-center text-center gap-3 mt-3">
                                {{-- Gender --}}
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="bi bi-gender-ambiguous me-2"></i>
                                    <span>{{ $teacher->gender }}</span>
                                </div>

                                {{-- Phone --}}
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="bi bi-telephone me-2"></i>
                                    <span>{{ $teacher->phone }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Data Column --}}
                <div class="col-md-9">
                    {{-- Teacher Information --}}
                    <div class="card shadow-sm border-0 rounded-3 mb-4">
                        <div class="card-header bg-light fw-bold">
                            <i class="bi bi-person-fill me-2"></i> Teacher Information
                        </div>
                        <div class="card-body row g-3">
                            <div class="col-md-6"><strong>First Name:</strong> {{ $teacher->first_name }}</div>
                            <div class="col-md-6"><strong>Last Name:</strong> {{ $teacher->last_name }}</div>
                            <div class="col-md-6"><strong>Email:</strong> {{ $teacher->email }}</div>
                            <div class="col-md-6"><strong>Nationality:</strong> {{ $teacher->nationality }}</div>
                            <div class="col-md-6"><strong>Address:</strong> {{ $teacher->address }}</div>
                            <div class="col-md-6"><strong>Address 2:</strong> {{ $teacher->address2 }}</div>
                            <div class="col-md-6"><strong>City:</strong> {{ $teacher->city }}</div>
                            <div class="col-md-6"><strong>Zip:</strong> {{ $teacher->zip }}</div>
                            <div class="col-md-6"><strong>Phone:</strong> {{ $teacher->phone }}</div>
                            <div class="col-md-6"><strong>Gender:</strong> {{ $teacher->gender }}</div>
                        </div>
                    </div>

                    {{-- Professional Information --}}
                    @if(isset($teacher->designation) || isset($teacher->joining_date))
                    <div class="card shadow-sm border-0 rounded-3 mb-4">
                        <div class="card-header bg-light fw-bold">
                            <i class="bi bi-mortarboard-fill me-2"></i> Professional Information
                        </div>
                        <div class="card-body row g-3">
                            <div class="col-md-6"><strong>Designation:</strong> {{ $teacher->designation ?? 'N/A' }}</div>
                            <div class="col-md-6"><strong>Joining Date:</strong> {{ $teacher->joining_date ?? 'N/A' }}</div>
                        </div>
                    </div>
                    @endif

                </div> {{-- End Data Column --}}
            </div> {{-- End Row --}}
        </div>
    </div>

@endsection
