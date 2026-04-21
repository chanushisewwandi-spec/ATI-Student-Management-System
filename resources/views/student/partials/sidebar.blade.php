
<div class="sidebar">
    <div class="sidebar-header">
        <h3 style="color: #78013f;">Student Dashboard</h3>
    </div>

    <ul class="nav-links main-nav">
        <li>
            <a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('student.subjects') }}" class="{{ request()->routeIs('student.subjects') ? 'active' : '' }}">
                <i class="fas fa-book-open"></i> My Subjects
            </a>
        </li>
        <li>
            <a href="{{ route('student.marks') }}" class="{{ request()->routeIs('student.marks') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i> Mark Reports
            </a>
        </li>
        <li>
            <a href="{{ route('student.timetable') }}" class="{{ request()->routeIs('student.timetable') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Timetable
            </a>
        </li>
    </ul>

    {{-- Admin Link (Only visible if the user is an Admin)
    @if(Auth::check() && Auth::user()->role === 'admin')
    <ul class="nav-links utility-nav">
        <li class="admin-link-separator">
            <a href="{{ route('admin.students.index') }}" class="{{ request()->routeIs('admin.students.index') ? 'active' : '' }}">
                <i class="fas fa-users-cog"></i> Admin: Manage Students
            </a>
        </li>
    </ul>
    @endif
    --}}

    <div class="sidebar-footer">
        <button type="button" class="btn btn-logout w-100" onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </button>
    </div>
</div>

<form id="logout-form-sidebar" action="/logout" method="POST" style="display: none;">
    @csrf
</form>
