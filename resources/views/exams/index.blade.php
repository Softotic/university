@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">

<style>
    /* Table Styling */
    .table thead th {
        background-color: #000;   /* Black header */
        color: #fff;              /* White text */
        text-align: center;
        vertical-align: middle;
    }

    .table tbody td {
        vertical-align: middle;
        text-align: center;
    }

    .table-hover tbody tr:hover {
        background-color: #f9f9f9;
    }

    /* Buttons */
    .btn-group .btn {
        border-radius: 20px;
    }

    /* Card style */
    .card-custom {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #ddd;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }
</style>
@endpush

@section('content')
    <div class="row justify-content-start">
        <div class="col-xs-11 col-sm-11 col-md-11 col-lg-10 col-xl-10 col-xxl-10">
            <div class="row pt-2">
                <div class="col ps-4">

                    <!-- Page Title -->
                    <h1 class="fw-bold display-6 text-primary mb-3 text-center">
                        <i class="bi bi-file-text"></i> Exams
                    </h1>

                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="mb-4">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{route('home')}}"><i class="bi bi-house"></i> Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Exams</li>
                        </ol>
                    </nav>

                    <!-- Filter -->
                    <div class="card-custom mb-4">
                        <h6 class="fw-bold mb-3">Filter list by:</h6>
                        <form action="{{route('exam.list.show')}}" method="GET">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <select class="form-select" name="class_id" required>
                                        <option value="">-- Select Class --</option>
                                        @isset($classes)
                                            @foreach ($classes as $school_class)
                                                <option value="{{$school_class->id}}">{{$school_class->class_name}}</option>
                                            @endforeach
                                        @endisset
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" name="semester_id" required>
                                        <option value="">-- Select Semester --</option>
                                        @isset($semesters)
                                            @foreach ($semesters as $semester)
                                                <option value="{{$semester->id}}">{{$semester->semester_name}}</option>
                                            @endforeach
                                        @endisset
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-arrow-counterclockwise"></i> Load List
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Table -->
                    <div class="card-custom">
                        <table class="table table-bordered table-hover align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">Name</th>
                                    <th scope="col">Course</th>
                                    <th scope="col">Created At</th>
                                    <th scope="col">Starts</th>
                                    <th scope="col">Ends</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($exams as $exam)
                                    @if (Auth::user()->role == "admin")
                                        <tr>
                                            <td>{{$exam->exam_name}}</td>
                                            <td>{{$exam->course->course_name}}</td>
                                            <td>{{ $exam->created_at->format('d M, Y') }}</td>
                                            <td>{{$exam->start_date}}</td>
                                            <td>{{$exam->end_date}}</td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{route('exam.rule.create', ['exam_id' => $exam->id])}}" class="btn btn-sm btn-outline-success">
                                                        <i class="bi bi-plus"></i> Add Rule
                                                    </a>
                                                    <a href="{{route('exam.rule.show', ['exam_id' => $exam->id])}}" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-eye"></i> View Rule
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @elseif(Auth::user()->role == "teacher")
                                        @foreach ($teacher_courses as $teacher_course)
                                            @if ($exam->course->id == $teacher_course->course_id)
                                                <tr>
                                                    <td>{{$exam->exam_name}}</td>
                                                    <td>{{$exam->course->course_name}}</td>
                                                    <td>{{ $exam->created_at->format('d M, Y') }}</td>
                                                    <td>{{$exam->start_date}}</td>
                                                    <td>{{$exam->end_date}}</td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <a href="{{route('exam.rule.create', ['exam_id' => $exam->id])}}" class="btn btn-sm btn-outline-success">
                                                                <i class="bi bi-plus"></i> Add Rule
                                                            </a>
                                                            <a href="{{route('exam.rule.show', ['exam_id' => $exam->id])}}" class="btn btn-sm btn-outline-primary">
                                                                <i class="bi bi-eye"></i> View Rule
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
