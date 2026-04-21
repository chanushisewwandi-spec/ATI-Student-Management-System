<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    .card-hover {
        transition: all 0.3s ease;
    }
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }
    .btn-primary-soft {
        background-color: #f8e7eb;
        color: #7a0b37;
        border: none;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-primary-soft:hover {
        background-color: #7a0b37;
        color: #ffffff;
    }
</style>

<x-app-layout>
    {{-- Main Wrapper - Flexbox භාවිතා කර Sidebar සහ Content වෙන් කිරීම --}}
    <div class="d-flex min-vh-100">

        {{-- 1. Sidebar ඇතුළත් කිරීම --}}
        @include('teacher._sidebar')

        {{-- 2. Main Content Area --}}
        <div class="flex-grow-1 p-4" style="background-color: #fdfdfd; overflow-y: auto;">

            {{-- Breadcrumb Section --}}
            <nav class="mb-3" aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}" class="text-decoration-none" style="color: #7a0b37;">Overview</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Subjects</li>
                </ol>
            </nav>
            {{-- Header Section --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-0" style="color: #1a1a1a;">My Subjects</h3>
                    <p class="text-muted small mb-0">Manage your teaching subjects and classes</p>
                </div>
                {{-- Total Subjects Stats Badge --}}
                <div class="d-flex align-items-center bg-white p-3 rounded-4 shadow-sm border border-light">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background-color: #f8e7eb;">
                        <i class="bi bi-journal-bookmark-fill fs-4" style="color: #7a0b37;"></i>
                    </div>
                    <div class="border-start ps-3">
                        <p class="mb-0 text-muted small text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Total Subjects</p>
                        <span class="fs-4 fw-bold text-dark">{{ $subjects->total() }}</span>
                    </div>
                </div>
            </div>
            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm mb-4" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            {{-- Subjects Grid --}}
            <div class="row g-4">
                @forelse($subjects as $subject)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 border-0.5 shadow-sm p-2 card-hover" style="border-radius: 16px;">
                            <div class="card-body">
                                {{-- Card Top --}}
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    @php
                                        $initials = collect(explode(' ', $subject->name))
                                        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                        ->join('');
                                    @endphp
                                    <div class="d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px; background-color: #f8e7eb; color: #7a0b37; border: 2px solid #f8e7eb; border-radius: 12px; font-weight: bold; font-size: 1.1rem;">
                                        {{ substr($initials, 0, 2) }}
                                    </div>
                                    <span class="badge rounded-pill" style="background-color: #f2f2f2; color: #6c757d; font-weight: 600; font-size: 0.75rem; padding: 8px 12px; border: 1px solid #e9ecef;">
                                        {{  $subject->course->code ?? $subject->course_id }}
                                    </span>
                                </div>

                                <h5 class="fw-bold mb-1" style="color: #1a1a1a;">{{ $subject->name }}</h5>
                                <p class="text-muted small mb-4">{{ $subject->class_name }}</p>

                                <hr style="opacity: 0.1;">

                                <div class="mb-4">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted small"><i class="bi bi-people me-1"></i> Students</span>
                                        <span class="fw-bold small">{{ $subject->students_count }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted small"><i class="bi bi-clock me-1"></i> Schedule</span>
                                        <span class="fw-bold small text-end">
                                            @if($subject->schedules->count() > 0)
                                                {{ $subject->schedules->first()->time_slot ?? 'N/A' }}
                                            @else
                                                <span class="text-danger">Not Scheduled</span>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="d-grid">
                                    <a href="{{ route('teacher.subjects.show', $subject) }}" class="btn btn-primary-soft py-2 rounded-3">
                                        View Syllabus
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">No subjects assigned yet.</p>
                    </div>
                @endforelse
            </div>
        </div> {{-- End Main Content Area --}}
    </div> {{-- End Main Wrapper --}}
</x-app-layout>
