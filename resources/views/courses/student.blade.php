@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- Page Header -->
                <h1 class="fw-bold display-6 text-center text-primary mb-0">
                    <i class="bi bi-journal-medical me-2"></i> My Courses
                </h1>


            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb ">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">My Courses</li>
                </ol>
            </nav>

            <!-- Courses Table -->
            <div class="card border-0 shadow-sm rounded-4 mt-4">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-list-ul text-success me-2"></i> Enrolled Courses
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">📚 Course Name</th>
                                    <th scope="col">⚡ Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @isset($courses)
                                    @forelse ($courses as $course)
                                        <tr>
                                            <td class="fw-semibold text-start">
                                                <i class="bi bi-book text-secondary me-2"></i>
                                                {{ $course->course_name }}
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('course.mark.show', [
                                                        'course_id' => $course->id,
                                                        'course_name' => $course->course_name,
                                                        'semester_id' => $course->semester_id,
                                                        'class_id'  => $class_info->class_id,
                                                        'session_id' => $course->session_id,
                                                        'section_id' => $class_info->section_id,
                                                        'student_id' => Auth::user()->id
                                                    ]) }}" class="btn btn-sm btn-outline-success">
                                                        <i class="bi bi-bar-chart-line"></i> Marks
                                                    </a>
                                                    <a href="{{ route('course.syllabus.index', ['course_id' => $course->id]) }}" class="btn btn-sm btn-outline-info">
                                                        <i class="bi bi-journal-text"></i> Syllabus
                                                    </a>
                                                    <a href="{{ route('assignment.list.show', ['course_id' => $course->id]) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-file-earmark-text"></i> Assignments
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-muted py-3">
                                                <i class="bi bi-emoji-frown"></i> No courses found.
                                            </td>
                                        </tr>
                                    @endforelse
                                @endisset
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
