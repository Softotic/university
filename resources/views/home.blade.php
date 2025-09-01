@extends('layouts.app')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endpush

@section('content')
<div class="container">
    <div class="row justify-content-start">
        <div class="col-lg-12">
            <div class="row pt-0">
                <div class="col">
                    <h1 class="display-6 fw-bold mb-3 text-warning text-center">
                        <i class="bi bi-bank me-2"></i> University Dashboard
                    </h1>

                    <!-- KPI Section -->
                    <div class="container py-0">
                        <div class="row g-3 text-white">
                            <!-- Students -->
                            <div class="col-md-4">
                                <a href="{{ route('student.list.show') }}" class="text-decoration-none">
                                    <div class="card dashboard-card student text-white text-center">
                                        <i class="bi bi-people-fill card-icon"></i>
                                        <h4 class="counter" data-target="{{ $studentCount }}">0</h4>
                                        <small>Students</small>
                                    </div>
                                </a>
                            </div>

                            <!-- Teachers -->
                            <div class="col-md-4">
                                <a href="{{ route('teacher.list.show') }}" class="text-decoration-none">
                                    <div class="card dashboard-card teacher text-white text-center">
                                        <i class="bi bi-person-workspace card-icon"></i>
                                        <h4 class="counter" data-target="{{ $teacherCount }}">0</h4>
                                        <small>Teachers</small>
                                    </div>
                                </a>
                            </div>

                            <!-- Classes -->
                            <div class="col-md-4">
                                <a href="{{ url('classes') }}" class="text-decoration-none">
                                    <div class="card dashboard-card text-white classes text-center">
                                        <i class="bi bi-diagram-3-fill card-icon"></i>
                                        <h4 class="counter" data-target="{{ $classCount }}">0</h4>
                                        <small>Classes</small>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Gender Distribution -->
                    @if($studentCount > 0)
                        @php
                            $maleStudentPercentage = round(($maleStudentsBySession / $studentCount) * 100, 2);
                            $femaleStudentPercentage = 100 - $maleStudentPercentage;
                        @endphp

                        <div class="container mt-3">
                            <div class="card shadow-lg border-0 rounded-4 p-3">
                                <h4 class="fw-bold text-center mb-3">👨‍🎓👩‍🎓 Student Gender Distribution</h4>
                                <div class="d-flex align-items-center justify-content-center gap-4">
                                    <!-- Chart -->
                                    <div>
                                        <canvas id="genderPieChart" width="120" height="120"></canvas>
                                    </div>

                                    <!-- Labels -->
                                    <div>
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge bg-success rounded-pill px-3 py-2 me-2">Male</span>
                                            <span class="fw-bold">{{ $maleStudentPercentage }}%</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-danger rounded-pill px-3 py-2 me-2">Female</span>
                                            <span class="fw-bold">{{ $femaleStudentPercentage }}%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Events & Notices -->
                    <div class="row mt-2 g-2">
                        <div class="col-lg-6">
                            <div class="card border-0 shadow rounded-4 h-100">
                                <div class="card-header bg-primary text-white fw-bold rounded-top-4 py-2">
                                    <i class="bi bi-calendar-event me-1"></i> University Events
                                </div>
                                <div class="card-body">
                                    @include('components.events.event-calendar', ['editable' => 'false', 'selectable' => 'false'])
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="card border-0 shadow rounded-4 h-100">
                                <div class="card-header bg-secondary text-white d-flex justify-content-between fw-bold rounded-top-4 py-2">
                                    <span><i class="bi bi-megaphone me-2"></i> Latest Notices</span>
                                    {{ $notices->links() }}
                                </div>
                                <div class="card-body p-0 bg-light">
                                    @isset($notices)
                                        <div class="accordion accordion-flush" id="noticeAccordion">
                                            @foreach ($notices as $notice)
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header" id="flush-heading{{ $notice->id }}">
                                                        <button class="accordion-button collapsed fw-bold py-2" type="button"
                                                            data-bs-toggle="collapse" data-bs-target="#flush-collapse{{ $notice->id }}"
                                                            aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                                            aria-controls="flush-collapse{{ $notice->id }}">
                                                            📅 {{ $notice->created_at->format('d M, Y h:i A') }}
                                                        </button>
                                                    </h2>
                                                    <div id="flush-collapse{{ $notice->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                                        aria-labelledby="flush-heading{{ $notice->id }}" data-bs-parent="#noticeAccordion">
                                                        <div class="accordion-body small">{!! Purify::clean($notice->notice) !!}</div>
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
                    </div> <!-- End Events and Notices -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Counter Animation -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    // KPI Counter Animation
    const counters = document.querySelectorAll(".counter");
    counters.forEach(counter => {
      const updateCount = () => {
        const target = +counter.getAttribute("data-target");
        const current = +counter.innerText;
        const increment = Math.ceil(target / 100);
        if (current < target) {
          counter.innerText = current + increment;
          setTimeout(updateCount, 30);
        } else {
          counter.innerText = target;
        }
      };
      updateCount();
    });

    // Gender Pie Chart
    @if($studentCount > 0)
    const ctx = document.getElementById('genderPieChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Male', 'Female'],
            datasets: [{
                data: [{{ $maleStudentPercentage }}, {{ $femaleStudentPercentage }}],
                backgroundColor: ['#198754', '#dc3545'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed + '%';
                        }
                    }
                }
            }
        }
    });
    @endif
  });
</script>
@endsection
