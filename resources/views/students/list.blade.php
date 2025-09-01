@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('nav/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('nav/css/style.css') }}">
@endpush
@section('content')
        <div class="row justify-content-start">
            <div class="col-lg-12">
                <div class="row pt-2">
                    <div class="col ps-4">
                        <h1 class="fw-bold display-6 text-primary text-center mb-0">
                            <i class="bi bi-person-lines-fill me-2"></i> Student List
                        </h1>

                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Student List</li>
                            </ol>
                        </nav>

                        @include('session-messages')

                        <h6>Filter list by:</h6>
                        <div class="mb-4 mt-4">
                            <form class="row" action="{{ route('student.list.show') }}" method="GET">
                                <div class="col">
                                    <select onchange="getSections(this);" class="form-select" aria-label="Class" name="class_id" required>
                                        @isset($school_classes)
                                            <option selected disabled>Please select a class</option>
                                            @foreach ($school_classes as $school_class)
                                                <option value="{{ $school_class->id }}" {{ ($school_class->id == request()->query('class_id')) ? 'selected' : '' }}>
                                                    {{ $school_class->class_name }}
                                                </option>
                                            @endforeach
                                        @endisset
                                    </select>
                                </div>
                                <div class="col">
                                    <select class="form-select" id="section-select" aria-label="Section" name="section_id" required>
                                        <option value="{{ request()->query('section_id') }}">{{ request()->query('section_name') }}</option>
                                    </select>
                                </div>
                                <div class="col">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-arrow-counterclockwise"></i> Load List
                                    </button>
                                </div>
                            </form>

                            @if($studentList->isNotEmpty())
                                <p class="mt-3"><b>Section:</b> {{ $studentList->first()->section->section_name }}</p>
                            @endif

                            {{-- ✅ Responsive wrapper for table --}}
                            <div class="bg-white border rounded shadow-sm p-3 mt-4 table-responsive">
                                <table class="table table-striped table-hover table-bordered align-middle text-center">
                                    <thead class="table-dark">
                                        <tr>
                                            <th scope="col">ID Card Number</th>
                                            <th scope="col">Photo</th>
                                            <th scope="col">First Name</th>
                                            <th scope="col">Last Name</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Phone</th>
                                            <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($studentList as $student)
                                        <tr>
                                            <th scope="row">{{ $student->id_card_number }}</th>
                                            <td>
                                                @if (isset($student->student->photo))
                                                    <img src="{{ asset('/storage'.$student->student->photo) }}" class="rounded-circle border" alt="Profile picture" height="40" width="40">
                                                @else
                                                    <i class="bi bi-person-circle fs-3 text-secondary"></i>
                                                @endif
                                            </td>
                                            <td class="fw-medium">{{ $student->student->first_name }}</td>
                                            <td class="fw-medium">{{ $student->student->last_name }}</td>
                                            <td>{{ $student->student->email }}</td>
                                            <td>{{ $student->student->phone }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('student.attendance.show', ['id' => $student->student->id]) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-eye"></i> Attendance
                                                    </a>
                                                    <a href="{{ url('students/view/profile/'.$student->student->id) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-eye"></i> Profile
                                                    </a>
                                                    @can('edit users')
                                                    <a href="{{ route('student.edit.show', ['id' => $student->student->id]) }}" class="btn btn-sm btn-outline-warning">
                                                        <i class="bi bi-pen"></i> Edit
                                                    </a>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-3">No students found.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


<script>
    function getSections(obj) {
        var class_id = obj.value;
        var url = "{{ route('get.sections.courses.by.classId') }}?class_id=" + class_id;

        fetch(url)
        .then(resp => resp.json())
        .then(function(data) {
            var sectionSelect = document.getElementById('section-select');
            sectionSelect.options.length = 0;
            data.sections.unshift({id: 0, section_name: 'Please select a section'});
            data.sections.forEach(function(section, key) {
                sectionSelect[key] = new Option(section.section_name, section.id);
            });
        })
        .catch(function(error) {
            console.log(error);
        });
    }
</script>
@endsection
