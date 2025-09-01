@extends('layouts.app')
@push('styles')
   <style>
    :root {
        /* Theme colors */
        --header-bg: #14b8a6;   /* card header color */
        --header-text: #ffffff;

        --btn-bg: #424548;      /* button color */
        --btn-text: #ffffff;

        /* Card styles */
        --card-bg: #ffffff;
        --card-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
        --card-shadow-hover: 0 8px 20px rgba(0, 0, 0, 0.12);

        --card-body-text: #1e293b;
        --card-body-muted: #6b7280;

        /* Button styles */
        --btn-radius: 8px;
        --btn-font-weight: 500;
    }

    .academic-cards .card {
        border: none;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        background: var(--card-bg);
        box-shadow: var(--card-shadow);
    }

    .academic-cards .card:hover {
        box-shadow: var(--card-shadow-hover);
    }

    /* Card headers */
    .academic-cards .card-header {
        background: var(--header-bg);
        color: var(--header-text);
        font-weight: 600;
        font-size: 1rem;
        padding: 12px 16px;
        border-bottom: none;
    }

    .academic-cards .card-body {
        padding: 18px;
        font-size: 0.9rem;
        color: var(--card-body-text);
    }

    .academic-cards .card-body p.text-muted {
        color: var(--card-body-muted) !important;
    }

    /* Buttons unified color */
    .academic-cards .btn {
        background-color: var(--btn-bg) !important;
        color: var(--btn-text) !important;
        border: none;
        border-radius: var(--btn-radius);
        font-weight: var(--btn-font-weight);
        transition: background-color 0.2s ease;
    }

    .academic-cards .btn:hover {
        background-color: color-mix(in srgb, var(--btn-bg) 85%, black);
    }
    </style>
@endpush

