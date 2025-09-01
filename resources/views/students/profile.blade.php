@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-12">
            {{-- Page Header --}}
           <h1 class="fw-bold display-6 text-primary text-center mb-0">
                    <i class="bi bi-person-lines-fill me-2"></i> Student Profile
                </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('student.list.show') }}">Student List</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>
            </nav>

            <div class="row g-4">
                {{-- Photo Column --}}
                <div class="col-md-3 text-center">
                    <div class="card shadow-sm border-0 rounded-3 mb-4">
                        <div class="p-3">
                            <img src="{{ isset($student->photo) ? asset('/storage'.$student->photo) : asset('imgs/profile.png') }}"
                                class="rounded-3 img-fluid mb-3"
                                style="max-height: 180px;"
                                alt="Profile photo">
                        </div>
                        <div class="card-body text-center">
                            <h4 class="fw-bold mb-1">{{ $student->first_name }} {{ $student->last_name }}</h4>
                            <p class="text-muted mb-2"><strong>ID:</strong> {{ $promotion_info->id_card_number }}</p>

                            <div class="d-flex flex-column align-items-center gap-2 mt-2">
                                <div>
                                    <span class="badge bg-success fs-6 px-3 py-2">{{ $promotion_info->section->schoolClass->class_name }}</span>
                                    <span class="badge bg-warning text-white fs-6 px-3 py-2">{{ $promotion_info->section->section_name }}</span>
                                </div>

                                {{-- Gender --}}
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="bi bi-gender-ambiguous me-2"></i>
                                    <span>{{ $student->gender }}</span>
                                </div>

                                {{-- Phone --}}
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="bi bi-telephone me-2"></i>
                                    <span>{{ $student->phone }}</span>
                                </div>

                                {{-- Enrolment Number --}}
                                <div>
                                    <strong>Enrolment No.:</strong> {{ $student->academic_info->board_reg_no }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- Data Column --}}
                <div class="col-md-9">
                    {{-- Student Information --}}
                    <div class="card shadow-sm border-0 rounded-3 mb-4">
                        <div class="card-header bg-light fw-bold">
                            <i class="bi bi-person-fill me-2"></i> Student Information
                        </div>
                        <div class="card-body row g-3">
                            <div class="col-md-6">
                                <strong>First Name:</strong> {{ $student->first_name }}
                            </div>
                            <div class="col-md-6">
                                <strong>Last Name:</strong> {{ $student->last_name }}
                            </div>
                            <div class="col-md-6">
                                <strong>Email:</strong> {{ $student->email }}
                            </div>
                            <div class="col-md-6">
                                <strong>Birthday:</strong> {{ $student->birthday }}
                            </div>
                            <div class="col-md-6">
                                <strong>Nationality:</strong> {{ $student->nationality }}
                            </div>
                            <div class="col-md-6">
                                <strong>Religion:</strong> {{ $student->religion }}
                            </div>
                            <div class="col-md-6">
                                <strong>Address:</strong> {{ $student->address }}
                            </div>
                            <div class="col-md-6">
                                <strong>Address 2:</strong> {{ $student->address2 }}
                            </div>
                            <div class="col-md-6">
                                <strong>City:</strong> {{ $student->city }}
                            </div>
                            <div class="col-md-6">
                                <strong>Zip:</strong> {{ $student->zip }}
                            </div>
                            <div class="col-md-6">
                                <strong>Blood Type:</strong> {{ $student->blood_type }}
                            </div>
                            <div class="col-md-6">
                                <strong>Phone:</strong> {{ $student->phone }}
                            </div>
                            <div class="col-md-12">
                                <strong>Gender:</strong> {{ $student->gender }}
                            </div>
                        </div>
                    </div>

                    {{-- Parents Information --}}
                    <div class="card shadow-sm border-0 rounded-3 mb-4">
                        <div class="card-header bg-light fw-bold">
                            <i class="bi bi-people-fill me-2"></i> Parents' Information
                        </div>
                        <div class="card-body row g-3">
                            <div class="col-md-6">
                                <strong>Father's Name:</strong> {{ $student->parent_info->father_name }}
                            </div>
                            <div class="col-md-6">
                                <strong>Guardian's Name:</strong> {{ $student->parent_info->mother_name }}
                            </div>
                            <div class="col-md-6">
                                <strong>Father's Phone:</strong> {{ $student->parent_info->father_phone }}
                            </div>
                            <div class="col-md-6">
                                <strong>Guardian's Phone:</strong> {{ $student->parent_info->mother_phone }}
                            </div>
                            <div class="col-12">
                                <strong>Address:</strong> {{ $student->parent_info->parent_address }}
                            </div>
                        </div>
                    </div>

                    {{-- Academic Information --}}
                    <div class="card shadow-sm border-0 rounded-3 mb-4">
                        <div class="card-header bg-light fw-bold">
                            <i class="bi bi-mortarboard-fill me-2"></i> Academic Information
                        </div>
                        <div class="card-body row g-3">
                            <div class="col-md-4">
                                <strong>Enrolment No.:</strong> {{ $student->academic_info->board_reg_no }}
                            </div>
                            <div class="col-md-3">
                                <strong>Class:</strong> {{ $promotion_info->section->schoolClass->class_name }}
                            </div>

                            <div class="col-md-3">
                                <strong>Section:</strong> {{ $promotion_info->section->section_name }}
                            </div>
                        </div>
                    </div>

                </div> {{-- End Data Column --}}
            </div> {{-- End Row --}}
        </div>

@endsection
