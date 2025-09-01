@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
    <div class="row justify-content-start">
        <div class="col-xs-11 col-sm-11 col-md-11 col-lg-10 col-xl-10 col-xxl-10">
            <div class="row pt-2">
                <div class="col ps-4">
                     <h1 class="fw-bold display-6 text-primary mb-0 text-center">
                            <i class="bi bi-person-lines-fill me-2"></i> Teacher List
                        </h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Teacher List</li>
                        </ol>
                    </nav>

                    <div class="mb-4 p-3 bg-white border rounded shadow-sm table-responsive">
                        <table class="table table-striped table-hover table-bordered align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">Photo</th>
                                    <th scope="col">First Name</th>
                                    <th scope="col">Last Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Phone</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($teachers as $teacher)
                                <tr>
                                    <td>
                                        @if (isset($teacher->photo))
                                            <img src="{{ asset('/storage'.$teacher->photo) }}" class="rounded-circle border" alt="Profile picture" height="40" width="40">
                                        @else
                                            <i class="bi bi-person-circle fs-3 text-secondary"></i>
                                        @endif
                                    </td>
                                    <td class="fw-medium">{{ $teacher->first_name }}</td>
                                    <td class="fw-medium">{{ $teacher->last_name }}</td>
                                    <td>{{ $teacher->email }}</td>
                                    <td>{{ $teacher->phone }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ url('teachers/view/profile/'.$teacher->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i> Profile
                                            </a>
                                            @can('edit users')
                                            <a href="{{ route('teacher.edit.show', ['id' => $teacher->id]) }}" class="btn btn-sm btn-outline-warning">
                                                <i class="bi bi-pen"></i> Edit
                                            </a>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if($teachers->isEmpty())
                            <div class="text-center text-muted py-3">
                                No teachers found.
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
