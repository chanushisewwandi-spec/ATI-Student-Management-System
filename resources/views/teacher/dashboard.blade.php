    {{-- Google Fonts - Inter for modern look --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    {{-- Bootstrap 5 CDN for CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons CDN for icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- Custom CSS Link (Ensure this path is correct) --}}
    <link rel="stylesheet" href="{{ asset('css/teacher.css') }}">

<x-app-layout>

<div class="teacher-dashboard-wrapper">

    @include('teacher._sidebar')

    <main class="main-content">

        <div id="dashboard-home" class="feature-view active">

            {{-- Breadcrumb --}}
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Overview</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Home</li>
                </ol>
            </nav>
            <h2 class="mb-4" style="color: #78013f;">Welcome back, {{ Auth::user()->name }}</h2>
            {{-- Stats Cards --}}
            <div class="row g-4 mb-5">

                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="stats-card present">
                        <div class="stats-card-left">
                            <span class="stats-card-title">Total Students</span>
                            <span class="stats-card-value">{{ \App\Models\Student::count() }}</span>
                            <span class="stats-card-trend"><i class="bi bi-person-fill"></i> Across classes</span>
                        </div>
                        <div class="stats-card-icon-wrapper">
                            <i class="bi bi-person-fill stats-card-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="stats-card on-leave">
                        <div class="stats-card-left">
                            <span class="stats-card-title">Classes Today</span>
                            <span class="stats-card-value">{{ \App\Models\Schedule::where('day', now()->format('l'))->count() }}</span>
                            <span class="stats-card-trend"><i class="bi bi-book-fill"></i> Today</span>
                        </div>
                        <div class="stats-card-icon-wrapper">
                            <i class="bi bi-calendar-day stats-card-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="stats-card absent">
                        <div class="stats-card-left">
                            <span class="stats-card-title">Total Assignments</span>
                            <span class="stats-card-value">{{ $totalAssignments }}</span>
                            <span class="stats-card-trend"><i class="bi bi-exclamation-triangle-fill"></i> Assignments</span>
                        </div>
                        <div class="stats-card-icon-wrapper">
                            <i class="bi bi-pencil-fill stats-card-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="stats-card late">
                        <div class="stats-card-left">
                            <span class="stats-card-title">Today's Absentees</span>
                            <span class="stats-card-value">
                                {{ \App\Models\Attendance::whereDate('date', now()->toDateString())->where('status','Absent')->count() }}
                            </span>
                            <span class="stats-card-trend"><i class="bi bi-person-x-fill"></i> Attendance Alert</span>
                        </div>
                        <div class="stats-card-icon-wrapper">
                            <i class="bi bi-bell-fill stats-card-icon"></i>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Upcoming Classes + Announcements --}}
            <div class="row g-4 mb-5">

                <div class="col-lg-8">
                    <div class="card shadow-sm custom-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Upcoming Classes</h5>
                            <a href="{{ route('teacher.schedule.index') }}" class="btn btn-sm btn-outline-primary">View Full Schedule</a>
                        </div>

                        <table class="table table-borderless table-responsive">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Class</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($upcoming as $item)
                                <tr>
                                    <td>{{ $item->time_slot }}</td>
                                    <td>{{ $item->class_name }}</td>
                                    <td>{{ $item->subject_name }}</td>
                                    <td><span class="badge bg-secondary">Scheduled</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm custom-card p-4">

                        <h5 class="card-title mb-3">Recent Announcements</h5>

                        <ul class="list-unstyled">
                            @foreach($recentAnnouncements as $ann)
                            <li class="d-flex align-items-center mb-3">
                                <i class="bi bi-megaphone-fill me-2 fs-4 text-accent-orange"></i>
                                <div>
                                    <span>{{ $ann->title }}
                                        <br>
                                        <small class="text-muted">{{ $ann->recipient }} - {{ $ann->created_at->diffForHumans() }}</small>
                                    </span>
                                </div>
                            </li>
                            @endforeach
                        </ul>

                        <a href="{{ route('teacher.announcements.index') }}" class="btn btn-sm btn-outline-primary mt-3">
                            Manage Announcements
                        </a>

                    </div>
                </div>

            </div>

        </div>
    </main>
</div>



</x-app-layout>

{{-- JS Section --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.sidebar-nav-item a');
    const featureViews = document.querySelectorAll('.feature-view');

    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('data-feature');

            if (targetId) {
                e.preventDefault();

                navLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');

                featureViews.forEach(view => view.classList.remove('active'));

                const targetView = document.getElementById(targetId);
                if (targetView) {
                    targetView.classList.add('active');
                }
            }
            // If no data-feature, allow normal navigation
        });
    });

    // **Edit Subject Modal Logic**
    const editSubjectModal = document.getElementById('editSubjectModal');
    editSubjectModal.addEventListener('show.bs.modal', function (event) {
        // Button that triggered the modal
        const button = event.relatedTarget;

        // Extract info from data-bs-* attributes
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        const className = button.getAttribute('data-class');

        // Update the modal's content.
        const modalTitle = editSubjectModal.querySelector('.modal-title');
        const subjectNameInput = editSubjectModal.querySelector('#editSubjectName');
        const classNameInput = editSubjectModal.querySelector('#editClassName');
        const form = editSubjectModal.querySelector('#editSubjectForm');

        modalTitle.textContent = `Edit Subject: ${name}`;
        subjectNameInput.value = name;
        classNameInput.value = className;

        // Set the form action URL dynamically
        form.action = `{{ url('teacher/subjects') }}/${id}`;
    });
});
</script>




