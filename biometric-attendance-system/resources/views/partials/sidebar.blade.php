<aside class="sidebar" id="adminSidebar">

    <div class="p-4 border-bottom border-secondary">
        <a href="{{ route('dashboard') }}" class="brand">
            DOU Attendance
        </a>

        <div class="text-secondary small mt-1">
            Biometric Management System
        </div>
    </div>

    <div class="sidebar-label">Main</div>

    <a href="{{ route('dashboard') }}"
       class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <span>▦</span> Dashboard
    </a>

    @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('users.view'))
        <div class="sidebar-label">Administration</div>

       <a href="{{ route('admin.users.index') }}"
          class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <span>♙</span> User Management
        </a>
    @endif

    {{-- @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('devices.view'))
        <a href="{{ url('/admin/devices') }}" class="sidebar-link">
            <span>▣</span> Device Management
        </a>
    @endif --}}

    @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('biometrics.manage'))
        <a href="{{ url('/admin/biometrics') }}" class="sidebar-link">
            <span>◉</span> Biometric Enrolment
        </a>
    @endif

    @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('audit.view'))
        <a href="{{ url('/admin/audit-logs') }}" class="sidebar-link">
            <span>▤</span> Audit Logs
        </a>
    @endif

    {{-- Institution section --}}
    <div class="sidebar-label">Institutional Management</div>

    @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('faculties.view'))
        <a href="{{ route('admin.faculties.index') }}"
        class="sidebar-link {{ request()->routeIs('admin.faculties.*') ? 'active' : '' }}">
            <span>⌂</span> Faculties
        </a>
    @endif

    @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('departments.view'))
        <a href="{{ route('admin.departments.index') }}"
        class="sidebar-link {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}">
            <span>▦</span> Departments
        </a>
    @endif

    @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('programmes.view'))
        <a href="{{ route('admin.programmes.index') }}"
        class="sidebar-link {{ request()->routeIs('admin.programmes.*') ? 'active' : '' }}">
            <span>▤</span> Programmes
        </a>
    @endif

    @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('levels.view'))
        <a href="{{ route('admin.levels.index') }}"
        class="sidebar-link {{ request()->routeIs('admin.levels.*') ? 'active' : '' }}">
            <span>▥</span> Academic Levels
        </a>
    @endif

    {{-- Academic section --}}
    <div class="sidebar-label">Academic Management</div>

    
    @if(auth()->user()->hasPermission('sessions.view') ||
        auth()->user()->hasRole('super-admin'))

        <a href="{{ route('admin.academic-sessions.index') }}"
        class="sidebar-link">
            <i class="bi bi-calendar3"></i>
            <span>Academic Sessions</span>
        </a>

    @endif

    @if(auth()->user()->hasPermission('semesters.view') ||
        auth()->user()->hasRole('super-admin'))

        <a href="{{ route('admin.semesters.index') }}"
        class="sidebar-link">
            <i class="bi bi-calendar-week"></i>
            <span>Semesters</span>
        </a>

    @endif

    
    @if(auth()->user()->hasPermission('courses.view') ||
        auth()->user()->hasRole('super-admin'))

        <a href="{{ route('admin.courses.index') }}" class="sidebar-link">
            <i class="bi bi-journal-bookmark"></i>
            <span>Course Catalogue</span>
        </a>

    @endif

    @if(auth()->user()->hasPermission('offerings.view') ||
        auth()->user()->hasRole('super-admin'))

        <a href="{{ route('admin.offerings.index') }}" class="sidebar-link">
            <i class="bi bi-journal-check"></i>
            <span>Course Offerings</span>
        </a>

    @endif


    
    {{-- Student Management --}}
    @if(auth()->user()->hasPermission('student-profiles.view') ||
        auth()->user()->hasRole('super-admin'))

        <a href="{{ route('admin.students.index') }}" class="sidebar-link">
            <i class="bi bi-people"></i>
            <span>Student Profiles</span>
        </a>

    @endif

    {{-- Lecturer Management --}}
    @if(auth()->user()->hasPermission('lecturer-profiles.view') ||
        auth()->user()->hasRole('super-admin'))

        <a href="{{ route('admin.lecturers.index') }}" class="sidebar-link">
            <i class="bi bi-person-badge"></i>
            <span>Lecturer Profiles</span>
        </a>

    @endif

    {{-- Course Registration --}}
    @if(auth()->user()->hasPermission('registrations.view') ||
        auth()->user()->hasRole('super-admin'))

        <a href="{{ route('admin.registrations.index') }}" class="sidebar-link">
            <i class="bi bi-journal-check"></i>
            <span>Course Registrations</span>
        </a>

    @endif

    {{-- Lecturer Assignments --}}
    @if(auth()->user()->hasPermission('lecturer-assignments.view') ||
        auth()->user()->hasRole('super-admin'))

        <a href="{{ route('admin.lecturer-assignments.index') }}" class="sidebar-link">
            <i class="bi bi-person-workspace"></i>
            <span>Lecturer Assignments</span>
        </a>

    @endif


    <div class="sidebar-label">Attendance Management</div>

    @if(auth()->user()->hasPermission('attendance-devices.view')
        || auth()->user()->hasRole('super-admin'))
        <a href="{{ route('admin.devices.index') }}"
        class="sidebar-link">
            <i class="bi bi-cpu"></i>
            <span>Attendance Devices</span>
        </a>
    @endif

    @if(auth()->user()->hasPermission('attendance-sessions.view') ||
        auth()->user()->hasRole('super-admin'))

        <a href="{{ route('admin.attendance-sessions.index') }}"
        class="sidebar-link">
            <i class="bi bi-calendar-check"></i>
            <span>Attendance Sessions</span>
        </a>

    @endif

    <a href="#" class="sidebar-link">
        <span>▥</span> Attendance Reports
    </a>

</aside>