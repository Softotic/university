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
                        <h1 class="fw-bold display-6 text-primary mb-0 text-center">
                            <i class="bi bi-person-lines-fill me-2"></i> Edit Student
                        </h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{url()->previous()}}">Student List</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit Student</li>
                            </ol>
                        </nav>

                        @include('session-messages')

                        <form action="{{route('school.student.update')}}" method="POST" class="needs-validation" novalidate>
                            @csrf
                            <input type="hidden" name="student_id" value="{{$student->id}}">

                            {{-- Student Information --}}
                            <div class="card shadow-sm border-0 rounded-3 mb-4">
                                <div class="card-header bg-light fw-bold">
                                    <i class="bi bi-person-fill me-2"></i> Student Information
                                </div>
                                <div class="card-body row g-3">

                                    <div class="col-md-6 col-lg-4">
                                        <label class="form-label">First Name <sup><i class="bi bi-asterisk text-danger small"></i></sup></label>
                                        <input type="text" class="form-control" name="first_name" value="{{$student->first_name}}" required>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <label class="form-label">Last Name <sup><i class="bi bi-asterisk text-danger small"></i></sup></label>
                                        <input type="text" class="form-control" name="last_name" value="{{$student->last_name}}" required>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <label class="form-label">Email <sup><i class="bi bi-asterisk text-danger small"></i></sup></label>
                                        <input type="email" class="form-control" name="email" value="{{$student->email}}" required>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <label class="form-label">Birthday <sup><i class="bi bi-asterisk text-danger small"></i></sup></label>
                                        <input type="date" class="form-control" name="birthday" value="{{$student->birthday}}" required>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <label class="form-label">Phone <sup><i class="bi bi-asterisk text-danger small"></i></sup></label>
                                        <input type="text" class="form-control" name="phone" value="{{$student->phone}}" required>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <label class="form-label">ID Card Number <sup><i class="bi bi-asterisk text-danger small"></i></sup></label>
                                        <input type="text" class="form-control" name="id_card_number" value="{{$promotion_info->id_card_number}}" required>
                                    </div>

                                    <div class="col-md-6 col-lg-6">
                                        <label class="form-label">Address</label>
                                        <input type="text" class="form-control" name="address" value="{{$student->address}}" required>
                                    </div>
                                    <div class="col-md-6 col-lg-6">
                                        <label class="form-label">Address 2</label>
                                        <input type="text" class="form-control" name="address2" value="{{$student->address2}}">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">City</label>
                                        <input type="text" class="form-control" name="city" value="{{$student->city}}" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Zip</label>
                                        <input type="text" class="form-control" name="zip" value="{{$student->zip}}" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Gender</label>
                                        <select class="form-select" name="gender" required>
                                            <option value="Male" {{($student->gender == 'Male')?'selected':null}}>Male</option>
                                            <option value="Female" {{($student->gender == 'Female')?'selected':null}}>Female</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Nationality</label>
                                        <input type="text" class="form-control" name="nationality" value="{{$student->nationality}}" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Blood Type</label>
                                        <select class="form-select" name="blood_type" required>
                                            <option value="A+" {{($student->blood_type == 'A+')?'selected':null}}>A+</option>
                                            <option value="A-" {{($student->blood_type == 'A-')?'selected':null}}>A-</option>
                                            <option value="B+" {{($student->blood_type == 'B+')?'selected':null}}>B+</option>
                                            <option value="B-" {{($student->blood_type == 'B-')?'selected':null}}>B-</option>
                                            <option value="O+" {{($student->blood_type == 'O+')?'selected':null}}>O+</option>
                                            <option value="O-" {{($student->blood_type == 'O-')?'selected':null}}>O-</option>
                                            <option value="AB+" {{($student->blood_type == 'AB+')?'selected':null}}>AB+</option>
                                            <option value="AB-" {{($student->blood_type == 'AB-')?'selected':null}}>AB-</option>
                                            <option value="Other" {{($student->blood_type == 'Other')?'selected':null}}>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Religion</label>
                                        <select class="form-select" name="religion" required>
                                            <option {{($student->religion == 'Islam')?'selected':null}}>Islam</option>
                                            <option {{($student->religion == 'Hinduism')?'selected':null}}>Hinduism</option>
                                            <option {{($student->religion == 'Christianity')?'selected':null}}>Christianity</option>
                                            <option {{($student->religion == 'Buddhism')?'selected':null}}>Buddhism</option>
                                            <option {{($student->religion == 'Judaism')?'selected':null}}>Judaism</option>
                                            <option {{($student->religion == 'Other')?'selected':null}}>Other</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            {{-- Parents Information --}}
                            <div class="card shadow-sm border-0 rounded-3 mb-4">
                                <div class="card-header bg-light fw-bold">
                                    <i class="bi bi-people-fill me-2"></i> Parents' Information
                                </div>
                                <div class="card-body row g-3">
                                    <div class="col-md-6 col-lg-4">
                                        <label class="form-label">Father Name</label>
                                        <input type="text" class="form-control" name="father_name" value="{{$parent_info->father_name}}" required>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <label class="form-label">Father's Phone</label>
                                        <input type="text" class="form-control" name="father_phone" value="{{$parent_info->father_phone}}" required>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <label class="form-label">Guardian Name</label>
                                        <input type="text" class="form-control" name="mother_name" value="{{$parent_info->mother_name}}" required>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <label class="form-label">Guardian's Phone</label>
                                        <input type="text" class="form-control" name="mother_phone" value="{{$parent_info->mother_phone}}" required>
                                    </div>
                                    <div class="col-8">
                                        <label class="form-label">Parents' Address</label>
                                        <input type="text" class="form-control" name="parent_address" value="{{$parent_info->parent_address}}" required>
                                    </div>
                                </div>
                            </div>

                            {{-- Submit --}}
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                    <i class="bi bi-person-check me-2"></i> Update Student
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    @include('components.photos.photo-input')

@endsection
