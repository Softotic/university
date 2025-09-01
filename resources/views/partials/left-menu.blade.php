
@auth
    <nav class="sidebar st" >
        <div class="menu_content">
            <ul class="menu_items">

                {{-- Dashboard --}}
                <li class="item {{ request()->is('home') ? 'active' : '' }}">
                    <a href="{{ url('home') }}" class="nav_link">
                        <span class="navlink_icon"><i class="bx bx-grid-alt"></i></span>
                        <span class="navlink">Dashboard</span>
                    </a>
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
                    <li class="item {{ request()->is('classes') ? 'active' : '' }}">
                        <a href="{{ url('classes') }}" class="nav_link">
                            <span class="navlink_icon"><i class="bx bx-chalkboard"></i></span>
                            <span class="navlink">Classes</span>
                            <span class="badge bg-light text-dark ms-2">{{ $classCount }}</span>
                        </a>
                    </li>
                @endcan

                {{-- Students --}}
                @if(Auth::user()->role != "student")
                    <li class="item">
                        <div class="nav_link submenu_item {{ request()->is('students*') ? 'active' : '' }}">
                            <span class="navlink_icon"><i class="bx bx-user"></i></span>
                            <span class="navlink">Students</span>
                            <i class="bx bx-chevron-right arrow-left"></i>
                        </div>
                        <ul class="menu_items submenu {{ request()->is('students*') ? 'show' : '' }}">
                            <a href="{{ route('student.list.show') }}" class="nav_link sublink">View Students</a>
                            @if (!session()->has('browse_session_id') && Auth::user()->role == "admin")
                                <a href="{{ route('student.create.show') }}" class="nav_link sublink">Add Student</a>
                            @endif
                        </ul>
                    </li>
                @endif

                {{-- Teachers --}}
                @if(Auth::user()->role != "student")
                    <li class="item">
                        <div class="nav_link submenu_item {{ request()->is('teachers*') ? 'active' : '' }}">
                            <span class="navlink_icon"><i class="bx bx-user-voice"></i></span>
                            <span class="navlink">Teachers</span>
                            <i class="bx bx-chevron-right arrow-left"></i>
                        </div>
                        <ul class="menu_items submenu {{ request()->is('teachers*') ? 'show' : '' }}">
                            <a href="{{ route('teacher.list.show') }}" class="nav_link sublink">View Teachers</a>
                            @if (!session()->has('browse_session_id') && Auth::user()->role == "admin")
                                <a href="{{ route('teacher.create.show') }}" class="nav_link sublink">Add Teacher</a>
                            @endif
                        </ul>
                    </li>
                @endif

                {{-- Teacher: My Courses --}}
                @if(Auth::user()->role == "teacher")
                    <li class="item {{ (request()->is('courses/teacher*') || request()->is('courses/assignments*')) ? 'active' : '' }}">
                        <a href="{{ route('course.teacher.list.show', ['teacher_id' => Auth::user()->id]) }}" class="nav_link">
                            <span class="navlink_icon"><i class="bx bx-book-open"></i></span>
                            <span class="navlink">My Courses</span>
                        </a>
                    </li>
                @endif

                {{-- Student Menus --}}
                @if(Auth::user()->role == "student")
                    <li class="item {{ request()->routeIs('student.attendance.show') ? 'active' : '' }}">
                        <a href="{{ route('student.attendance.show', ['id' => Auth::user()->id]) }}" class="nav_link">
                            <span class="navlink_icon"><i class="bx bx-calendar"></i></span>
                            <span class="navlink">Attendance</span>
                        </a>
                    </li>

                    <li class="item {{ request()->routeIs('course.student.list.show') ? 'active' : '' }}">
                        <a href="{{ route('course.student.list.show', ['student_id' => Auth::user()->id]) }}" class="nav_link">
                            <span class="navlink_icon"><i class="bx bx-book-open"></i></span>
                            <span class="navlink">Courses</span>
                        </a>
                    </li>

                    @php
                        if (session()->has('browse_session_id')) {
                            $class_info = \App\Models\Promotion::where('session_id', session('browse_session_id'))
                                ->where('student_id', Auth::user()->id)
                                ->first();
                        } else {
                            $latest_session = \App\Models\SchoolSession::latest()->first();
                            $class_info = $latest_session
                                ? \App\Models\Promotion::where('session_id', $latest_session->id)
                                    ->where('student_id', Auth::user()->id)
                                    ->first()
                                : null;
                        }
                    @endphp
                    @if($class_info)
                        <li class="item">
                            <a href="{{ route('section.routine.show', ['class_id' => $class_info->class_id, 'section_id' => $class_info->section_id]) }}" class="nav_link">
                                <span class="navlink_icon"><i class="bx bx-calendar-event"></i></span>
                                <span class="navlink">Routine</span>
                            </a>
                        </li>
                    @endif
                @endif

                {{-- Exams --}}
                @if(Auth::user()->role != "student")
                    <li class="item">
                        <div class="nav_link submenu_item {{ request()->is('exams*') ? 'active' : '' }}">
                            <span class="navlink_icon"><i class="bx bx-file"></i></span>
                            <span class="navlink">Exams / Grades</span>
                            <i class="bx bx-chevron-right arrow-left"></i>
                        </div>
                        <ul class="menu_items submenu {{ request()->is('exams*') ? 'show' : '' }}">
                            <a href="{{ route('exam.list.show') }}" class="nav_link sublink">View Exams</a>
                            @if (Auth::user()->role == "admin" || Auth::user()->role == "teacher")
                                <a href="{{ route('exam.create.show') }}" class="nav_link sublink">Create Exams</a>
                            @endif
                            @if (Auth::user()->role == "admin")
                                <a href="{{ route('exam.grade.system.create') }}" class="nav_link sublink">Add Grade Systems</a>
                            @endif
                            <a href="{{ route('exam.grade.system.index') }}" class="nav_link sublink">View Grade Systems</a>
                        </ul>
                    </li>
                @endif

                {{-- Admin-only --}}
                @if(Auth::user()->role == "admin")
                    <li class="item">
                        <a href="{{ route('notice.create') }}" class="nav_link">
                            <span class="navlink_icon"><i class="bx bx-news"></i></span>
                            <span class="navlink">Notice</span>
                        </a>
                    </li>
                    <li class="item">
                        <a href="{{ route('events.show') }}" class="nav_link">
                            <span class="navlink_icon"><i class="bx bx-calendar-check"></i></span>
                            <span class="navlink">Event</span>
                        </a>
                    </li>
                    <li class="item">
                        <a href="{{ route('class.syllabus.create') }}" class="nav_link">
                            <span class="navlink_icon"><i class="bx bx-book-content"></i></span>
                            <span class="navlink">Syllabus</span>
                        </a>
                    </li>
                    <li class="item">
                        <a href="{{ route('section.routine.create') }}" class="nav_link">
                            <span class="navlink_icon"><i class="bx bx-calendar-event"></i></span>
                            <span class="navlink">Routine</span>
                        </a>
                    </li>
                    <li class="item">
                        <a href="{{ url('academics/settings') }}" class="nav_link">
                            <span class="navlink_icon"><i class="bx bx-cog"></i></span>
                            <span class="navlink">Academic</span>
                        </a>
                    </li>
                    @if (!session()->has('browse_session_id'))
                        <li class="item">
                            <a href="{{ url('promotions/index') }}" class="nav_link">
                                <span class="navlink_icon"><i class="bx bx-transfer"></i></span>
                                <span class="navlink">Promotion</span>
                            </a>
                        </li>
                    @endif
                    <li class="item">
                        <a href="#" class="nav_link disabled">
                            <span class="navlink_icon"><i class="bx bx-group"></i></span>
                            <span class="navlink">Staff</span>
                        </a>
                    </li>
                    <li class="item">
                        <a href="#" class="nav_link disabled">
                            <span class="navlink_icon"><i class="bx bx-library"></i></span>
                            <span class="navlink">Library</span>
                        </a>
                    </li>
                @endif

                {{-- Payment --}}
                <li class="item">
                    <a href="#" class="nav_link disabled">
                        <span class="navlink_icon"><i class="bx bx-dollar"></i></span>
                        <span class="navlink">Payment</span>
                    </a>
                </li>
            </ul>

            {{-- Sidebar toggle --}}
            <div class="bottom_content">
                <div class="bottom expand_sidebar">
                    <span>Expand</span>
                    <i class="bx bx-log-in"></i>
                </div>
                <div class="bottom collapse_sidebar">
                    <span>Collapse</span>
                    <i class="bx bx-log-out"></i>
                </div>
            </div>
        </div>
    </nav>
@endauth
