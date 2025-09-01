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
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h1 class="fw-bold display-6 text-primary mb-0">
                    <i class="bi bi-calendar2-week me-2"></i> Take Attendance
                </h1>
            </div>

            <!-- Session Messages -->
            @include('session-messages')

            <!-- Class / Course Info -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <h4 class="fw-semibold text-dark mb-2">
                        <i class="bi bi-compass me-2"></i>
                        Class <span class="text-primary">{{ request()->query('class_name') }}</span>
                        @if ($academic_setting->attendance_type == 'course')
                            <span class="ms-3">📘 Course: <span class="text-success">{{ request()->query('course_name') }}</span></span>
                        @else
                            <span class="ms-3">🧑‍🤝‍🧑 Section: <span class="text-success">{{ request()->query('section_name') }}</span></span>
                        @endif
                    </h4>
                    <p class="text-muted mb-0">
                        📅 Current Date & Time: <strong>{{ date('Y-m-d H:i:s') }}</strong>
                    </p>
                </div>
            </div>

            <!-- Attendance Form -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <form action="{{ route('attendances.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="session_id" value="{{ $current_school_session_id }}">
                        <input type="hidden" name="class_id" value="{{ request()->query('class_id') }}">

                        @if ($academic_setting->attendance_type == 'course')
                            <input type="hidden" name="course_id" value="{{ request()->query('course_id') }}">
                            <input type="hidden" name="section_id" value="0">
                        @else
                            <input type="hidden" name="course_id" value="0">
                            <input type="hidden" name="section_id" value="{{ request()->query('section_id') }}">
                        @endif

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered align-middle text-center">
                                <thead class="table-dark">
                                    <tr>
                                        <th scope="col"># ID Card</th>
                                        <th scope="col">Student Name</th>
                                        <th scope="col">Present</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($student_list as $student)
                                        <input type="hidden" name="student_ids[]" value="{{ $student->student_id }}">
                                        <tr>
                                            <td class="fw-semibold">{{ $student->id_card_number }}</td>
                                            <td>{{ $student->student->first_name }} {{ $student->student->last_name }}</td>
                                            <td>
                                                <div class="form-check d-flex justify-content-center">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="status[{{ $student->student_id }}]" checked>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">
                                                <i class="bi bi-emoji-frown"></i> No students found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if(count($student_list) > 0 && $attendance_count < 1)
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                                    <i class="bi bi-check2-circle me-1"></i> Submit Attendance
                                </button>
                            </div>
                        @endif
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
