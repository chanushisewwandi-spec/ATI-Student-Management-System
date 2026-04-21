<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        {{-- Bootstrap 5.3 CDN for CSS --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
        {{-- Bootstrap Icons CDN --}}
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        {{-- Custom CSS Link (You will need to update teacher.css or create admin-responsive.css) --}}
        <link rel="stylesheet" href="{{ asset('css/admin_dashboard.css') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* Large screen වලදී content එක උඩටම ගෑවෙන එක වැලැක්වීම */
            @media (min-width: 992px) {
                #page-content-wrapper {
                    padding-top: 0px;
                }
            }
            #sidebarToggle {
                background-color: #78013f;
                border-color: #78013f;
            }
            #sidebarToggle:hover {
                background-color: #a40256;
            }
            .logout-link {
                color: #e74a3b !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="d-flex" id="wrapper"> {{-- Using d-flex for main flex layout --}}

            {{-- Sidebar Navigation --}}
            <nav class="sidebar border-end d-flex flex-column" id="sidebar-wrapper"> {{-- Added ID for toggling, d-flex flex-column for sticky bottom item --}}
                <div class="sidebar-heading border-bottom p-3" style="color: #78013f;">Admin Panel</div> {{-- Simple heading for the sidebar --}}
            <ul class="list-unstyled mb-0 flex-grow-1">
                {{-- Dashboard --}}
                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                    class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid me-2"></i> Overview
                    </a>
                </li>

                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.students.index') }}"
                    class="nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                        <i class="bi bi-person-lines-fill me-2"></i> Student Management
                    </a>
                </li>

                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.teachers.index') }}"
                    class="nav-link {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
                        <i class="bi bi-person-workspace me-2"></i> Teacher Management
                    </a>
                </li>

                <li class="sidebar-nav-item">
                    <a href="{{ route('course.index') }}"
                    class="nav-link {{ request()->routeIs('course.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-bookmark-fill me-2"></i> Course Management
                    </a>
                </li>
                <li class="sidebar-nav-item">
                        <a href="{{ route('admin.users.index') }}"
                        class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i class="bi bi-people me-2"></i> User Management
                        </a>
                </li>
            </ul>

                {{-- Logout Button pushed to the bottom --}}
                <ul class="list-unstyled mb-0 py-2 border-top">
                    <li class="sidebar-nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}" class="nav-link logout-link" onclick="event.preventDefault(); this.closest('form').submit();">
                                <i class="bi bi-box-arrow-right me-2"></i> Log Out
                            </a>
                        </form>
                    </li>
                </ul>
            </nav>

            {{-- Main Content Area --}}
            <div id="page-content-wrapper">

                {{-- Top Navbar for Toggle Button and Header --}}
                <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom d-lg-none"> {{-- Hidden on large screens --}}
                    <div class="container-fluid">
                        {{-- Sidebar Toggle Button (Visible on small screens) --}}
                        <button class="btn btn-primary d-block d-lg-none" id="sidebarToggle">
                            <i class="bi bi-list"></i> Menu
                        </button>

                        {{-- Page Heading --}}
                        @isset($header)
                            <div class="ms-3 fw-bold">
                                {{ $header }}
                            </div>
                        @endisset
                    </div>
                </nav>

                {{-- Actual Page Content --}}
                <main class="container-fluid py-4"> {{-- Use container-fluid for full width --}}
                    {{ $slot }}
                </main>
            </div>
        </div>

        {{-- Bootstrap 5.3 CDN for JS --}}
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

        {{-- Custom JavaScript to toggle the sidebar --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var sidebarToggle = document.getElementById('sidebarToggle');
                var wrapper = document.getElementById('wrapper');
                var sidebar = document.getElementById('sidebar-wrapper');

                if (sidebarToggle && wrapper) {
                    sidebarToggle.addEventListener('click', function(e) {
                        e.stopPropagation(); // Event එක පිටතට යාම වැලැක්වීමට
                        e.preventDefault();
                        wrapper.classList.toggle('toggled');
                    });
                }

            // Sidebar එකෙන් පිටත ඕනෑම තැනක් click කළ විට එය hide කිරීම
            document.addEventListener('click', function(event) {
                var isClickInsideSidebar = sidebar.contains(event.target);
                var isClickInsideToggle = sidebarToggle.contains(event.target);

                // ඉදිරියෙන්ම ඇත්තේ small screen එකක්ද සහ sidebar එක open ද කියා බැලීම
                if (!isClickInsideSidebar && !isClickInsideToggle && wrapper.classList.contains('toggled')) {
                    // Screen width එක 992px (Bootstrap lg breakpoint) ට වඩා අඩු නම් පමණක් hide කරන්න
                    if (window.innerWidth < 992) {
                        wrapper.classList.remove('toggled');
                    }
                }
            });
    });
        </script>
    </body>
</html>
