@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- Page Header -->
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h1 class="fw-bold display-6 text-primary mb-0">
                    <i class="bi bi-calendar2-week me-2"></i> Attendance
                </h1>
            </div>

            <div class="row">
                @foreach ($classes_and_sections['school_classes'] as $school_class)
                <div class="col-12 mb-4">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-light fw-semibold">
                            <i class="bi bi-diagram-2 me-2"></i> Class: {{ $school_class->class_name }}
                        </div>
                        <div class="card-body">
                            @if ($academic_setting->attendance_type == 'course')
                                <!-- Course based attendance -->
                                @foreach ($courses as $course)
                                    @if ($course->class_id == $school_class->id)
                                        <div class="mb-3">
                                            <h6 class="fw-semibold text-success">
                                                <i class="bi bi-book me-2"></i> Course: {{ $course->course_name }}
                                            </h6>
                                            <div class="list-group shadow-sm">
                                                <a href="{{ url('attendances/view?class_id='.$school_class->id.'&class_name='.$school_class->class_name.'&course_id='.$course->id.'&course_name='.$course->course_name) }}"
                                                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                                    <span>📊 View Attendance</span>
                                                </a>
                                                <a href="{{ url('attendances/take?class_id='.$school_class->id.'&class_name='.$school_class->class_name.'&course_id='.$course->id.'&course_name='.$course->course_name) }}"
                                                   class="list-group-item list-group-item-action">
                                                    📝 Take Attendance
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @else
                                <!-- Section based attendance -->
                                <div class="accordion" id="accordionClass{{ $school_class->id }}">
                                    @foreach ($classes_and_sections['school_sections'] as $school_section)
                                        @if ($school_section->class_id == $school_class->id)
                                        <div class="accordion-item border-0 shadow-sm mb-2 rounded-3">
                                            <h2 class="accordion-header" id="headingClass{{ $school_class->id }}Section{{ $school_section->id }}">
                                                <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#collapseClass{{ $school_class->id }}Section{{ $school_section->id }}"
                                                        aria-expanded="false"
                                                        aria-controls="collapseClass{{ $school_class->id }}Section{{ $school_section->id }}">
                                                    <i class="bi bi-people-fill me-2"></i> Section: {{ $school_section->section_name }}
                                                </button>
                                            </h2>
                                            <div id="collapseClass{{ $school_class->id }}Section{{ $school_section->id }}"
                                                 class="accordion-collapse collapse"
                                                 aria-labelledby="headingClass{{ $school_class->id }}Section{{ $school_section->id }}"
                                                 data-bs-parent="#accordionClass{{ $school_class->id }}">
                                                <div class="accordion-body">
                                                    <div class="list-group shadow-sm">
                                                        <a href="{{ url('attendances/view?class_id='.$school_class->id.'&section_id='.$school_section->id.'&class_name='.$school_class->class_name.'&section_name='.$school_section->section_name) }}"
                                                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                                            <span>📊 View Attendance</span>
                                                        </a>
                                                        <a href="{{ url('attendances/take?class_id='.$school_class->id.'&class_name='.$school_class->class_name.'&section_id='.$school_section->id.'&section_name='.$school_section->section_name) }}"
                                                           class="list-group-item list-group-item-action">
                                                            📝 Take Attendance
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        {{-- <div class="card-footer bg-light small text-muted">Total Students: 120</div> --}}
                    </div>
                </div>
                @endforeach
            </div>

        </div>
    </div>
</div>
@endsection
