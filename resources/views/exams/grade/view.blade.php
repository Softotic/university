@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">

<style>
    /* Table Styling */
    .table thead th {
        background-color: #000;   /* Black header */
        color: #fff;              /* White text */
        text-align: center;
        vertical-align: middle;
        border: 1px solid #444;
    }

    .table tbody td {
        vertical-align: middle;
    }

    .table-hover tbody tr:hover {
        background-color: #f8f9fa; /* Softer hover */
    }

    /* Card container */
    .table-wrapper {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    /* Buttons */
    .btn-group .btn {
        border-radius: 20px;
        transition: 0.3s ease-in-out;
    }

    .btn-outline-success:hover {
        background-color: #28a745;
        color: #fff;
    }
    .btn-outline-primary:hover {
        background-color: #0d6efd;
        color: #fff;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-start">
    <div class="col-xs-11 col-sm-11 col-md-11 col-lg-10 col-xl-10 col-xxl-10">
        <div class="row pt-2">
            <div class="col ps-4">

                <!-- Page Title -->
                
                <h1 class="fw-bold display-6 text-primary mb-0 text-center">
                    <i class="bi bi-file-text"></i> View Grading Systems
                </h1>
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">View Grading Systems</li>
                    </ol>
                </nav>

                <!-- Table Card -->
                <div class="table-wrapper mt-3">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead>
                            <tr>
                                <th scope="col">System Name</th>
                                <th scope="col">Class</th>
                                <th scope="col">Semester</th>
                                <th scope="col">Created At</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @isset($gradingSystems)
                                @foreach ($gradingSystems as $gradingSystem)
                                <tr>
                                    <td>{{$gradingSystem->system_name}}</td>
                                    <td>{{$gradingSystem->schoolClass->class_name}}</td>
                                    <td>{{$gradingSystem->semester->semester_name}}</td>
                                    <td>{{ $gradingSystem->created_at->format('d M, Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{route('exam.grade.system.rule.create', ['grading_system_id' => $gradingSystem->id])}}" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-plus"></i> Add Rule
                                            </a>
                                            <a href="{{route('exam.grade.system.rule.show', ['grading_system_id' => $gradingSystem->id])}}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i> View Rules
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            @endisset
                        </tbody>
                    </table>
                </div>
                <!-- End Table Card -->

            </div>
        </div>
    </div>
</div>
@endsection
