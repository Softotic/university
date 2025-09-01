@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- Header -->
            <h1 class="display-6 fw-bold mb-3 text-primary text-center">
                <i class="bi bi-sort-numeric-up-alt text-primary"></i> Promote Class Section
            </h1>

            <!-- Filter Card -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body">
                    <h6 class="mb-3 text-secondary"><i class="bi bi-funnel"></i> Filter list by:</h6>
                    <form action="{{route('promotions.index')}}" method="GET" class="row g-2">
                        <div class="col-md-10">
                            <select class="form-select" name="class_id" required>
                                @isset($previousSessionClasses)
                                    <option selected disabled>Please select a class</option>
                                    @foreach ($previousSessionClasses as $school_class)
                                        <option value="{{$school_class->schoolClass->id}}">
                                            {{$school_class->schoolClass->class_name}}
                                        </option>
                                    @endforeach
                                @endisset
                            </select>
                        </div>
                        <div class="col-md-auto">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-arrow-counterclockwise"></i> Load List
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table Card -->
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-0">
                    <table class="table table-hover table-striped mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">Section Name</th>
                                <th scope="col">Promotion Status</th>
                                <th scope="col" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @isset($previousSessionSections)
                                @foreach ($previousSessionSections as $previousSessionSection)
                                    <tr>
                                        <td>{{$previousSessionSection->section->section_name}}</td>
                                        <td>
                                            @if ($currentSessionSectionsCounts > 0)
                                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> Promoted</span>
                                            @else
                                                <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle"></i> Not Promoted</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($currentSessionSectionsCounts > 0)
                                                <span class="text-muted">No action needed</span>
                                            @else
                                                <a href="{{route('promotions.create', [
                                                        'previousSessionId' => $previousSessionId,
                                                        'previous_section_id' => $previousSessionSection->section->id,
                                                        'previous_class_id' => $class_id
                                                    ])}}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-sort-numeric-up-alt"></i> Promote
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox"></i> No sections found.
                                    </td>
                                </tr>
                            @endisset
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
