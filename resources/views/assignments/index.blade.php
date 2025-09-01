@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- Page Header -->
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h1 class="fw-bold display-6 text-primary mb-0">
                    <i class="bi bi-journal-medical me-2"></i> Assignments
                </h1>
            </div>

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ url()->previous() }}">Courses</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Assignments</li>
                </ol>
            </nav>

            <!-- Assignments Table -->
            <div class="card border-0 shadow-sm rounded-4 mt-4">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-list-task me-2 text-success"></i> Assignment List
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">📄 Assignment Name</th>
                                    <th scope="col">📥 Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($assignments as $assignment)
                                    <tr>
                                        <td class="fw-semibold text-start">
                                            <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                                            {{ $assignment->assignment_name }}
                                        </td>
                                        <td>
                                            <a href="{{ asset('storage/' . $assignment->assignment_file_path) }}"
                                               role="button" class="btn btn-sm btn-outline-primary px-3 rounded-3 shadow-sm">
                                                <i class="bi bi-download"></i> Download
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-muted py-3">
                                            <i class="bi bi-emoji-frown"></i> No assignments available.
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
@endsection
