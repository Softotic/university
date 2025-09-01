@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-12">

            <!-- Page Header -->
            <h1 class="display-6 fw-bold mb-3 text-primary text-center">
                <i class="bi bi-megaphone me-2"></i> Create Notice
            </h1>


            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{route('home')}}">
                            <i class="bi bi-house-door me-1"></i> Home
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="bi bi-megaphone me-1"></i> Create Notice
                    </li>
                </ol>
            </nav>

            <!-- Main Card -->

                <div class="card-body">

                    <!-- Session Messages -->
                    @include('session-messages')

                    <!-- Form -->
                    <form action="{{route('notice.store')}}" method="POST" class="row g-4">
                        @csrf
                        <input type="hidden" name="session_id" value="{{$current_school_session_id}}">

                        <!-- Notice Editor -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Notice Content
                                <sup><i class="bi bi-asterisk text-danger small"></i></sup>
                            </label>
                            <div class="shadow-sm border rounded p-2 bg-light">
                                @include('components.ckeditor.editor', ['name' => 'notice'])
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="col-12 text-end mt-3">
                            <button type="submit" class="btn btn-primary px-4 py-2 shadow-sm rounded-3">
                                <i class="bi bi-check2-circle me-1"></i> Save Notice
                            </button>
                        </div>
                    </form>

                </div>
        </div>
    </div>

@endsection
