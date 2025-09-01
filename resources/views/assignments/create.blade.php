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
                    <i class="bi bi-file-post me-2"></i> Create Assignment
                </h1>
            </div>

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ url()->previous() }}">My Courses</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Create Assignment</li>
                </ol>
            </nav>

            <!-- Flash / Session Messages -->
            @include('session-messages')

            <!-- Assignment Form -->
            <div class="card border-0 shadow-sm rounded-4 mt-4">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-pencil-square text-success me-2"></i> Assignment Details
                </div>
                <div class="card-body">
                    <form action="{{ route('assignment.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <!-- Hidden IDs -->
                        <input type="hidden" name="session_id" value="{{ $current_school_session_id }}">
                        <input type="hidden" name="class_id" value="{{ request()->query('class_id') }}">
                        <input type="hidden" name="semester_id" value="{{ request()->query('semester_id') }}">
                        <input type="hidden" name="course_id" value="{{ request()->query('course_id') }}">
                        <input type="hidden" name="section_id" value="{{ request()->query('section_id') }}">

                        <!-- Assignment Name -->
                        <div class="mb-3">
                            <label for="assignment-name" class="form-label fw-semibold">
                                <i class="bi bi-card-text me-1"></i> Assignment Name
                            </label>
                            <input type="text" class="form-control form-control-lg rounded-3"
                                   id="assignment-name" name="assignment_name"
                                   placeholder="Enter assignment title" required>
                        </div>

                        <!-- Assignment File -->
                        <div class="mb-3">
                            <label for="assignment-file" class="form-label fw-semibold">
                                <i class="bi bi-paperclip me-1"></i> Upload File
                            </label>
                            <input type="file" name="file" class="form-control rounded-3"
                                   id="assignment-file"
                                   accept=".jpg,.jpeg,.bmp,.png,.gif,.doc,.docx,.csv,.rtf,.xlsx,.xls,.txt,.pdf,.zip" required>
                            <small class="text-muted">Accepted formats: images, Word, Excel, PDF, ZIP</small>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary px-4 rounded-3 shadow-sm">
                                <i class="bi bi-check2-circle"></i> Create Assignment
                            </button>
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4 rounded-3">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
