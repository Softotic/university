@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush

@section('content')
<div class="row justify-content-start">
    <div class="col-xs-11 col-sm-11 col-md-11 col-lg-10 col-xl-10 col-xxl-10">
        <div class="row pt-2">
            <div class="col ps-4">
                <h1 class="fw-bold display-6 text-center text-primary mb-0">
                    <i class="bi bi-diagram-3 me-2"></i> Classes
                </h1>
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Classes</li>
                    </ol>
                </nav>

                <div class="row">
                    @isset($school_classes)
                        @foreach ($school_classes as $school_class)
                        @php
                            $total_sections = 0;
                        @endphp
                            <div class="col-12">
                                <div class="card my-3 shadow-sm rounded">
                                    <div class="card-header bg-light border-bottom-0">
                                        <ul class="nav nav-tabs card-header-tabs">
                                            <li class="nav-item">
                                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#class{{$school_class->id}}" role="tab">
                                                    <i class="bi bi-diagram-3"></i> {{$school_class->class_name}}
                                                </button>
                                            </li>
                                            <li class="nav-item">
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#class{{$school_class->id}}-syllabus" role="tab">
                                                    <i class="bi bi-journal-text"></i> Syllabus
                                                </button>
                                            </li>
                                            <li class="nav-item">
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#class{{$school_class->id}}-courses" role="tab">
                                                    <i class="bi bi-journal-medical"></i> Courses
                                                </button>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="card-body text-dark">
                                        <div class="tab-content">
                                            {{-- Sections Accordion --}}
                                            <div class="tab-pane fade show active" id="class{{$school_class->id}}" role="tabpanel">
                                                <div class="accordion" id="accordionClass{{$school_class->id}}">
                                                    @isset($school_sections)
                                                        @foreach ($school_sections as $school_section)
                                                            @if ($school_section->class_id == $school_class->id)
                                                                @php $total_sections++; @endphp
                                                                <div class="accordion-item shadow-sm mb-2 rounded">
                                                                    <h2 class="accordion-header" id="headingClass{{$school_class->id}}Section{{$school_section->id}}">
                                                                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#accordionClass{{$school_class->id}}Section{{$school_section->id}}">
                                                                            <i class="bi bi-people me-2 text-primary"></i> {{$school_section->section_name}}
                                                                        </button>
                                                                    </h2>
                                                                    <div id="accordionClass{{$school_class->id}}Section{{$school_section->id}}" class="accordion-collapse collapse" data-bs-parent="#accordionClass{{$school_class->id}}">
                                                                        <div class="accordion-body">
                                                                            <p class="lead d-flex justify-content-between">
                                                                                <span>Room No: <strong>{{$school_section->room_no}}</strong></span>
                                                                                @can('edit sections')
                                                                                    <span>
                                                                                        <a href="{{route('section.edit', ['id' => $school_section->id])}}" class="btn btn-sm btn-outline-primary">
                                                                                            <i class="bi bi-pencil"></i> Edit
                                                                                        </a>
                                                                                    </span>
                                                                                @endcan
                                                                            </p>
                                                                            <div class="list-group shadow-sm rounded">
                                                                                <a href="{{route('student.list.show', ['class_id' => $school_class->id, 'section_id' => $school_section->id, 'section_name' => $school_section->section_name])}}" class="list-group-item list-group-item-action">
                                                                                    <i class="bi bi-person-lines-fill me-2"></i> View Students
                                                                                </a>
                                                                                <a href="{{route('section.routine.show', ['class_id' => $school_class->id, 'section_id' => $school_section->id])}}" class="list-group-item list-group-item-action">
                                                                                    <i class="bi bi-calendar-week me-2"></i> View Routine
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    @endisset
                                                </div>
                                            </div>

                                            {{-- Syllabus Tab --}}
                                            <div class="tab-pane fade" id="class{{$school_class->id}}-syllabus" role="tabpanel">
                                                @isset($school_class->syllabi)
                                                    <div class="table-responsive">
                                                        <table class="table table-striped table-hover align-middle shadow-sm rounded">
                                                            <thead class="table-dark">
                                                                <tr>
                                                                    <th scope="col"><i class="bi bi-journal-text me-1"></i> Syllabus Name</th>
                                                                    <th scope="col" class="text-center"><i class="bi bi-gear me-1"></i> Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($school_class->syllabi as $syllabus)
                                                                    <tr>
                                                                        <td>{{$syllabus->syllabus_name}}</td>
                                                                        <td class="text-center">
                                                                            <a href="{{asset('storage/'.$syllabus->syllabus_file_path)}}" class="btn btn-sm btn-outline-success">
                                                                                <i class="bi bi-download"></i> Download
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endisset
                                            </div>

                                            {{-- Courses Tab --}}
                                            <div class="tab-pane fade" id="class{{$school_class->id}}-courses" role="tabpanel">
                                                @isset($school_class->courses)
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-hover align-middle shadow-sm rounded">
                                                            <thead class="table-dark">
                                                                <tr>
                                                                    <th scope="col"><i class="bi bi-book me-1"></i> Course Name</th>
                                                                    <th scope="col"><i class="bi bi-tags me-1"></i> Type</th>
                                                                    <th scope="col" class="text-center"><i class="bi bi-gear me-1"></i> Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($school_class->courses as $course)
                                                                    <tr>
                                                                        <td>{{$course->course_name}}</td>
                                                                        <td>
                                                                            <span class="badge bg-info text-dark">{{$course->course_type}}</span>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            @can('edit courses')
                                                                                <a href="{{route('course.edit', ['id' => $course->id])}}" class="btn btn-sm btn-outline-primary">
                                                                                    <i class="bi bi-pencil"></i> Edit
                                                                                </a>
                                                                            @endcan
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endisset
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-footer bg-light d-flex justify-content-between">
                                        @isset($total_sections)
                                            <span><i class="bi bi-collection me-1"></i> Total Sections: <strong>{{$total_sections}}</strong></span>
                                        @endisset
                                        @can('edit classes')
                                            <span>
                                                <a href="{{route('class.edit', ['id' => $school_class->id])}}" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil"></i> Edit Class
                                                </a>
                                            </span>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endisset
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
