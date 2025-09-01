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
            <i class="bi bi-cloud-sun me-2"></i> Give Final Marks
        </h1>

        <!-- Messages -->
        @include('session-messages')

        <!-- Class/Course Info -->
        <div class="mb-3">
            <h5><i class="bi bi-diagram-2-fill me-1"></i> Class: <span class="fw-semibold">{{ $class_name }}</span>, Section: <span class="fw-semibold">{{ $section_name }}</span></h5>
            <h5><i class="bi bi-compass me-1"></i> Course: <span class="fw-semibold">{{ $course_name }}</span></h5>
        </div>

        <!-- Final Marks Form -->
        <form action="{{ route('course.final.mark.submit.store') }}" method="POST">
            @csrf
            <input type="hidden" name="session_id" value="{{ $current_school_session_id }}">
            <input type="hidden" name="semester_id" value="{{ $semester_id }}">
            <input type="hidden" name="class_id" value="{{ $class_id }}">
            <input type="hidden" name="section_id" value="{{ $section_id }}">
            <input type="hidden" name="course_id" value="{{ $course_id }}">

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-pencil-square me-2 text-info"></i> Final Marks Entry
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle text-center mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">👤 Student Name</th>
                                    <th scope="col">🧮 Calculated Marks</th>
                                    <th scope="col">✅ Final Marks</th>
                                    <th scope="col">📝 Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                @isset($students_with_marks)
                                    @foreach ($students_with_marks as $id => $studentMarks)
                                        @php $calculated_marks = 0; @endphp
                                        @foreach ($studentMarks as $mark)
                                            @php $calculated_marks += $mark->marks; @endphp
                                        @endforeach
                                        <tr>
                                            <td class="text-start">
                                                {{ $studentMarks[0]->student->first_name }} {{ $studentMarks[0]->student->last_name }}
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" class="form-control" name="calculated_mark[{{ $studentMarks[0]->student->id }}]" value="{{ $calculated_marks }}" readonly>
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" class="form-control" name="final_mark[{{ $studentMarks[0]->student->id }}]" required>
                                            </td>
                                            <td>
                                                <textarea class="form-control" rows="1" name="note[{{ $studentMarks[0]->student->id }}]" placeholder="e.g., Counted best 2 quizzes from 3..."></textarea>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4" class="text-muted py-3">
                                            <i class="bi bi-emoji-frown"></i> No student marks found.
                                        </td>
                                    </tr>
                                @endisset
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="text-end">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-check2-square me-1"></i> Save Final Marks
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
