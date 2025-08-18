{{-- resources/views/layouts/sidebar.blade.php --}}
@auth
<style>
    /* General styling */
    #sidebar ul li {
        border-bottom: none !important;
        margin-bottom: 5px;
    }

    #sidebar ul li a {
        text-decoration: none !important;
        border: none !important;
        display: flex;
        align-items: center;
        gap: 6px; /* small natural spacing between icon and text */
    }

    /* Rotate chevron when submenu is open */
    a[aria-expanded="true"] .chevron {
        transform: rotate(180deg);
    }

    .chevron {
        transition: transform 0.3s ease;
        margin-left: auto; /* keep chevron aligned to the right */
    }

    /* Active styling */
    #sidebar ul li.active > a {
        color: #f8b739 !important;
        border-radius: 5px;
        font-weight: 600;
    }

    #sidebar ul li ul li.active > a {
        font-weight: bold;
        color: #f8b739 !important;
    }
</style>

<nav id="sidebar">
    <div class="p-4 pt-5">
        {{-- Logo --}}
        {{-- <a href="#" class="img logo rounded-circle mb-5"
           style="background-image: url({{ asset('nav/images/logo.jpg') }});"></a> --}}

        <ul class="list-unstyled components mb-5">

            {{-- Dashboard --}}
            <li class="{{ request()->is('home') ? 'active' : '' }}">
                <a href="{{ url('home') }}"><i class="bi bi-grid"></i> Dashboard</a>
            </li>

            {{-- Classes --}}
            @can('view classes')
                @php
                    if (session()->has('browse_session_id')) {
                        $classCount = \App\Models\SchoolClass::where('session_id', session('browse_session_id'))->count();
                    } else {
                        $latest_session = \App\Models\SchoolSession::latest()->first();
                        $classCount = $latest_session
                            ? \App\Models\SchoolClass::where('session_id', $latest_session->id)->count()
                            : 0;
                    }
                @endphp
                <li class="{{ request()->is('classes') ? 'active' : '' }}">
                    <a href="{{ url('classes') }}">
                        <i class="bi bi-diagram-3"></i> Classes
                        <span class="badge bg-light text-dark ms-2">{{ $classCount }}</span>
                    </a>
                </li>
            @endcan

            {{-- Students --}}
            @if(Auth::user()->role != "student")
                <li class="{{ request()->is('students*') ? 'active' : '' }}">
                    <a href="#studentsSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->is('students*') ? 'true' : 'false' }}">
                        <i class="bi bi-person-lines-fill"></i> Students
                        <i class="bi bi-chevron-down chevron"></i>
                    </a>
                    <ul class="collapse list-unstyled {{ request()->is('students*') ? 'show' : '' }}" id="studentsSubmenu">
                        <li class="{{ request()->routeIs('student.list.show') ? 'active' : '' }}">
                            <a href="{{ route('student.list.show') }}">View Students</a>
                        </li>
                        @if (!session()->has('browse_session_id') && Auth::user()->role == "admin")
                            <li class="{{ request()->routeIs('student.create.show') ? 'active' : '' }}">
                                <a href="{{ route('student.create.show') }}">Add Student</a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            {{-- Teachers --}}
            @if(Auth::user()->role != "student")
                <li class="{{ request()->is('teachers*') ? 'active' : '' }}">
                    <a href="#teachersSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->is('teachers*') ? 'true' : 'false' }}">
                        <i class="bi bi-person-badge-fill"></i> Teachers
                        <i class="bi bi-chevron-down chevron"></i>
                    </a>
                    <ul class="collapse list-unstyled {{ request()->is('teachers*') ? 'show' : '' }}" id="teachersSubmenu">
                        <li class="{{ request()->routeIs('teacher.list.show') ? 'active' : '' }}">
                            <a href="{{ route('teacher.list.show') }}">View Teachers</a>
                        </li>
                        @if (!session()->has('browse_session_id') && Auth::user()->role == "admin")
                            <li class="{{ request()->routeIs('teacher.create.show') ? 'active' : '' }}">
                                <a href="{{ route('teacher.create.show') }}">Add Teacher</a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            {{-- Teacher: My Courses --}}
            @if(Auth::user()->role == "teacher")
                <li class="{{ (request()->is('courses/teacher*') || request()->is('courses/assignments*')) ? 'active' : '' }}">
                    <a href="{{ route('course.teacher.list.show', ['teacher_id' => Auth::user()->id]) }}">
                        <i class="bi bi-journal-medical"></i> My Courses
                    </a>
                </li>
            @endif

            {{-- Student Menus --}}
            @if(Auth::user()->role == "student")
                <li class="{{ request()->routeIs('student.attendance.show') ? 'active' : '' }}">
                    <a href="{{ route('student.attendance.show', ['id' => Auth::user()->id]) }}">
                        <i class="bi bi-calendar2-week"></i> Attendance
                    </a>
                </li>
                <li class="{{ request()->routeIs('course.student.list.show') ? 'active' : '' }}">
                    <a href="{{ route('course.student.list.show', ['student_id' => Auth::user()->id]) }}">
                        <i class="bi bi-journal-medical"></i> Courses
                    </a>
                </li>
                @php
                    if (session()->has('browse_session_id')) {
                        $class_info = \App\Models\Promotion::where('session_id', session('browse_session_id'))->where('student_id', Auth::user()->id)->first();
                    } else {
                        $latest_session = \App\Models\SchoolSession::latest()->first();
                        $class_info = $latest_session
                            ? \App\Models\Promotion::where('session_id', $latest_session->id)->where('student_id', Auth::user()->id)->first()
                            : null;
                    }
                @endphp
                @if($class_info)
                    <li>
                        <a href="{{ route('section.routine.show', ['class_id' => $class_info->class_id, 'section_id' => $class_info->section_id]) }}">
                            <i class="bi bi-calendar4-range"></i> Routine
                        </a>
                    </li>
                @endif
            @endif

            {{-- Exams / Grades --}}
            @if(Auth::user()->role != "student")
                <li class="{{ request()->is('exams*') ? 'active' : '' }}">
                    <a href="#examsSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->is('exams*') ? 'true' : 'false' }}">
                        <i class="bi bi-file-text"></i> Exams / Grades
                        <i class="bi bi-chevron-down chevron"></i>
                    </a>
                    <ul class="collapse list-unstyled {{ request()->is('exams*') ? 'show' : '' }}" id="examsSubmenu">
                        <li class="{{ request()->routeIs('exam.list.show') ? 'active' : '' }}">
                            <a href="{{ route('exam.list.show') }}">View Exams</a>
                        </li>
                        @if (Auth::user()->role == "admin" || Auth::user()->role == "teacher")
                            <li class="{{ request()->routeIs('exam.create.show') ? 'active' : '' }}">
                                <a href="{{ route('exam.create.show') }}">Create Exams</a>
                            </li>
                        @endif
                        @if (Auth::user()->role == "admin")
                            <li class="{{ request()->routeIs('exam.grade.system.create') ? 'active' : '' }}">
                                <a href="{{ route('exam.grade.system.create') }}">Add Grade Systems</a>
                            </li>
                        @endif
                        <li class="{{ request()->routeIs('exam.grade.system.index') ? 'active' : '' }}">
                            <a href="{{ route('exam.grade.system.index') }}">View Grade Systems</a>
                        </li>
                    </ul>
                </li>
            @endif

            {{-- Admin-only --}}
            @if(Auth::user()->role == "admin")
                <li><a href="{{ route('notice.create') }}"><i class="bi bi-megaphone"></i> Notice</a></li>
                <li><a href="{{ route('events.show') }}"><i class="bi bi-calendar-event"></i> Event</a></li>
                <li><a href="{{ route('class.syllabus.create') }}"><i class="bi bi-journal-text"></i> Syllabus</a></li>
                <li><a href="{{ route('section.routine.create') }}"><i class="bi bi-calendar4-range"></i> Routine</a></li>
                <li><a href="{{ url('academics/settings') }}"><i class="bi bi-tools"></i> Academic</a></li>
                @if (!session()->has('browse_session_id'))
                    <li><a href="{{ url('promotions/index') }}"><i class="bi bi-sort-numeric-up-alt"></i> Promotion</a></li>
                @endif
                <li><a href="#" class="disabled"><i class="bi bi-person-lines-fill"></i> Staff</a></li>
                <li><a href="#" class="disabled"><i class="bi bi-journals"></i> Library</a></li>
            @endif

            {{-- Payment --}}
            <li><a href="#" class="disabled"><i class="bi bi-currency-exchange"></i> Payment</a></li>
        </ul>
    </div>
</nav>

{{-- ✅ Remove Bootstrap 4 JS to avoid conflict --}}
<script src="{{ asset('nav/js/jquery.min.js') }}"></script>
<script src="{{ asset('nav/js/main.js') }}"></script>
@endauth
