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
                    <h1 class="fw-bold display-6 text-primary mb-3 text-center">
                        <i class="bi bi-file-text"></i> Exam Rules
                    </h1>
                    

                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{url()->previous()}}">Exams</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Exam Rules</li>
                        </ol>
                    </nav>

                    <div class="mb-4 p-3 bg-white border rounded shadow-sm">
                        <table class="table table-striped table-hover table-bordered align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">Total Marks</th>
                                    <th scope="col">Pass Marks</th>
                                    <th scope="col">Marks Distribution Note</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($exam_rules as $exam_rule)
                                <tr>
                                    <td class="fw-medium">{{ $exam_rule->total_marks }}</td>
                                    <td class="fw-medium">{{ $exam_rule->pass_marks }}</td>
                                    <td>{{ $exam_rule->marks_distribution_note }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{route('exam.rule.edit', ['exam_rule_id' => $exam_rule->id])}}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pen"></i> Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No exam rules found.</td>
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
