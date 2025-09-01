@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">

        <!-- Header -->
        <h1 class="fw-bold display-6 text-center text-primary mb-3">
            <i class="bi bi-pencil-square me-2"></i> Give Marks
        </h1>

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ url()->previous() }}">My Courses</a></li>
                <li class="breadcrumb-item active" aria-current="page">Give Marks</li>
            </ol>
        </nav>

        @include('session-messages')

        <!-- Alerts -->
        @if ($academic_setting['marks_submission_status'] == "on")
        <div class="alert alert-primary d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-diamond-fill me-2"></i> Marks Submission Window is open now.
        </div>
        @endif

        <div class="alert alert-info d-flex align-items-center" role="alert">
            <i class="bi bi-info-circle me-2"></i> Final Marks submission should be done only once per semester during the open window.
        </div>

        @if ($final_marks_submitted)
        <div class="alert alert-success d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle me-2"></i> Final marks have already been submitted.
        </div>
        @endif

        <!-- Class and Course Info -->
        <div class="mb-3">
            <h5><i class="bi bi-diagram-2-fill me-1"></i> Class: {{ request()->query('class_name') }}, Section: {{ request()->query('section_name') }}</h5>
            <h5><i class="bi bi-compass me-1"></i> Course: {{ request()->query('course_name') }}</h5>
        </div>

        @if (!$final_marks_submitted && count($exams) > 0 && $academic_setting['marks_submission_status'] == "on")
        <div class="mb-3">
            <a href="{{ route('course.final.mark.submit.show', [
                'class_id' => $class_id,
                'class_name' => request()->query('class_name'),
                'section_id' => $section_id,
                'section_name' => request()->query('section_name'),
                'course_id' => $course_id,
                'course_name' => request()->query('course_name'),
                'semester_id' => $semester_id,
            ]) }}" class="btn btn-success" onclick="return confirm('Are you sure you want to submit final marks?')">
                <i class="bi bi-check2-circle"></i> Submit Final Marks
            </a>
        </div>
        @endif

        <!-- Marks Form -->
        <form action="{{ route('course.mark.store') }}" method="POST">
            @csrf
            <input type="hidden" name="session_id" value="{{ $current_school_session_id }}">
            <input type="hidden" name="semester_id" value="{{ $semester_id }}">
            <input type="hidden" name="class_id" value="{{ $class_id }}">
            <input type="hidden" name="section_id" value="{{ $section_id }}">
            <input type="hidden" name="course_id" value="{{ $course_id }}">
            <input type="hidden" name="studentCount" value="{{ count($sectionStudents) }}">

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-table me-2"></i> Enter Marks
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">Student Name</th>
                                @foreach ($exams as $exam)
                                <th scope="col">
                                    <a href="{{ route('exam.rule.show', ['exam_id' => $exam->id]) }}" data-bs-toggle="tooltip" title="View {{ $exam->exam_name }} rules">
                                        {{ $exam->exam_name }}
                                    </a>
                                </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($students_with_marks) > 0)
                                @foreach ($students_with_marks as $id => $studentMarks)
                                    <tr>
                                        <td class="text-start">
                                            {{ $studentMarks[0]->student->first_name }} {{ $studentMarks[0]->student->last_name }}
                                        </td>
                                        @php $examIndex = 0; @endphp
                                        @foreach ($studentMarks as $mark)
                                            <td>
                                                <input type="number" step="0.01" class="form-control" name="student_mark[{{ $mark->student->id }}][{{ $exams[$examIndex]->id }}]" value="{{ $mark->marks }}">
                                            </td>
                                            @php $examIndex++; @endphp
                                        @endforeach

                                        @for ($i = $examIndex; $i < count($exams); $i++)
                                            <td>
                                                <input type="number" step="0.01" class="form-control" name="student_mark[{{ $studentMarks[0]->student->id }}][{{ $exams[$i]->id }}]">
                                            </td>
                                        @endfor
                                    </tr>
                                @endforeach
                            @else
                                @foreach ($sectionStudents as $student)
                                    <tr>
                                        <td class="text-start">{{ $student->student->first_name }} {{ $student->student->last_name }}</td>
                                        @foreach ($exams as $exam)
                                            <td>
                                                <input type="number" step="0.01" class="form-control" name="student_mark[{{ $student->student->id }}][{{ $exam->id }}]">
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Save Button / Notice -->
            @if(!$final_marks_submitted && count($exams) > 0)
            <div class="text-end">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-check2-square me-1"></i> Save Marks
                </button>
            </div>
            @else
                @if($final_marks_submitted)
                <div class="alert alert-success mt-3">
                    <i class="bi bi-stars me-2"></i> You have already submitted the final marks.
                </div>
                @else
                <div class="alert alert-warning mt-3">
                    <i class="bi bi-exclamation-diamond-fill me-2"></i> Please create exams before submitting marks.
                </div>
                @endif
            @endif
        </form>
    </div>
</div>

<!-- Tooltip Activation -->
<script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function (el) {
        return new bootstrap.Tooltip(el)
    });
</script>
@endsection
