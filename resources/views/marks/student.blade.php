@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">

        <!-- Page Header -->
        <h1 class="fw-bold display-6 text-center text-primary mb-3">
            <i class="bi bi-bar-chart-line-fill me-2"></i> Course Marks
        </h1>

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ url()->previous() }}">My Courses</a></li>
                <li class="breadcrumb-item active" aria-current="page">Course Marks</li>
            </ol>
        </nav>

        <!-- Course Title -->
        <div class="mb-4">
            <h5><i class="bi bi-book me-1"></i> Course: <span class="fw-semibold">{{ $course_name }}</span></h5>
        </div>

        <!-- Marks Table -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-list-check me-2 text-success"></i> Exam-wise Marks
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle text-center mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">📝 Exam Name</th>
                                <th scope="col">🎯 Marks Obtained</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($marks as $mark)
                                <tr>
                                    <td class="text-start">{{ $mark->exam->exam_name }}</td>
                                    <td>{{ $mark->marks }}</td>
                                </tr>
                            @endforeach
                            @if(count($marks) < 1)
                                <tr>
                                    <td colspan="2" class="text-muted py-3">
                                        <i class="bi bi-emoji-frown"></i> No marks available.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Final Marks Table -->
        @if(count($final_marks) > 0)
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-award me-2 text-warning"></i> Final Result
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle text-center mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">📊 Total Marks</th>
                                <th scope="col">⭐ Grade Points</th>
                                <th scope="col">🏅 Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($final_marks as $mark)
                                <tr>
                                    <td>{{ $mark->final_marks }}</td>
                                    <td>{{ $mark->getAttribute('point') }}</td>
                                    <td>{{ $mark->getAttribute('grade') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