@section('content')
<script src="{{ asset('js/masonry.pkgd.min.js') }}"></script>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="mb-4 text-center">
                <h1 class="display-6 fw-bold mb-3 text-primary">
                    <i class="bi bi-tools me-2"></i> Academic Settings
                </h1>
                @include('session-messages')
            </div>

            <div class="row g-4 academic-cards" data-masonry='{"percentPosition": true }'>

                {{-- Create Session --}}
                @if ($latest_school_session_id == $current_school_session_id)
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <i class="bi bi-calendar-plus me-2"></i> Create Session
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">
                                <i class="bi bi-info-circle text-primary me-1"></i>
                                One Session per academic year. The latest created will be used as current.
                            </p>
                            <form action="{{route('school.session.store')}}" method="POST">
                                @csrf
                                <input type="text" class="form-control form-control-sm mb-3" placeholder="2024 - 2025" name="session_name" required>
                                <button class="btn btn-sm w-100" type="submit">
                                    <i class="bi bi-check2 me-1"></i> Create
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Browse by Session --}}
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <i class="bi bi-search me-2"></i> Browse by Session
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">
                                <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>
                                Only use this to view data from older sessions.
                            </p>
                            <form action="{{route('school.session.browse')}}" method="POST">
                                @csrf
                                <select class="form-select form-select-sm mb-3" name="session_id" required>
                                    @isset($school_sessions)
                                        @foreach ($school_sessions as $school_session)
                                            <option value="{{$school_session->id}}">{{$school_session->session_name}}</option>
                                        @endforeach
                                    @endisset
                                </select>
                                <button class="btn btn-sm w-100" type="submit">
                                    <i class="bi bi-check2 me-1"></i> Set
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                @if ($latest_school_session_id == $current_school_session_id)

                {{-- Create Semester --}}
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <i class="bi bi-bookmark-plus me-2"></i> Create Semester
                        </div>
                        <div class="card-body">
                            <form action="{{route('school.semester.create')}}" method="POST">
                                @csrf
                                <input type="hidden" name="session_id" value="{{$current_school_session_id}}">
                                <input type="text" class="form-control form-control-sm mb-2" placeholder="First Semester" name="semester_name" required>
                                <input type="date" class="form-control form-control-sm mb-2" name="start_date" required>
                                <input type="date" class="form-control form-control-sm mb-3" name="end_date" required>
                                <button class="btn btn-sm w-100" type="submit">
                                    <i class="bi bi-check2 me-1"></i> Create
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Attendance Type --}}
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <i class="bi bi-clipboard-check me-2"></i> Attendance Type
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">
                                <i class="bi bi-exclamation-circle me-1 text-danger"></i>
                                Do not change type mid-semester.
                            </p>
                            <form action="{{route('school.attendance.type.update')}}" method="POST">
                                @csrf
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="attendance_type" id="attendance_type_section"
                                        value="section" {{($academic_setting->attendance_type == 'section')?'checked':''}}>
                                    <label class="form-check-label" for="attendance_type_section">
                                        Attendance by Section
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="attendance_type" id="attendance_type_course"
                                        value="course" {{($academic_setting->attendance_type == 'course')?'checked':''}}>
                                    <label class="form-check-label" for="attendance_type_course">
                                        Attendance by Course
                                    </label>
                                </div>
                                <button class="btn btn-sm mt-3 w-100" type="submit">
                                    <i class="bi bi-check2 me-1"></i> Save
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Create Class --}}
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <i class="bi bi-building me-2"></i> Create Class
                        </div>
                        <div class="card-body">
                            <form action="{{route('school.class.create')}}" method="POST">
                                @csrf
                                <input type="hidden" name="session_id" value="{{$current_school_session_id}}">
                                <input type="text" class="form-control form-control-sm mb-3" name="class_name" placeholder="Class name e.g: 20SW" required>
                                <button class="btn btn-sm w-100" type="submit">
                                    <i class="bi bi-check2 me-1"></i> Create
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Create Section --}}
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <i class="bi bi-diagram-3 me-2"></i> Create Section
                        </div>
                        <div class="card-body">
                            <form action="{{route('school.section.create')}}" method="POST">
                                @csrf
                                <input type="hidden" name="session_id" value="{{$current_school_session_id}}">
                                <input class="form-control form-control-sm mb-2" name="section_name" type="text" placeholder="Section name" required>
                                <input class="form-control form-control-sm mb-3" name="room_no" type="text" placeholder="Room No." required>
                                <label class="form-label small fw-bold">Assign section to class</label>
                                <select class="form-select form-select-sm mb-3" name="class_id" required>
                                    @isset($school_classes)
                                        @foreach ($school_classes as $school_class)
                                        <option value="{{$school_class->id}}">{{$school_class->class_name}}</option>
                                        @endforeach
                                    @endisset
                                </select>
                                <button class="btn btn-sm w-100" type="submit">
                                    <i class="bi bi-check2 me-1"></i> Save
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Create Course --}}
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <i class="bi bi-journal-plus me-2"></i> Create Course
                        </div>
                        <div class="card-body">
                            <form action="{{route('school.course.create')}}" method="POST">
                                @csrf
                                <input type="hidden" name="session_id" value="{{$current_school_session_id}}">
                                <input type="text" class="form-control form-control-sm mb-2" name="course_name" placeholder="Course name" required>

                                <label class="form-label small fw-bold">Course Type</label>
                                <select class="form-select form-select-sm mb-2" name="course_type" required>
                                    <option value="Core">Core</option>
                                    <option value="General">General</option>
                                    <option value="Elective">Elective</option>
                                    <option value="Optional">Optional</option>
                                </select>

                                <label class="form-label small fw-bold">Assign to Semester</label>
                                <select class="form-select form-select-sm mb-2" name="semester_id" required>
                                    @isset($semesters)
                                        @foreach ($semesters as $semester)
                                        <option value="{{$semester->id}}">{{$semester->semester_name}}</option>
                                        @endforeach
                                    @endisset
                                </select>

                                <label class="form-label small fw-bold">Assign to Class</label>
                                <select class="form-select form-select-sm mb-3" name="class_id" required>
                                    @isset($school_classes)
                                        @foreach ($school_classes as $school_class)
                                        <option value="{{$school_class->id}}">{{$school_class->class_name}}</option>
                                        @endforeach
                                    @endisset
                                </select>

                                <button class="btn btn-sm w-100" type="submit">
                                    <i class="bi bi-check2 me-1"></i> Create
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Assign Teacher --}}
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <i class="bi bi-person-plus me-2"></i> Assign Teacher
                        </div>
                        <div class="card-body">
                            <form action="{{route('school.teacher.assign')}}" method="POST">
                                @csrf
                                <input type="hidden" name="session_id" value="{{$current_school_session_id}}">

                                <label class="form-label small fw-bold">Select Teacher</label>
                                <select class="form-select form-select-sm mb-2" name="teacher_id" required>
                                    @isset($teachers)
                                        @foreach ($teachers as $teacher)
                                        <option value="{{$teacher->id}}">{{$teacher->first_name}} {{$teacher->last_name}}</option>
                                        @endforeach
                                    @endisset
                                </select>

                                <label class="form-label small fw-bold">Assign to Semester</label>
                                <select class="form-select form-select-sm mb-2" name="semester_id" required>
                                    @isset($semesters)
                                        @foreach ($semesters as $semester)
                                        <option value="{{$semester->id}}">{{$semester->semester_name}}</option>
                                        @endforeach
                                    @endisset
                                </select>

                                <label class="form-label small fw-bold">Assign to Class</label>
                                <select onchange="getSectionsAndCourses(this);" class="form-select form-select-sm mb-2" name="class_id" required>
                                    <option selected disabled>Please select a class</option>
                                    @isset($school_classes)
                                        @foreach ($school_classes as $school_class)
                                        <option value="{{$school_class->id}}">{{$school_class->class_name}}</option>
                                        @endforeach
                                    @endisset
                                </select>

                                <label class="form-label small fw-bold">Assign to Section</label>
                                <select class="form-select form-select-sm mb-2" id="section-select" name="section_id" required></select>

                                <label class="form-label small fw-bold">Assign to Course</label>
                                <select class="form-select form-select-sm mb-3" id="course-select" name="course_id" required></select>

                                <button class="btn btn-sm w-100" type="submit">
                                    <i class="bi bi-check2 me-1"></i> Save
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Allow Final Marks Submission --}}
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <i class="bi bi-file-earmark-check me-2"></i> Allow Final Marks Submission
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">
                                <i class="bi bi-info-circle text-primary me-1"></i>
                                Teachers can usually submit marks at the end of a Semester.
                            </p>
                            <form action="{{route('school.final.marks.submission.status.update')}}" method="POST">
                                @csrf
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="marks_submission_status" id="marks_submission_status_check"
                                        {{($academic_setting->marks_submission_status == 'on')?'checked':''}}>
                                    <label class="form-check-label fw-bold" for="marks_submission_status_check">
                                        {{($academic_setting->marks_submission_status == 'on')?'Allowed':'Disallowed'}}
                                    </label>
                                </div>
                                <button class="btn btn-sm w-100" type="submit">
                                    <i class="bi bi-check2 me-1"></i> Save
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                @endif

            </div>
        </div>
    </div>
</div>

<script>
function getSectionsAndCourses(obj) {
    var class_id = obj.value;
    var url = "{{route('get.sections.courses.by.classId')}}?class_id=" + class_id;
    fetch(url)
        .then((resp) => resp.json())
        .then(function(data) {
            var sectionSelect = document.getElementById('section-select');
            sectionSelect.options.length = 0;
            data.sections.unshift({id: '', section_name: '-- Please select a section --'});
            data.sections.forEach((s, i) => sectionSelect[i] = new Option(s.section_name, s.id));

            var courseSelect = document.getElementById('course-select');
            courseSelect.options.length = 0;
            data.courses.unshift({id: '', course_name: '-- Please select a course --'});
            data.courses.forEach((c, i) => courseSelect[i] = new Option(c.course_name, c.id));
        })
        .catch(console.error);
}
</script>
@endsection
