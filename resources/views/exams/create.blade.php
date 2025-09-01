@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">

<style>
    .form-card {
        border-radius: 12px;
        background: #ffffff;
        transition: all 0.3s ease-in-out;
    }
    .form-card:hover {
        box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    .form-label {
        font-weight: 500;
        color: #333;
    }
    .btn-submit {
        border-radius: 25px;
        padding: 8px 20px;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-start">
    <div class="col-xs-11 col-sm-11 col-md-11 col-lg-10 col-xl-10 col-xxl-10">
        <div class="row pt-2">
            <div class="col ps-4">

                <h1 class="fw-bold display-6 text-primary mb-0 text-center">
                            <i class="bi bi-file-plus"></i> Create Exam
                        </h1>
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Create Exam</li>
                    </ol>
                </nav>

                @include('session-messages')

                <!-- Form Card -->
                <div class="form-card p-4 border ">
                    <form action="{{route('exam.create')}}" method="POST">
                        @csrf
                        <input type="hidden" name="session_id" value="{{$current_school_session_id}}">

                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- Semester -->
                                <div class="mb-3">
                                    <label class="form-label">Select Semester <sup><i class="bi bi-asterisk text-primary"></i></sup></label>
                                    <select class="form-select" name="semester_id" required>
                                        @isset($semesters)
                                            @foreach ($semesters as $semester)
                                            <option value="{{$semester->id}}">{{$semester->semester_name}}</option>
                                            @endforeach
                                        @endisset
                                    </select>
                                </div>

                                <!-- Class -->
                                <div class="mb-3">
                                    <label class="form-label">Select Class <sup><i class="bi bi-asterisk text-primary"></i></sup></label>
                                    <select onchange="getCourses(this);" class="form-select" name="class_id" required>
                                        @isset($classes)
                                            <option selected disabled>Please select a class</option>
                                            @foreach ($classes as $school_class)
                                            <option value="{{$school_class->id}}">{{$school_class->class_name}}</option>
                                            @endforeach
                                        @endisset
                                    </select>
                                </div>

                                <!-- Course -->
                                <div class="mb-3">
                                    <label class="form-label">Select Course <sup><i class="bi bi-asterisk text-primary"></i></sup></label>
                                    <select class="form-select" id="course-select" name="course_id" required>
                                        <option selected disabled>Please select a course</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Exam Name -->
                                <div class="mb-3">
                                    <label class="form-label">Exam Name <sup><i class="bi bi-asterisk text-primary"></i></sup></label>
                                    <input type="text" class="form-control" name="exam_name" placeholder="Quiz, Assignment, Midterm, Final, ..." required>
                                </div>

                                <!-- Start Date -->
                                <div class="mb-3">
                                    <label for="inputStarts" class="form-label">Starts <sup><i class="bi bi-asterisk text-primary"></i></sup></label>
                                    <input type="datetime-local" class="form-control" id="inputStarts" name="start_date" required>
                                </div>

                                <!-- End Date -->
                                <div class="mb-3">
                                    <label for="inputEnds" class="form-label">Ends <sup><i class="bi bi-asterisk text-primary"></i></sup></label>
                                    <input type="datetime-local" class="form-control" id="inputEnds" name="end_date" required>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-primary btn-submit">
                                <i class="bi bi-check2"></i> Create Exam
                            </button>
                        </div>
                    </form>
                </div>
                <!-- End Form Card -->

            </div>
        </div>
    </div>
</div>

<script>
    function getCourses(obj) {
        var class_id = obj.value;
        var url = "{{route('get.sections.courses.by.classId')}}?class_id=" + class_id;

        fetch(url)
        .then((resp) => resp.json())
        .then(function(data) {
            var courseSelect = document.getElementById('course-select');
            courseSelect.options.length = 0;
            data.courses.unshift({'id': 0,'course_name': 'Please select a course'});
            data.courses.forEach(function(course, key) {
                courseSelect[key] = new Option(course.course_name, course.id);
            });
        })
        .catch(function(error) {
            console.log(error);
        });
    }
</script>
@endsection
