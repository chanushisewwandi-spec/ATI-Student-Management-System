<style>

    .sidebar {
        width: 250px;
        background-color: #ffffff;
        position: sticky;
        top: 0;
        height: 100vh;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
        display: flex;
        flex-direction: column;
        z-index: 1000;
    }

    .main-nav {
        flex-grow: 1;
        list-style: none;
        padding: 0;
        margin: 20px 0;
    }

    .utility-nav {
        list-style: none;
        padding: 0;
        margin-bottom: 20px;
        border-top: 1px solid #e3e6f0;
    }

    .sidebar-nav-item a {
        display: flex;
        align-items: center;
        padding: 0.8rem 1.5rem;
        color: #3a3b45;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        border-radius: 0 50px 50px 0;
        margin-right: 1.2rem;
    }

    .sidebar-nav-item a:hover {
        background-color: #f2e6ed;
        color: #78013f;
        padding-left: 1.8rem;
    }

    .sidebar-nav-item a.active {
        background-color: #78013f;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(120, 1, 63, 0.2);
    }

    .sidebar-nav-item i {
        font-size: 1.2rem;
        width: 30px;
    }

    .logout-link {
        color: #e74a3b !important;
    }

    .logout-link:hover {
        background-color: #fff5f5 !important;
    }
</style>

<nav class="sidebar">
    <ul class="nav-links main-nav">
        <li class="sidebar-nav-item">
            <a href="{{ route('teacher.dashboard') }}" class="{{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i> Overview
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('teacher.subjects.index') }}" class="{{ request()->routeIs('teacher.subjects.*') ? 'active' : '' }}">
                <i class="bi bi-journal-bookmark-fill"></i> Subjects
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('teacher.schedule.index') }}" class="{{ request()->routeIs('teacher.schedule.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-week-fill"></i> Class Schedule
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('teacher.attendance.index') }}" class="{{ request()->routeIs('teacher.attendance.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check-fill"></i> Student Attendance
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('teacher.results.index') }}" class="{{ request()->routeIs('teacher.results.*') ? 'active' : '' }}">
                <i class="bi bi-trophy-fill"></i> Results
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('teacher.announcements.index') }}" class="{{ request()->routeIs('teacher.announcements.*') ? 'active' : '' }}">
                <i class="bi bi-megaphone-fill"></i> Announcements
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('teacher.assignments.index') }}" class="{{ request()->routeIs('teacher.assignments.*') ? 'active' : '' }}">
                <i class="bi bi-pencil-square me-2"></i> Assignments
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('teacher.notifications.index') }}" class="{{ request()->routeIs('teacher.notifications.*') ? 'active' : '' }}">
                <i class="bi bi-bell-fill me-2"></i> Notifications
            </a>
        </li>
    </ul>

    <ul class="nav-links utility-nav">
        <li class="sidebar-nav-item">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="{{ route('logout') }}" class="logout-link" onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="bi bi-box-arrow-right"></i> Log Out
                </a>
            </form>
        </li>
    </ul>
</nav>
