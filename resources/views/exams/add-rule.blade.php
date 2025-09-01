
@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">

<style>
    .form-card {
        border-radius: 12px;
        background: #fff;
        transition: all 0.3s ease-in-out;
    }
    .form-card:hover {
        box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    .form-label {
        font-weight: 500;
        color: #333;
    }
    .btn-submit {
        border-radius: 25px;
        padding: 10px 24px;
        background-color: #f8b739;
        border: none;
        color: #fff;
        font-weight: 500;
        transition: 0.3s ease-in-out;
    }
    .btn-submit:hover {
        background-color: #e0a92e;
        color: #fff;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-xs-11 col-sm-11 col-md-11 col-lg-10 col-xl-10 col-xxl-10">
        <div class="row pt-2">
            <div class="col ps-4">

                <!-- Title -->
                <h1 class="fw-bold display-6 text-primary mb-4 text-center">
                    <i class="bi bi-file-plus"></i> Add Exam Rule
                </h1>
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb ">
                        <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{url()->previous()}}">Exams</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add Exam Rule</li>
                    </ol>
                </nav>
                <!-- Flash Messages -->
                @include('session-messages')

                <!-- Form Card -->
                <div class="form-card p-4 border shadow-sm">
                    <form action="{{route('exam.rule.store')}}" method="POST">
                        @csrf
                        <input type="hidden" name="exam_id" value="{{$exam_id}}">
                        <input type="hidden" name="session_id" value="{{$current_school_session_id}}">

                        <div class="row">
                            <!-- Total Marks -->
                            <div class="col-md-6 mb-3">
                                <label for="inputTotalMarks" class="form-label">
                                    Total Marks <sup><i class="bi bi-asterisk" style="color:#f8b739;"></i></sup>
                                </label>
                                <input type="number" class="form-control" id="inputTotalMarks"
                                       placeholder="e.g. 10, 100" name="total_marks" step="0.01" required>
                            </div>

                            <!-- Pass Marks -->
                            <div class="col-md-6 mb-3">
                                <label for="inputPassMarks" class="form-label">
                                    Pass Marks <sup><i class="bi bi-asterisk" style="color:#f8b739;"></i></sup>
                                </label>
                                <input type="number" class="form-control" id="inputPassMarks"
                                       placeholder="e.g. 5, 33" name="pass_marks" step="0.01" required>
                            </div>
                        </div>

                        <!-- Marks Distribution Note -->
                        <div class="mb-3">
                            <label for="inputMarksDistributionNote" class="form-label">
                                Marks Distribution Note <sup><i class="bi bi-asterisk" style="color:#f8b739;"></i></sup>
                            </label>
                            <textarea class="form-control" id="inputMarksDistributionNote" rows="3"
                                      placeholder="Written: 70, MCQ: 30" name="marks_distribution_note" required></textarea>
                        </div>

                        <!-- Submit -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-submit">
                                <i class="bi bi-plus-circle"></i> Add Exam Rule
                            </button>
                        </div>
                    </form>
                </div>
                <!-- End Form Card -->
            </div>
            </div>
        </div>
    </div>
</div>
@endsection
