@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-12">

            <h1 class="display-6 fw-bold mb-3 text-primary text-center">
                    <i class="bi bi-journal-text me-2"></i> Create Syllabus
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
                            Create Syllabus
                        </li>
                    </ol>
                </nav>

                <!-- Session Messages -->
                @include('session-messages')

                <!-- Form -->
                <form action="{{route('syllabus.store')}}" method="POST" enctype="multipart/form-data" class="row g-4">
                    @csrf
                    <input type="hidden" name="session_id" value="{{$current_school_session_id}}">

                    <!-- Class -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Add Syllabus to Class
                            <sup><i class="bi bi-asterisk text-danger small"></i></sup>
                        </label>
                        <select onchange="getCourses(this);" class="form-select shadow-sm" name="class_id" required>
                            @isset($school_classes)
                                <option selected disabled>-- Please select a class --</option>
                                @foreach ($school_classes as $school_class)
                                    <option value="{{$school_class->id}}">{{$school_class->class_name}}</option>
                                @endforeach
                            @endisset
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

                    <!-- Syllabus Name -->
                    <div class="col-md-6">
                        <label for="syllabus-name" class="form-label fw-semibold">Syllabus Name
                            <sup><i class="bi bi-asterisk text-danger small"></i></sup>
                        </label>
                        <input type="text" class="form-control shadow-sm" id="syllabus-name" name="syllabus_name" placeholder="Enter Syllabus Name" required>
                    </div>

                    <!-- File Upload -->
                    <div class="col-md-6">
                        <label for="syllabus-file" class="form-label fw-semibold">Syllabus File
                            <sup><i class="bi bi-asterisk text-danger small"></i></sup>
                        </label>
                        <input type="file" name="file" class="form-control shadow-sm" id="syllabus-file"
                               accept=".jpg,.jpeg,.bmp,.png,.gif,.doc,.docx,.csv,.rtf,.xlsx,.xls,.txt,.pdf,.zip" required>
                    </div>

                    <!-- Submit Button -->
                    <div class="col-12 text-end mt-3">
                        <button type="submit" class="btn btn-primary px-4 py-2 shadow-sm rounded-3">
                            <i class="bi bi-check2-circle me-1"></i> Create Syllabus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Script -->
<script>
    function getCourses(obj) {
        var class_id = obj.value;
        var url = "{{route('get.sections.courses.by.classId')}}?class_id=" + class_id;

        fetch(url)
            .then((resp) => resp.json())
            .then(function(data) {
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
