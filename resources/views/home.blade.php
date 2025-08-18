@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-start">
        <div class="col-12 col-lg-10">
            <div class="row pt-3">
                <div class="col px-4">

                    <!-- Hero Banner -->
                    <div class="bg-gradient-primary text-white p-5 rounded-4 mb-5 shadow-lg">
                        <h2 class="fw-bold">🎓 University Dashboard</h2>
                    </div>

                    <!-- KPI Section -->
                    <div class="row dashboard g-3"> <!-- reduced g-4 to g-3 for less space -->
                        <div class="col-md-4">
                            <a href="{{ route('student.list.show') }}" class="text-decoration-none">
                                <div class="card rounded-4 border-0 shadow-lg bg-primary text-white h-100 hover-shadow">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="fw-bold fs-5">
                                                <i class="bi bi-people-fill me-2 fs-3"></i> Students
                                            </div>
                                            <span class="badge bg-light text-dark rounded-pill fs-6">{{$studentCount}}</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('teacher.list.show') }}" class="text-decoration-none">
                                <div class="card rounded-4 border-0 shadow-lg bg-success text-white h-100 hover-shadow">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="fw-bold fs-5">
                                                <i class="bi bi-person-workspace me-2 fs-3"></i> Teachers
                                            </div>
                                            <span class="badge bg-light text-dark rounded-pill fs-6">{{$teacherCount}}</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ url('classes') }}" class="text-decoration-none">
                                <div class="card rounded-4 border-0 shadow-lg bg-warning text-dark h-100 hover-shadow">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="fw-bold fs-5">
                                                <i class="bi bi-diagram-3-fill me-2 fs-3"></i> Classes
                                            </div>
                                            <span class="badge bg-dark text-white rounded-pill fs-6">{{ $classCount }}</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>


                    <!-- Student Gender Percentage -->
                    @if($studentCount > 0)
                    <div class="mt-5">
                        <h5 class="fw-bold mb-3">👨‍🎓👩‍🎓 Student Gender Distribution</h5>
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge rounded-pill bg-primary me-2">Male</span>
                            <span class="badge rounded-pill bg-info text-dark">Female</span>
                        </div>
                        @php
                        $maleStudentPercentage = round(($maleStudentsBySession/$studentCount), 2) * 100;
                        $femaleStudentPercentage = 100 - $maleStudentPercentage;
                        @endphp
                        <div class="progress rounded-pill shadow-sm" style="height: 35px;">
                            <div class="progress-bar bg-primary fw-bold" role="progressbar"
                                style="width: {{$maleStudentPercentage}}%" aria-valuenow="{{$maleStudentPercentage}}" aria-valuemin="0" aria-valuemax="100">
                                {{$maleStudentPercentage}}% Male
                            </div>
                            <div class="progress-bar bg-info text-dark fw-bold" role="progressbar"
                                style="width: {{$femaleStudentPercentage}}%" aria-valuenow="{{$femaleStudentPercentage}}" aria-valuemin="0" aria-valuemax="100">
                                {{$femaleStudentPercentage}}% Female
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Events and Notices -->
                    <div class="row mt-5 g-4">
                        <!-- University Events -->
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-lg rounded-4 h-100">
                                <div class="card-header bg-primary text-white fw-bold rounded-top-4">
                                    <i class="bi bi-calendar-event me-2"></i> University Events
                                </div>
                                <div class="card-body bg-light">
                                    @include('components.events.event-calendar', ['editable' => 'false', 'selectable' => 'false'])
                                </div>
                            </div>
                        </div>

                        <!-- Latest Notices -->
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-lg rounded-4 h-100">
                                <div class="card-header bg-secondary text-white d-flex justify-content-between fw-bold rounded-top-4">
                                    <span><i class="bi bi-megaphone me-2"></i> Latest Notices</span>
                                    {{ $notices->links() }}
                                </div>
                                <div class="card-body p-0 bg-light">
                                    <div>
                                        @isset($notices)
                                        <div class="accordion accordion-flush" id="noticeAccordion">
                                            @foreach ($notices as $notice)
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="flush-heading{{$notice->id}}">
                                                    <button class="accordion-button collapsed fw-bold" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse{{$notice->id}}"
                                                        aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                                        aria-controls="flush-collapse{{$notice->id}}">
                                                        📅 Published at: {{$notice->created_at->format('d M, Y h:i A')}}
                                                    </button>
                                                </h2>
                                                <div id="flush-collapse{{$notice->id}}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" aria-labelledby="flush-heading{{$notice->id}}" data-bs-parent="#noticeAccordion">
                                                    <div class="accordion-body">{!! Purify::clean($notice->notice) !!}</div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                        @endisset
                                        @if(count($notices) < 1)
                                        <div class="p-3 text-center text-muted">No notices available</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection
