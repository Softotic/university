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
                        <h1 class="display-6 fw-bold mb-3 text-primary text-center">
                            <i class="bi bi-person-lines-fill me-2"></i> Add Student
                        </h1>

                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb ">
                                <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Add Student</li>
                            </ol>
                        </nav>

                        {{-- Session Messages --}}
                        @include('session-messages')

                        {{-- Info Alert --}}
                        <div class="alert alert-primary small d-flex align-items-center">
                            <i class="bi bi-exclamation-diamond-fill me-2"></i>
                            Remember to create related <strong class="ms-1">Class</strong> and <strong>Section</strong> before adding a student.
                        </div>

                        <form action="{{route('school.student.create')}}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                            @csrf

                            {{-- Student Information --}}
                            <div class="card shadow-sm border-0 rounded-3 mb-4">
                                <div class="card-header bg-light fw-bold">
                                    <i class="bi bi-person-fill me-2"></i> Student Information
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
                                        <label class="form-label">Birthday <sup class="text-danger">*</sup></label>
                                        <input type="date" class="form-control" name="birthday" value="{{old('birthday')}}" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Phone <sup class="text-danger">*</sup></label>
                                        <input type="text" class="form-control" name="phone" placeholder="+880 01..." value="{{old('phone')}}" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">ID Card Number <sup class="text-danger">*</sup></label>
                                        <input type="text" class="form-control" name="id_card_number" placeholder="20SW01" value="{{old('id_card_number')}}" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Nationality <sup class="text-danger">*</sup></label>
                                        <input type="text" class="form-control" name="nationality" placeholder="e.g. Pakistani" value="{{old('nationality')}}" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Gender <sup class="text-danger">*</sup></label>
                                        <select class="form-select" name="gender" required>
                                            <option value="Male" {{old('gender') == 'Male' ? 'selected' : ''}}>Male</option>
                                            <option value="Female" {{old('gender') == 'Female' ? 'selected' : ''}}>Female</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Blood Type <sup class="text-danger">*</sup></label>
                                        <select class="form-select" name="blood_type" required>
                                            <option {{old('blood_type') == 'A+' ? 'selected' : ''}}>A+</option>
                                            <option {{old('blood_type') == 'A-' ? 'selected' : ''}}>A-</option>
                                            <option {{old('blood_type') == 'B+' ? 'selected' : ''}}>B+</option>
                                            <option {{old('blood_type') == 'B-' ? 'selected' : ''}}>B-</option>
                                            <option {{old('blood_type') == 'O+' ? 'selected' : ''}}>O+</option>
                                            <option {{old('blood_type') == 'O-' ? 'selected' : ''}}>O-</option>
                                            <option {{old('blood_type') == 'AB+' ? 'selected' : ''}}>AB+</option>
                                            <option {{old('blood_type') == 'AB-' ? 'selected' : ''}}>AB-</option>
                                            <option {{old('blood_type') == 'Other' ? 'selected' : ''}}>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Religion <sup class="text-danger">*</sup></label>
                                        <select class="form-select" name="religion" required>
                                            <option {{old('religion') == 'Islam' ? 'selected' : ''}}>Islam</option>
                                            <option {{old('religion') == 'Hinduism' ? 'selected' : ''}}>Hinduism</option>
                                            <option {{old('religion') == 'Christianity' ? 'selected' : ''}}>Christianity</option>
                                            <option {{old('religion') == 'Buddhism' ? 'selected' : ''}}>Buddhism</option>
                                            <option {{old('religion') == 'Judaism' ? 'selected' : ''}}>Judaism</option>
                                            <option {{old('religion') == 'Other' ? 'selected' : ''}}>Other</option>
                                        </select>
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

                            {{-- Parents Information --}}
                            <div class="card shadow-sm border-0 rounded-3 mb-4">
                                <div class="card-header bg-light fw-bold">
                                    <i class="bi bi-people-fill me-2"></i> Parents' Information
                                </div>
                                <div class="card-body row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Father's Name <sup class="text-danger">*</sup></label>
                                        <input type="text" class="form-control" name="father_name" value="{{old('father_name')}}" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Father's Phone <sup class="text-danger">*</sup></label>
                                        <input type="text" class="form-control" name="father_phone" value="{{old('father_phone')}}" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Guardian's Name <sup class="text-danger">*</sup></label>
                                        <input type="text" class="form-control" name="mother_name" value="{{old('mother_name')}}" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Guardian's Phone <sup class="text-danger">*</sup></label>
                                        <input type="text" class="form-control" name="mother_phone" value="{{old('mother_phone')}}" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Parents' Address <sup class="text-danger">*</sup></label>
                                        <input type="text" class="form-control" name="parent_address" value="{{old('parent_address')}}" required>
                                    </div>
                                </div>
                            </div>

                            {{-- Academic Information --}}
                            <div class="card shadow-sm border-0 rounded-3 mb-4">
                                <div class="card-header bg-light fw-bold">
                                    <i class="bi bi-book-half me-2"></i> Academic Information
                                </div>
                                <div class="card-body row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Assign to Class <sup class="text-danger">*</sup></label>
                                        <select onchange="getSections(this);" class="form-select" id="inputAssignToClass" name="class_id" required>
                                            @isset($school_classes)
                                                <option selected disabled>Please select a class</option>
                                                @foreach ($school_classes as $school_class)
                                                    <option value="{{$school_class->id}}">{{$school_class->class_name}}</option>
                                                @endforeach
                                            @endisset
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Assign to Section <sup class="text-danger">*</sup></label>
                                        <select class="form-select" id="inputAssignToSection" name="section_id" required></select>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Enrolment No.</label>
                                        <input type="text" class="form-control" name="board_reg_no" value="{{old('board_reg_no')}}">
                                    </div>
                                    <input type="hidden" name="session_id" value="{{$current_school_session_id}}">
                                </div>
                            </div>

                            {{-- Submit --}}
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                    <i class="bi bi-person-plus me-2"></i> Add Student
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

        </div>


{{-- Section Fetch Script --}}
<script>
    function getSections(obj) {
        var class_id = obj.value;
        var url = "{{route('get.sections.courses.by.classId')}}?class_id=" + class_id;

        fetch(url)
        .then(resp => resp.json())
        .then(function(data) {
            var sectionSelect = document.getElementById('inputAssignToSection');
            sectionSelect.options.length = 0;
            data.sections.unshift({id: 0, section_name: 'Please select a section'});
            data.sections.forEach(function(section, key) {
                sectionSelect[key] = new Option(section.section_name, section.id);
            });
        })
        .catch(function(error) {
            console.log(error);
        });
    }
</script>

@include('components.photos.photo-input')
@endsection
