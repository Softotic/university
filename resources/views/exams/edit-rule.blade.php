@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
<style>
    .form-card {
        background-color: #fff;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease-in-out;
    }

    .form-card:hover {
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }

    .form-label {
        font-weight: 600;
        color: #333;
    }

    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }

    .btn-save {
        border-radius: 25px;
        padding: 8px 20px;
        font-weight: 600;
    }

    .required-icon {
        font-size: 0.7rem;
        vertical-align: top;
    }
</style>
@endpush

@section('content')

<div class="row justify-content-center">
    <div class="col-xs-11 col-sm-11 col-md-11 col-lg-10 col-xl-10 col-xxl-10">
        <div class="row pt-2">
            <div class="col ps-4">
            <h1 class="display-6 mb-3 text-primary text-center">
                <i class="bi bi-file-plus"></i> Edit Exam Rule
            </h1>

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ url()->previous() }}">Exam Rules</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Exam Rule</li>
                </ol>
            </nav>

            <!-- Flash Messages -->
            @include('session-messages')

            <!-- Form Card -->
            <div class="form-card">
                <form action="{{ route('exam.rule.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="exam_rule_id" value="{{ $exam_rule_id }}">

                    <!-- Total Marks -->
                    <div class="mb-3">
                        <label for="inputTotalMarks" class="form-label">
                            Total Marks <sup><i class="bi bi-asterisk text-danger required-icon"></i></sup>
                        </label>
                        <input type="number" class="form-control" id="inputTotalMarks" name="total_marks" value="{{ $exam_rule->total_marks }}" step="0.01" required>
                    </div>

                    <!-- Pass Marks -->
                    <div class="mb-3">
                        <label for="inputPassMarks" class="form-label">
                            Pass Marks <sup><i class="bi bi-asterisk text-danger required-icon"></i></sup>
                        </label>
                        <input type="number" class="form-control" id="inputPassMarks" name="pass_marks" value="{{ $exam_rule->pass_marks }}" step="0.01" required>
                    </div>

                    <!-- Marks Distribution Note -->
                    <div class="mb-3">
                        <label for="inputMarksDistributionNote" class="form-label">
                            Marks Distribution Note <sup><i class="bi bi-asterisk text-danger required-icon"></i></sup>
                        </label>
                        <textarea class="form-control" id="inputMarksDistributionNote" name="marks_distribution_note" rows="4" required>{{ $exam_rule->marks_distribution_note }}</textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-end">
                        <button type="submit" class="btn btn-outline-primary btn-save">
                            <i class="bi bi-check2-circle"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
            <!-- End Form Card -->
        </div>
    </div>
</div>
@endsection
