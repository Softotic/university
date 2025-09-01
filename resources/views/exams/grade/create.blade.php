@extends('layouts.app')

@push('styles')
<style>
    .form-card {
        border-radius: 16px;
        background: #ffffff;
        transition: all 0.3s ease-in-out;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .form-card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    }

    .form-label {
        font-weight: 600;
        color: #333;
    }

    .form-select,
    .form-control {
        border-radius: 8px;
        padding: 10px 12px;
        border: 1px solid #ccc;
        transition: border-color 0.2s ease;
    }

    .form-select:focus,
    .form-control:focus {
        border-color: #f8b739;
        box-shadow: 0 0 0 0.2rem rgba(248, 183, 57, 0.35);
    }

    /* Yellow Button */
    .btn-submit {
        border-radius: 25px;
        padding: 10px 24px;
        font-weight: 600;
        background: #f8b739;
        border: none;
        color: #fff;
        transition: 0.3s ease-in-out;
    }

    .btn-submit:hover {
        background: #e0a92e;
        color: #fff;
    }

    .required-icon {
        font-size: 0.7rem;
        vertical-align: top;
    }

    @media (max-width: 768px) {
        .form-card {
            padding: 2rem 1.5rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">

            <!-- Page Title -->
            <h1 class="fw-bold display-6 text-primary mb-4 text-center">
                <i class="bi bi-file-plus"></i> Create Grading System
            </h1>

            <!-- Flash Messages -->
            @include('session-messages')

            <!-- Form Card -->
            <div class="form-card p-4 border">
                <form action="{{ route('exam.grade.system.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="session_id" value="{{ $current_school_session_id }}">

                    <!-- Class Select -->
                    <div class="mb-3">
                        <label class="form-label">
                            Select Class <sup><i class="bi bi-asterisk text-danger required-icon"></i></sup>
                        </label>
                        <select class="form-select" name="class_id" required>
                            @isset($school_classes)
                                @foreach ($school_classes as $school_class)
                                    <option value="{{ $school_class->id }}">{{ $school_class->class_name }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>

                    <!-- Semester Select -->
                    <div class="mb-3">
                        <label class="form-label">
                            Select Semester <sup><i class="bi bi-asterisk text-danger required-icon"></i></sup>
                        </label>
                        <select class="form-select" name="semester_id" required>
                            @isset($semesters)
                                @foreach ($semesters as $semester)
                                    <option value="{{ $semester->id }}"
                                        {{ ($semester->id === request()->query('semester_id')) ? 'selected' : '' }}>
                                        {{ $semester->semester_name }}
                                    </option>
                                @endforeach
                            @endisset
                        </select>
                    </div>

                    <!-- Grading System Name -->
                    <div class="mb-3">
                        <label class="form-label">
                            Grading System Name <sup><i class="bi bi-asterisk text-danger required-icon"></i></sup>
                        </label>
                        <input type="text" class="form-control" name="system_name" placeholder="e.g., Term 1 Grade Scale" required>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-submit">
                            <i class="bi bi-check2-circle"></i> Create
                        </button>
                    </div>
                </form>
            </div>
            <!-- End Form Card -->

        </div>
    </div>
</div>
@endsection
