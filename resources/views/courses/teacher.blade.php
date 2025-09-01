@extends('layouts.app')

@push('styles')
    <!-- Bootstrap CSS and Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
    <!-- Fix for dropdown visibility inside table -->
    <style>
        .table-responsive {
            overflow: visible !important;
        }
    </style>
@endpush

@section('content')
<div class="row justify-content-start">
    <div class="col-lg-12">
        <div class="row pt-2">
            <div class="col ps-4">
                <h1 class="fw-bold display-6 text-primary text-center mb-0">
                    <i class="bi bi-journal-medical me-2"></i> My Courses
                </h1>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">My Courses</li>
                    </ol>
                </nav>


                    <!-- Filter Section -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">🔍 Filter courses by semester</h6>
                            <form action="{{ route('course.teacher.list.show') }}" method="GET">
                                <input type="hidden" name="teacher_id" value="{{ Auth::user()->id }}">
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-8">
                                        <select class="form-select rounded-pill shadow-sm" name="semester_id" required>
                                            @isset($semesters)
                                                @foreach ($semesters as $semester)
                                                    <option value="{{ $semester->id }}"
                                                        {{ (string)$semester->id === request()->query('semester_id') ? 'selected' : '' }}>
                                                        {{ $semester->semester_name }}
                                                    </option>
                                                @endforeach
                                            @endisset
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <button type="submit" class="btn btn-primary w-100 rounded-pill shadow-sm">
                                            <i class="bi bi-arrow-repeat me-1"></i> Load List
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Courses Table -->
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-primary text-white fw-bold rounded-top-4">
                            <i class="bi bi-journals me-2"></i> Assigned Courses
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table align-middle table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>📘 Course Name</th>
                                            <th>🏫 Class</th>
                                            <th>🧑‍🤝‍🧑 Section</th>
                                            <th class="text-center">⚙️ Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @isset($courses)
                                            @forelse ($courses as $course)
                                                <tr>
                                                    <td class="fw-semibold">{{ $course->course->course_name }}</td>
                                                    <td>{{ $course->schoolClass->class_name }}</td>
                                                    <td>{{ $course->section->section_name }}</td>
                                                    <td class="text-center position-relative">
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-outline-primary dropdown-toggle rounded-pill" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="bi bi-gear"></i> Manage
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                                                <li><a class="dropdown-item" href="{{ route('attendance.create.show', [
                                                                    'class_id' => $course->schoolClass->id,
                                                                    'section_id' => $course->section->id,
                                                                    'course_id' => $course->course->id,
                                                                    'class_name' => $course->schoolClass->class_name,
                                                                    'section_name' => $course->section->section_name,
                                                                    'course_name' => $course->course->course_name
                                                                ]) }}"><i class="bi bi-calendar2-week me-2"></i> Take Attendance</a></li>

                                                                <li><a class="dropdown-item" href="{{ route('attendance.list.show', [
                                                                    'class_id' => $course->schoolClass->id,
                                                                    'section_id' => $course->section->id,
                                                                    'course_id' => $course->course->id,
                                                                    'class_name' => $course->schoolClass->class_name,
                                                                    'section_name' => $course->section->section_name,
                                                                    'course_name' => $course->course->course_name
                                                                ]) }}"><i class="bi bi-calendar2-week-fill me-2"></i> View Attendance</a></li>

                                                                <li><a class="dropdown-item" href="{{ route('course.syllabus.index', ['course_id' => $course->course->id]) }}">
                                                                    <i class="bi bi-journal-text me-2"></i> View Syllabus</a></li>

                                                                <li><a class="dropdown-item" href="{{ route('assignment.create', [
                                                                    'class_id' => $course->schoolClass->id,
                                                                    'section_id' => $course->section->id,
                                                                    'course_id' => $course->course->id,
                                                                    'semester_id' => request()->query('semester_id')
                                                                ]) }}"><i class="bi bi-file-post me-2"></i> Create Assignment</a></li>

                                                                <li><a class="dropdown-item" href="{{ route('assignment.list.show', ['course_id' => $course->course->id]) }}">
                                                                    <i class="bi bi-file-post-fill me-2"></i> View Assignments</a></li>

                                                                <li><a class="dropdown-item" href="{{ route('course.mark.create', [
                                                                    'class_id' => $course->schoolClass->id,
                                                                    'class_name' => $course->schoolClass->class_name,
                                                                    'section_id' => $course->section->id,
                                                                    'section_name' => $course->section->section_name,
                                                                    'course_id' => $course->course->id,
                                                                    'course_name' => $course->course->course_name,
                                                                    'semester_id' => request()->query('semester_id')
                                                                ]) }}"><i class="bi bi-pencil-square me-2"></i> Give Marks</a></li>

                                                                <li><a class="dropdown-item" href="{{ route('course.mark.list.show', [
                                                                    'class_id' => $course->schoolClass->id,
                                                                    'class_name' => $course->schoolClass->class_name,
                                                                    'section_id' => $course->section->id,
                                                                    'section_name' => $course->section->section_name,
                                                                    'course_id' => $course->course->id,
                                                                    'course_name' => $course->course->course_name,
                                                                    'semester_id' => request()->query('semester_id')
                                                                ]) }}"><i class="bi bi-bar-chart-line me-2"></i> View Final Results</a></li>

                                                                <li><a href="#" class="dropdown-item disabled"><i class="bi bi-chat-left-text me-2"></i> Message Students</a></li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted py-4">
                                                        <i class="bi bi-emoji-frown"></i> No courses found for this semester.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        @else
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">
                                                    <i class="bi bi-emoji-frown"></i> No course data found.
                                                </td>
                                            </tr>
                                        @endisset
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endpush
