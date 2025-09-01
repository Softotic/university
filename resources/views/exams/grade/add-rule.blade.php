@extends('layouts.app')

@push('styles')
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
    /* Header Bar */
    .page-header {
        background: #000;
        color: #fff;
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 25px;
    }
    .page-header h1 {
        margin: 0;
        font-size: 1.8rem;
        font-weight: bold;
    }
    .page-header i {
        color: #f8b739;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-xs-11 col-sm-11 col-md-11 col-lg-10 col-xl-10 col-xxl-10">
        <div class="row pt-2">
            <div class="col ps-4">

                <!-- Header -->
                <div class="fw-bold display-6 text-primary mb-0 text-center">
                    <h1><i class="bi bi-file-plus"></i> Add Grading Rule</h1>
                </div>

                @include('session-messages')

                <!-- Form Card -->
                <div class="form-card p-4 border shadow-sm">
                    <form action="{{route('exam.grade.system.rule.store')}}" method="POST">
                        @csrf
                        <input type="hidden" name="grading_system_id" value="{{$grading_system_id}}">
                        <input type="hidden" name="session_id" value="{{$current_school_session_id}}">

                        <div class="row">
                            <!-- Point -->
                            <div class="col-md-6 mb-3">
                                <label for="inputPoint" class="form-label">
                                    Point <sup><i class="bi bi-asterisk" style="color:#f8b739;"></i></sup>
                                </label>
                                <input type="number" step="0.01" name="point" class="form-control" id="inputPoint" placeholder="3.5, 4.0, ..." required>
                            </div>

                            <!-- Grade -->
                            <div class="col-md-6 mb-3">
                                <label for="inputGrade" class="form-label">
                                    Grade <sup><i class="bi bi-asterisk" style="color:#f8b739;"></i></sup>
                                </label>
                                <input type="text" name="grade" class="form-control" id="inputGrade" placeholder="A+, A-, ..." required>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Starts -->
                            <div class="col-md-6 mb-3">
                                <label for="inputStarts" class="form-label">
                                    Starts <sup><i class="bi bi-asterisk" style="color:#f8b739;"></i></sup>
                                </label>
                                <input type="number" step="0.01" name="start_at" class="form-control" id="inputStarts" placeholder="90, 85, ..." required>
                            </div>

                            <!-- Ends -->
                            <div class="col-md-6 mb-3">
                                <label for="inputEnds" class="form-label">
                                    Ends <sup><i class="bi bi-asterisk" style="color:#f8b739;"></i></sup>
                                </label>
                                <input type="number" step="0.01" name="end_at" class="form-control" id="inputEnds" placeholder="100, 89, ..." required>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-submit">
                                <i class="bi bi-plus-circle"></i> Add Rule
                            </button>
                        </div>
                    </form>
                </div>
                <!-- End Form Card -->

            </div>
        </div>
    </div>
</div>
@endsection
