<x-app-layout>
    {{-- External Resources --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="{{ asset('css/student_dashboard.css') }}">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; color: #1a202c; }
        .main-container { display: flex; min-height: 100vh; }
        .content-area { flex-grow: 1; padding: 2rem; overflow-y: auto; }

        .text-maroon { color: #78013f !important; }
        .bg-maroon { background-color: #78013f !important; }
        .btn-maroon { background-color: #78013f; color: white; border: none; transition: 0.3s; }
        .btn-maroon:hover { background-color: #5a012f; color: white; transform: translateY(-2px); }

        /* Modern Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #78013f 0%, #a2105a 100%);
            border-radius: 20px;
            padding: 40px;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(120, 1, 63, 0.15);
        }

        .welcome-banner img {
            width: 200px;
            position: absolute;
            right: 50px;
            bottom: -10px;
        }

        .card { border: none; border-radius: 15px; transition: 0.3s; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .card:hover { transform: translateY(-5px); box-shadow: 0 12px 25px rgba(0,0,0,0.08) !important; }

        .icon-box { width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 12px; }

        /* Fix for Bootstrap modal causing page shift */
        body.modal-open { overflow: inherit; padding-right: 0 !important; }

        @media (max-width: 991px) { .welcome-banner img { display: none; } }
    </style>

    <div class="main-container">
        {{-- Sidebar --}}
        @include('student.partials.sidebar')

        <div class="content-area">
            {{-- Header --}}
            <header class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
                <div>
                    <h5 class="fw-bold mb-0">Student Dashboard</h5>
                    <small class="text-muted">Overview of your academic progress</small>
                </div>

                <div class="d-flex align-items-center">
                    <button class="btn btn-white shadow-sm position-relative border rounded-circle me-3" style="width: 42px; height: 42px;">
                        <i class="fas fa-bell text-secondary"></i>
                        @if($announcementsCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $announcementsCount }}
                            </span>
                        @endif
                    </button>
                </div>
            </header>

            {{-- Professional Welcome Section --}}
            <div class="welcome-banner animate__animated animate__fadeInUp">
                <div class="col-md-8">
                    <h2 class="fw-bold mb-2">Welcome Back, {{ Auth::user()->name }}!</h2>
                    <p class="opacity-75 mb-4">Check your daily schedule, track assignments, and stay updated with school announcements.</p>
                    <a href="#assignments" class="btn btn-light text-maroon fw-bold rounded-pill px-4 shadow-sm">View Assignments</a>
                </div>
                <img src="https://illustrations.popsy.co/white/studying.svg" class="animate__animated animate__fadeInRight" alt="Illustration">
            </div>

            {{-- Statistics Grid --}}
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card p-2 animate__animated animate__zoomIn">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-box bg-danger bg-opacity-10 me-3">
                                <i class="fas fa-book text-danger"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Enrolled Subjects</small>
                                <span class="h4 fw-bold mb-0">{{ $enrolledSubjectsCount }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-2 animate__animated animate__zoomIn animate__delay-1s">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-box bg-success bg-opacity-10 me-3">
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Attendance</small>
                                <span class="h4 fw-bold mb-0">{{ $attendancePercentage }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-2 animate__animated animate__zoomIn animate__delay-2s">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-box bg-primary bg-opacity-10 me-3">
                                <i class="fas fa-calendar-alt text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Weekly Lectures</small>
                                <span class="h4 fw-bold mb-0">12</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-2 animate__animated animate__zoomIn animate__delay-3s">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-box bg-warning bg-opacity-10 me-3">
                                <i class="fas fa-clock text-warning"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Pending Tasks</small>
                                <span class="h4 fw-bold mb-0">3</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recent Marks --}}
            <div class="card mb-4">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="fw-bold mb-0 text-maroon"><i class="fas fa-chart-line me-2"></i>Recent Academic Performance</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @forelse ($recent_marks as $mark)
                        <div class="col-md-4 col-sm-6 col-lg-2">
                            <div class="p-3 border rounded-3 text-center bg-light shadow-sm">
                                <small class="text-muted d-block text-truncate">{{ $mark->subject_name }}</small>
                                <span class="fw-bold text-success h5">{{ $mark->marks }}%</span>
                            </div>
                        </div>
                        @empty
                        <div class="col-12"><p class="text-muted small">No marks recorded yet.</p></div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="row g-4">
                {{-- Assignments Section --}}
                <div class="col-md-7" id="assignments">
                    <div class="card h-100">
                        <div class="card-header bg-white py-3 border-0">
                            <h6 class="fw-bold mb-0 text-maroon"><i class="fas fa-tasks me-2"></i>Recent Assignments</h6>
                        </div>
                        <div class="card-body">
                            @php
                                $studentAuth = \App\Models\Student::where('email', Auth::user()->email)->first();
                                $dashboardAssignments = collect();
                                $subjectsMap = [];
                                if($studentAuth) {
                                    $dashboardAssignments = \App\Models\Assignment::where('class_name', $studentAuth->class_name)->orderBy('created_at', 'desc')->limit(5)->get();
                                    if($dashboardAssignments->isNotEmpty()) {
                                        $subjectsMap = \App\Models\Subject::whereIn('id', $dashboardAssignments->pluck('subject_id'))->pluck('name', 'id');
                                    }
                                }
                            @endphp

                            @forelse($dashboardAssignments as $assignment)
                            <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $assignment->title }}</h6>
                                    <small class="text-muted"><i class="far fa-clock me-1"></i> Due: {{ $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') : 'No Date' }}</small>
                                </div>
                                <button class="btn btn-sm btn-outline-maroon rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#assignmentModal{{ $assignment->id }}">View</button>
                            </div>

                            {{-- Assignment Modal --}}
                            <div class="modal fade" id="assignmentModal{{ $assignment->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content shadow border-0" style="border-radius: 20px;">
                                        <div class="modal-header border-0">
                                            <h5 class="modal-title fw-bold">{{ $assignment->title }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body py-0">
                                            <span class="badge bg-maroon mb-2">{{ $subjectsMap[$assignment->subject_id] ?? 'General' }}</span>
                                            <p class="text-muted small">{{ $assignment->description ?? 'No description.' }}</p>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-toggle="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <p class="text-muted small">No pending assignments.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Schedule Section --}}
                <div class="col-md-5">
                    <div class="card h-100">
                        <div class="card-header bg-white py-3 border-0">
                            <h6 class="fw-bold mb-0 text-maroon"><i class="far fa-calendar-alt me-2"></i>Class Schedule</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                @forelse($schedule as $item)
                                <div class="list-group-item d-flex align-items-center py-3 border-0 border-bottom">
                                    <div class="p-2 rounded text-center me-3 bg-light" style="min-width: 60px; color: #78013f;">
                                        <small class="fw-bold d-block">{{ substr($item->day, 0, 3) }}</small>
                                    </div>
                                    <div>
                                        <span class="fw-bold d-block">{{ $item->subject_name }}</span>
                                        <small class="text-muted"><i class="far fa-clock me-1"></i> {{ $item->time_slot }}</small>
                                    </div>
                                </div>
                                @empty
                                <p class="p-4 text-muted small">No schedule found.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Announcements --}}
            <div class="card mt-4">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-maroon"><i class="fas fa-bullhorn me-2"></i>Recent Announcements</h6>
                    <span class="badge bg-secondary rounded-pill">Total {{ $announcementsCount }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recent_announcements as $announcement)
                        <div class="list-group-item py-3">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="fw-bold mb-1">{{ $announcement->title }}</h6>
                                <small class="text-muted">{{ $announcement->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-1 text-muted small">{{ Str::limit($announcement->message, 120) }}</p>
                        </div>
                        @empty
                        <p class="p-4 text-muted small">No announcements found.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>
