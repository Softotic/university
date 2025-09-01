@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
        <div class="row justify-content-center">
            <div class="col-lg-12">

                <!-- Header -->
                <h1 class="display-6 fw-bold mb-3 text-primary text-center">
                    <i class="bi bi-calendar4-range me-2"></i> Section Routine
                </h1>

                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{route('home')}}">
                                Home
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{url()->previous()}}">
                                Classes
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            </i> Section Routine
                        </li>
                    </ol>
                </nav>

                @php
                    function getDayName($weekday) {
                        switch ($weekday) {
                            case 1: return "MONDAY";
                            case 2: return "TUESDAY";
                            case 3: return "WEDNESDAY";
                            case 4: return "THURSDAY";
                            case 5: return "FRIDAY";
                            case 6: return "SATURDAY";
                            case 7: return "SUNDAY";
                            default: return "Noday";
                        }
                    }
                @endphp

                <!-- Routine Table -->
                @if(count($routines) > 0)
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-body p-0">
                            <table class="table table-hover align-middle mb-0 text-center">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th class="py-3">Day</th>
                                        <th class="py-3">Courses</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($routines as $day => $courses)
                                        <tr>
                                            <td class="fw-bold text-primary">{{ getDayName($day) }}</td>
                                            <td>
                                                <div class="d-flex flex-wrap justify-content-center gap-3">
                                                    @php $courses = $courses->sortBy('start'); @endphp
                                                    @foreach($courses as $course)
                                                        <div class="p-3 bg-light rounded shadow-sm text-start" style="min-width: 200px;">
                                                            <div class="fw-bold text-dark">
                                                                <i class="bi bi-book-half me-1"></i> {{ $course->course->course_name }}
                                                            </div>
                                                            <div class="small text-muted">
                                                                <i class="bi bi-clock me-1"></i> {{ $course->start }} - {{ $course->end }}
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info d-flex align-items-center shadow-sm mt-3" role="alert">
                        <i class="bi bi-info-circle me-2"></i>
                        No routine found for this section.
                    </div>
                @endif

            </div>
        </div>

@endsection
