@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="row pt-2">
                <div class="col">
                    {{-- Page Header --}}
                    <h1 class="fw-bold display-6 text-primary mb-0 text-center">
                            <i class="bx bx-user-voice"></i> Add Teacher
                        </h1>

                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb ">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add Teacher</li>
                        </ol>
                    </nav>

                    {{-- Session Messages --}}
                    @include('session-messages')

                    {{-- Info Alert --}}
                    <div class="alert alert-primary small d-flex align-items-center">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Please ensure the teacher’s details are correct before submission.
                    </div>

                    <form action="{{route('school.teacher.create')}}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        @csrf

                        {{-- Teacher Information --}}
                        <div class="card shadow-sm border-0 rounded-3 mb-4">
                            <div class="card-header bg-light fw-bold">
                                <i class="bi bi-person-fill me-2"></i> Teacher Information
                            </div>
                            <div class="card-body row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">First Name <sup class="text-danger">*</sup></label>
                                    <input type="text" class="form-control" name="first_name" value="{{old('first_name')}}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Last Name <sup class="text-danger">*</sup></label>
                                    <input type="text" class="form-control" name="last_name" value="{{old('last_name')}}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Email <sup class="text-danger">*</sup></label>
                                    <input type="email" class="form-control" name="email" value="{{old('email')}}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Password <sup class="text-danger">*</sup></label>
                                    <input type="password" class="form-control" name="password" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Photo</label>
                                    <input class="form-control" type="file" id="formFile" onchange="previewFile()">
                                    <div id="previewPhoto" class="mt-2"></div>
                                    <input type="hidden" id="photoHiddenInput" name="photo">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Phone <sup class="text-danger">*</sup></label>
                                    <input type="text" class="form-control" name="phone" placeholder="+880 01..." value="{{old('phone')}}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Gender <sup class="text-danger">*</sup></label>
                                    <select class="form-select" name="gender" required>
                                        <option value="Male" {{old('gender') == 'Male' ? 'selected' : ''}}>Male</option>
                                        <option value="Female" {{old('gender') == 'Female' ? 'selected' : ''}}>Female</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Nationality <sup class="text-danger">*</sup></label>
                                    <input type="text" class="form-control" name="nationality" placeholder="e.g. Bangladeshi" value="{{old('nationality')}}" required>
                                </div>
                            </div>
                        </div>

                        {{-- Address --}}
                        <div class="card shadow-sm border-0 rounded-3 mb-4">
                            <div class="card-header bg-light fw-bold">
                                <i class="bi bi-geo-alt-fill me-2"></i> Address
                            </div>
                            <div class="card-body row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Address <sup class="text-danger">*</sup></label>
                                    <input type="text" class="form-control" name="address" value="{{old('address')}}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Address 2</label>
                                    <input type="text" class="form-control" name="address2" value="{{old('address2')}}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">City <sup class="text-danger">*</sup></label>
                                    <input type="text" class="form-control" name="city" value="{{old('city')}}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Zip <sup class="text-danger">*</sup></label>
                                    <input type="text" class="form-control" name="zip" value="{{old('zip')}}" required>
                                </div>
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                <i class="bi bi-person-plus me-2"></i> Add Teacher
                            </button>
                        </div>
                    </form>
                </div>
            </div>

    </div>


@include('components.photos.photo-input')
@endsection
