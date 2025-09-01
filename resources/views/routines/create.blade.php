@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-112">

                <h1 class="display-6 fw-bold mb-3 text-primary text-center">
                    <i class="bi bi-plus-circle me-2"></i> Create Routine
                </h1>

                    <div class="card-body">

                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb" class="mb-4">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{route('home')}}">
                                        </i> Home
                                    </a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    </i> Create Routine
                                </li>
                            </ol>
                        </nav>

                        <!-- Session Messages -->
                        @include('session-messages')

                        <!-- Form -->
                        <form action="{{route('section.routine.store')}}" method="POST" class="row g-4">
                            @csrf
                            <input type="hidden" name="session_id" value="{{$current_school_session_id}}">

                            <!-- Class -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Select Class
                                    <sup><i class="bi bi-asterisk text-danger small"></i></sup>
                                </label>
                                <select onchange="getSectionsAndCourses(this);" class="form-select shadow-sm" name="class_id" required>
                                    @isset($classes)
                                        <option selected disabled>-- Please select a class --</option>
                                        @foreach ($classes as $school_class)
                                            <option value="{{$school_class->id}}">{{$school_class->class_name}}</option>
                                        @endforeach
                                    @endisset
                                </select>
                            </div>

                            <!-- Section -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Select Section
                                    <sup><i class="bi bi-asterisk text-danger small"></i></sup>
                                </label>
                                <select class="form-select shadow-sm" id="section-select" name="section_id" required>
                                    <option disabled selected>-- Please select a section --</option>
                                </select>
                            </div>

                            <!-- Course -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Select Course
                                    <sup><i class="bi bi-asterisk text-danger small"></i></sup>
                                </label>
                                <select class="form-select shadow-sm" id="course-select" name="course_id" required>
                                    <option disabled selected>-- Please select a course --</option>
                                </select>
                            </div>

                            <!-- Weekday -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Weekday
                                    <sup><i class="bi bi-asterisk text-danger small"></i></sup>
                                </label>
                                <select class="form-select shadow-sm" name="weekday" required>
                                    <option value="1">Monday</option>
                                    <option value="2">Tuesday</option>
                                    <option value="3">Wednesday</option>
                                    <option value="4">Thursday</option>
                                    <option value="5">Friday</option>
                                    <option value="6">Saturday</option>
                                    <option value="7">Sunday</option>
                                </select>
                            </div>

                            <!-- Start Time -->
                            <div class="col-md-6">
                                <label for="inputStarts" class="form-label fw-semibold">Start Time
                                    <sup><i class="bi bi-asterisk text-danger small"></i></sup>
                                </label>
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text"><i class="bi bi-clock"></i></span>
                                    <input type="time" class="form-control" id="inputStarts" name="start" required>
                                </div>
                            </div>

                            <!-- End Time -->
                            <div class="col-md-6">
                                <label for="inputEnds" class="form-label fw-semibold">End Time
                                    <sup><i class="bi bi-asterisk text-danger small"></i></sup>
                                </label>
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text"><i class="bi bi-clock-history"></i></span>
                                    <input type="time" class="form-control" id="inputEnds" name="end" required>
                                </div>
                            </div>


                            <!-- Submit Button -->
                            <div class="col-12 text-end mt-3">
                                <button type="submit" class="btn btn-primary px-4 py-2 shadow-sm rounded-3">
                                    <i class="bi bi-check2-circle me-1"></i> Create Routine
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

<!-- Script -->
<script>
    function getSectionsAndCourses(obj) {
        var class_id = obj.value;
        var url = "{{route('get.sections.courses.by.classId')}}?class_id=" + class_id;

        fetch(url)
            .then((resp) => resp.json())
            .then(function(data) {
                var sectionSelect = document.getElementById('section-select');
                sectionSelect.options.length = 0;
                data.sections.unshift({'id': '', 'section_name': '-- Please select a section --'});
                data.sections.forEach(function(section, key) {
                    sectionSelect[key] = new Option(section.section_name, section.id);
                });

                var courseSelect = document.getElementById('course-select');
                courseSelect.options.length = 0;
                data.courses.unshift({'id': '', 'course_name': '-- Please select a course --'});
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
