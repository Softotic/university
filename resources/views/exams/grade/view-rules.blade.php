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
                        <i class="bi bi-file-text"></i> View Grading Systems
                    </h1>
                       
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Grading Rule</li>
                        </ol>
                    </nav>

                    @include('session-messages')

                    <div class="mb-4 p-3 bg-white border rounded shadow-sm">
                        <table class="table table-striped table-hover table-bordered align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">System Name</th>
                                    <th scope="col">Points</th>
                                    <th scope="col">Grade</th>
                                    <th scope="col">Starts At</th>
                                    <th scope="col">Ends At</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @isset($gradeRules)
                                    @forelse ($gradeRules as $gradeRule)
                                    <tr>
                                        <td>{{ $gradeRule->gradingSystem->system_name }}</td>
                                        <td>{{ $gradeRule->point }}</td>
                                        <td>{{ $gradeRule->grade }}</td>
                                        <td>{{ $gradeRule->start_at }}</td>
                                        <td>{{ $gradeRule->end_at }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('exam.grade.system.rule.delete') }}"
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="event.preventDefault();
                                                   document.getElementById('delete-form-{{ $gradeRule->id }}').submit();">
                                                    <i class="bi bi-trash2"></i> Delete
                                                </a>
                                                <form id="delete-form-{{ $gradeRule->id }}"
                                                      action="{{ route('exam.grade.system.rule.delete') }}"
                                                      method="POST" class="d-none">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{ $gradeRule->id }}">
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No grading rules found.</td>
                                    </tr>
                                    @endforelse
                                @endisset
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
