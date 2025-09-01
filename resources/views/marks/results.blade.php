@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">

        <!-- Page Header -->
        <h1 class="fw-bold display-6 text-center text-primary mb-4">
            <i class="bi bi-bar-chart-fill me-2"></i> View Results
        </h1>

        <!-- Filter Form -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-funnel-fill text-secondary me-2"></i> Filter List By
            </div>
            <div class="card-body">
                <form action="{{ route('course.mark.list.show') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md">
                            <select class="form-select" name="semester_id" required>
                                <option disabled selected>Select Semester</option>
                                @isset($semesters)
                                    @foreach ($semesters as $semester)
                                        <option value="{{ $semester->id }}">{{ $semester->semester_name }}</option>
                                    @endforeach
                                @endisset
                            </select>
                        </div>
                        <div class="col-md">
                            <select onchange="getSectionsAndCourses(this);" class="form-select" name="class_id" required>
                                <option disabled selected>Select Class</option>
                                @isset($classes)
                                    @foreach ($classes as $school_class)
                                        <option value="{{ $school_class->id }}">{{ $school_class->class_name }}</option>
                                    @endforeach
                                @endisset
                            </select>
                        </div>
                        <div class="col-md">
                            <select class="form-select" id="section-select" name="section_id" required>
                                <option disabled selected>Select Section</option>
                            </select>
                        </div>
                        <div class="col-md">
                            <select class="form-select" id="course-select" name="course_id" required>
                                <option disabled selected>Select Course</option>
                            </select>
                        </div>
                        <div class="col-md-auto">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bi bi-arrow-clockwise me-1"></i> Load List
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results Table -->
        @isset($marks)
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-award-fill me-2 text-success"></i> Student Results
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle text-center mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">📸 Photo</th>
                                <th scope="col">👤 Student Name</th>
                                <th scope="col">🧮 Total Marks</th>
                                <th scope="col">⭐ Grade Points</th>
                                <th scope="col">🏅 Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($marks as $mark)
                               <tr>
                                    <td><i class="bi bi-person-square"></i></td>
                                    <td>{{ $mark->student->first_name }} {{ $mark->student->last_name }}</td>
                                    <td>{{ $mark->calculated_marks }}</td>
                                    <td>{{ $mark->point }}</td>
                                    <td>{{ $mark->grade }}</td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" class="text-muted py-3">
                                        <i class="bi bi-emoji-frown"></i> No results found for selected criteria.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endisset

    </div>
</div>

<!-- Dynamic Section & Course JS -->
<script>
    function getSectionsAndCourses(obj) {
        var class_id = obj.value;
        var url = "{{ route('get.sections.courses.by.classId') }}?class_id=" + class_id;

        fetch(url)
        .then((resp) => resp.json())
        .then(function(data) {
            const sectionSelect = document.getElementById('section-select');
            const courseSelect = document.getElementById('course-select');

            // Clear existing options
            sectionSelect.innerHTML = '<option disabled selected>Select Section</option>';
            courseSelect.innerHTML = '<option disabled selected>Select Course</option>';

            // Populate sections
            data.sections.forEach(section => {
                const option = document.createElement("option");
                option.value = section.id;
                option.text = section.section_name;
                sectionSelect.add(option);
            });

            // Populate courses
            data.courses.forEach(course => {
                const option = document.createElement("option");
                option.value = course.id;
                option.text = course.course_name;
                courseSelect.add(option);
            });
        })
        .catch(function(error) {
            console.error("Error fetching sections/courses:", error);
        });
    }
</script>
@endsection
