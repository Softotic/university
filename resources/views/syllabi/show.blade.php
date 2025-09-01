@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
<div class="container">
    <div class="row justify-content-start">

        <div class="col-xs-11 col-sm-11 col-md-11 col-lg-10 col-xl-10 col-xxl-10">
            <div class="row pt-2">
                <div class="col ps-4">

                    <h1 class="fw-bold display-6 text-primary mb-0 text-center">
                            <i class="bi bi-journal-medical me-2"></i> Syllabus
                        </h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ url()->previous() }}">Courses</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Syllabus</li>
                        </ol>
                    </nav>

                    <div class="mb-4 mt-4">
                        <div class="p-3 mt-3 bg-white border rounded shadow-sm">
                            <table class="table table-striped table-hover table-bordered align-middle text-center">
                                <thead class="table-dark">
                                    <tr>
                                        <th scope="col">Syllabus Name</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($syllabi as $syllabus)
                                    <tr>
                                        <td class="fw-medium">{{ $syllabus->syllabus_name }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ asset('storage/'.$syllabus->syllabus_file_path) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                                    <i class="bi bi-download"></i> Download
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            @if($syllabi->isEmpty())
                                <div class="text-center text-muted py-3">
                                    No syllabus files found.
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
