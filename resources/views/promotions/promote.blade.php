@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-11">

            <!-- Header -->
            <h1 class="display-6 fw-bold mb-3 text-primary text-center">
                <i class="bi bi-person-lines-fill me-2"></i> Promote Students
            </h1>

            <!-- Warning Card -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body">
                    <div class="alert alert-warning border-start border-4 border-danger rounded-3 mb-0">
                        <i class="bi bi-exclamation-diamond-fill me-2"></i>
                        <strong>Important:</strong> Students must be promoted only once to a new semester.
                        Admin usually creates a new Session once academic activity ends for the current Session.
                    </div>
                </div>
            </div>

            <!-- Students Table -->
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-0">
                    <form action="{{ route('promotions.store') }}" method="POST">
                        @csrf

                        {{-- Hidden fields for class_id and section_id --}}
                        <input type="hidden" name="class_id" value="{{ $schoolClass->id }}">
                        <input type="hidden" name="section_id" value="{{ $section->id }}">

                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0 align-middle text-center">
                                <thead class="table-dark">
                                    <tr>
                                        <th scope="col">ID Card Number</th>
                                        <th scope="col">First Name</th>
                                        <th scope="col">Last Name</th>
                                        <th scope="col">Class</th>
                                        <th scope="col">Section</th>
                                        <th scope="col">Promoting To Semester</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @isset($students)
                                        @foreach ($students as $index => $student)
                                            <tr>
                                                <td>
                                                    <input type="text"
                                                        class="form-control form-control-sm text-center"
                                                        name="id_card_number[{{ $student->student->id }}]"
                                                        value="{{ $student->id_card_number }}">
                                                </td>
                                                <td>{{ $student->student->first_name }}</td>
                                                <td>{{ $student->student->last_name }}</td>
                                                <td>
                                                    <span class="badge bg-info text-dark px-3 py-2">
                                                        {{ $schoolClass->class_name }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary px-3 py-2">
                                                        {{ $section->section_name }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <select class="form-select form-select-sm"
                                                        name="semester_id[{{ $index }}]" required>
                                                        <option selected disabled>Choose Semester</option>
                                                        @foreach ($semesters as $semester)
                                                            <option value="{{ $semester->id }}">
                                                                {{ $semester->semester_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="bi bi-person-x fs-5 me-2"></i>
                                                No students found for this class & section.
                                            </td>
                                        </tr>
                                    @endisset
                                </tbody>
                            </table>
                        </div>

                        <!-- Footer -->
                        <div class="card-footer bg-light text-end">
                            <button type="submit" class="btn btn-success px-4 py-2 rounded-3 shadow-sm">
                                <i class="bi bi-arrow-up-circle me-2"></i> Promote Students
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
