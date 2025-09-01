@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-11 col-xl-10">

            <!-- Page Title -->
            <div class="d-flex justify-content-center">
                <div class="d-flex align-items-center mb-4">
                    <div class="text-center">

                        <h1 class="h3 mb-0 fw-bold text-primary"> <i class="bi bi-calendar-event fs-3"></i> Event Manager</h1>
                        <small class="text-muted">Create, update and manage your university events</small>
                    </div>
                </div>
            </div>


            <!-- Calendar Card -->
            <div class="card border-0 shadow rounded-4">
                <div class="card-header bg-gradient-primary text-success fw-semibold rounded-top-4 py-3">
                    <i class="bi bi-calendar3 me-2"></i> University Event Calendar
                </div>
                <div class="card-body bg-light p-3">
                    @include('components.events.event-calendar', ['editable' => 'true', 'selectable' => 'true'])
                </div>
            </div>

        </div>
    </div>

@endsection
