@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
<link rel="stylesheet" href="{{ asset('css/fullcalendar5.9.0.min.css') }}">
<script src="{{ asset('js/fullcalendar5.9.0.main.min.js') }}"></script>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- Page Header -->
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h1 class="fw-bold display-6 text-primary mb-0">
                    <i class="bi bi-calendar2-week-fill me-2"></i> View Attendance
                </h1>
            </div>



            <!-- Student Info -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <h4 class="fw-semibold mb-2">
                        <i class="bi bi-person-circle me-2"></i> Student:
                        <span class="text-success">{{ $student->first_name }} {{ $student->last_name }}</span>
                    </h4>
                    <p class="text-muted mb-0">
                        📅 Current Date & Time: <strong>{{ date('Y-m-d H:i:s') }}</strong>
                    </p>
                </div>
            </div>

            <!-- Calendar -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-calendar-event text-success me-2"></i> Calendar Overview
                </div>
                <div class="card-body">
                    <div id="attendanceCalendar"></div>
                </div>
            </div>

            <!-- Attendance Table -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-list-check text-info me-2"></i> Attendance Details
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">Status</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Context</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($attendances as $attendance)
                                    <tr>
                                        <td>
                                            @if ($attendance->status == "on")
                                                <span class="badge bg-success px-3 py-2">✅ PRESENT</span>
                                            @else
                                                <span class="badge bg-danger px-3 py-2">❌ ABSENT</span>
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($attendance->created_at)->format('d M Y, h:i A') }}</td>
                                        <td>
                                            {{ $attendance->section ? $attendance->section->section_name : $attendance->course->course_name }}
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

@php
$events = [];
if(count($attendances) > 0){
    foreach ($attendances as $attendance){
        $events[] = [
            'title'=> $attendance->status == "on" ? "Present" : "Absent",
            'start' => $attendance->created_at,
            'color'=> $attendance->status == "on" ? 'green' : 'red'
        ];
    }
}
@endphp

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('attendanceCalendar');
    var attEvents = @json($events);

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 450,
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,listMonth'
        },
        events: attEvents,
    });
    calendar.render();
});
</script>
@endsection
