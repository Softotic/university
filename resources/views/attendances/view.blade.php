@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-12">

            <!-- Page Header -->
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h1 class="fw-bold display-6 text-primary mb-0">
                    <i class="bi bi-calendar2-week-fill me-2"></i> View Attendance
                </h1>
            </div>

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb ">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ url()->previous() }}">Courses</a></li>
                    <li class="breadcrumb-item active" aria-current="page">View Attendance</li>
                </ol>
            </nav>

            <!-- Course / Section Info -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    @if(request()->query('course_name'))
                        <h4 class="fw-semibold mb-2">
                            <i class="bi bi-compass me-2"></i> Course:
                            <span class="text-success">{{ request()->query('course_name') }}</span>
                        </h4>
                    @elseif(request()->query('section_name'))
                        <h4 class="fw-semibold mb-2">
                            <i class="bi bi-diagram-2 me-2"></i> Section:
                            <span class="text-success">{{ request()->query('section_name') }}</span>
                        </h4>
                    @endif
                    <p class="text-muted mb-0">
                        📅 Current Date & Time: <strong>{{ date('Y-m-d H:i:s') }}</strong>
                    </p>
                </div>
            </div>

            <!-- Attendance Table -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">Student Name</th>
                                    <th scope="col">Today's Status</th>
                                    <th scope="col">Total Attended</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($attendances as $attendance)
                                    @php
                                        $total_attended = \App\Models\Attendance::where('student_id', $attendance->student_id)
                                            ->where('session_id', $attendance->session_id)
                                            ->count();
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold">
                                            <i class="bi bi-person-circle text-secondary me-1"></i>
                                            {{ $attendance->student->first_name }} {{ $attendance->student->last_name }}
                                        </td>
                                        <td>
                                            @if ($attendance->status == "on")
                                                <span class="badge bg-success px-3 py-2">✅ PRESENT</span>
                                            @else
                                                <span class="badge bg-danger px-3 py-2">❌ ABSENT</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info text-dark px-3 py-2">
                                                {{ $total_attended }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-muted py-3">
                                            <i class="bi bi-emoji-frown"></i> No attendance records found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
