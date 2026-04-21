<link rel="stylesheet" href="{{ asset('css/admin_dashboard.css') }}">

<x-app-layout>
<x-admin-layout>
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#" class="text-decoration-none text-secondary">
                    <i class="bi bi-grid me-1"></i> Admin Panel
                </a>
            </li>
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>

    <!-- ----------------------- STATS SECTION ----------------------- -->
    <div class="row g-4 mb-4">
        {{-- Students --}}
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
            <div class="stats-card present">
                <div class="stats-card-left" style="margin-bottom: 20px;">
                    <span class="stats-card-title">Total Students</span>
                    <span class="stats-card-value">{{ \App\Models\Student::count() }}</span>
                </div>
                <div class="stats-card-icon-wrapper" style="margin-bottom: 20px;">
                    <i class="bi bi-person-lines-fill stats-card-icon"></i>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.students.index') }}" class="more-info-link">More info →</a>
                </div>
            </div>
        </div>

        {{-- Teachers --}}
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
            <div class="stats-card absent">
                <div class="stats-card-left" style="margin-bottom: 20px;">
                    <span class="stats-card-title">Total Teachers</span>
                    <span class="stats-card-value">{{ \App\Models\Teacher::count() }}</span>
                </div>
                <div class="stats-card-icon-wrapper" style="margin-bottom: 20px;">
                    <i class="bi bi-person-workspace stats-card-icon"></i>
                </div>
                <div class="card-footer">
                    <a href="/admin/manage-teachers" class="more-info-link">More info →</a>
                </div>
            </div>
        </div>

        {{-- User Registrations --}}
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
            <div class="stats-card late">
                <div class="stats-card-left" style="margin-bottom: 20px;">
                    <span class="stats-card-title">User Registrations</span>
                    <span class="stats-card-value">{{ $userRegistrations }}</span>
                </div>
                <div class="stats-card-icon-wrapper" style="margin-bottom: 20px;">
                    <i class="bi bi-person-plus stats-card-icon"></i>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.users.index') }}" class="more-info-link">More info →</a>
                </div>
            </div>
        </div>

        {{-- Courses --}}
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
            <div class="stats-card on-leave">
                <div class="stats-card-left" style="margin-bottom: 20px;">
                    <span class="stats-card-title">Total Courses</span>
                    <span class="stats-card-value">{{ \App\Models\Course::count() }}</span>
                </div>
                <div class="stats-card-icon-wrapper" style="margin-bottom: 20px;">
                    <i class="bi bi-journal-bookmark-fill stats-card-icon"></i>
                </div>
                <div class="card-footer">
                    <a href="/course/index" class="more-info-link">More info →</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ----------------------- Recent Students + Active Courses ----------------------- -->
<div class="row g-4 mb-5">
    <div class="col-lg-6">
        <div class="card custom-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 fw-bold">Recent Students</h5>
                <a href="{{ route('admin.students.index') }}" class="text-decoration-none" style="color: #800040;">View All</a>
            </div>

            @forelse ($recentStudents as $student)
            @php
            // පෙන්විය යුතු වර්ණ සහ ඒවායේ background වර්ණ array එකක් ලෙස
                $colors = [
                    ['text' => '#38b2ac', 'bg' => '#e6fffa'],
                    ['text' => '#dd6b20', 'bg' => '#fffaf0'],
                    ['text' => '#e53e3e', 'bg' => '#fff5f5']
                ];
            // $loop->index එක 3න් බෙදා ඉතිරිය ගත් විට (Modulo), සැමවිටම 0, 1, 2 පිළිවෙළට පාට තේරේ
            $currentColor = $colors[$loop->index % 3];
           @endphp

            <div class="active-class-item py-3 px-2 d-flex align-items-center justify-content-between border-bottom">
                <div class="d-flex align-items-center">
                    <div class="avatar-circle me-3 d-flex align-items-center justify-content-center rounded-circle"
                    style="width: 45px; height: 45px; background-color: #f8d7da; color: #721c24; font-weight: bold;">
                        {{ strtoupper(substr($student->first_name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-bold">{{ $student->first_name }} {{ $student->last_name }}</div>
                        <small class="text-muted">{{ $student->course->code ?? 'N/A' }} - {{ $student->class_name }}</small>
                    </div>
                </div>
                {{-- Enrollment Date එක පෙන්වීමට  --}}
                    <span class="badge" style="background-color: {{ $currentColor['bg'] }}; color: {{ $currentColor['text'] }}; padding: 8px 12px;">{{ $student->created_at->diffForHumans() }}</span>
            </div>

            @empty
            <p class="text-muted text-center">No recent students found.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card custom-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 fw-bold">Active Courses</h5>
                <a href="{{ route('course.index') }}" class="text-decoration-none" style="color: #800040;">View All</a>
            </div>

            @forelse ($activeCourses as $course)
            @php
                $colors = [
                    ['text' => '#38b2ac', 'bg' => '#e6fffa'],
                    ['text' => '#dd6b20', 'bg' => '#fffaf0'],
                    ['text' => '#e53e3e', 'bg' => '#fff5f5']
        ];
        $currentColor = $colors[$loop->index %3];
            @endphp

            <div class="active-class-item py-2 px-2 border-bottom">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="fw-bold">{{ $course->name }}</div>
                            <small class="text-muted d-block">{{ $course->code }} - {{ $course->status }}</small>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>{{ $course->created_at->format('M d, Y') }}
                            </small>
                        </div>
                    <div class="text-end">
                        <div class="d-flex flex-column align-items-center justify-content-center rounded"
                             style="background-color: {{ $currentColor['bg'] }}; color: {{ $currentColor['text'] }}; min-width: 50px; padding: 5px 10px; margin-bottom: 5px;">
                            <span class="fw-bold fs-5">{{ $course->students_count ?? $course->students()->count() }}</span>
                        </div>
                        <small style="font-size: 10px; font-weight: bold; text-transform: uppercase; ">Students</small>
                    </div>
                </div>
            </div>
            @empty
                <p class="text-muted text-center py-4">No active classes found.</p>
            @endforelse
        </div>
    </div>
</div>

</x-admin-layout>
</x-app-layout>
