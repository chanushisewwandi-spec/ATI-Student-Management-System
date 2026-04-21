@extends('layouts.student_app')

@section('title', 'My Subjects')

@section('content')
<style>
    /* Global Styles for this page */
    .text-maroon { color: #78013f !important; }
    .bg-maroon-light { background-color: rgba(120, 1, 63, 0.05); }

    .subject-card {
        border: none;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        transition: transform 0.2s ease;
        height: 100%;
        border-top: 4px solid #78013f; /* Top border for a modern look */
    }
    .subject-card:hover { transform: translateY(-5px); }

    .info-row { display: flex; align-items: center; margin-bottom: 8px; font-size: 0.9rem; }
    .info-row i { width: 25px; color: #78013f; }

    .btn-details {
        background-color: #78013f;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 8px;
        font-size: 0.85rem;
        text-decoration: none;
        display: block;
        text-align: center;
        margin-top: 15px;
    }
    .btn-details:hover { background-color: #5a012f; color: white; }
</style>

<div class="container-fluid py-3">
    <div class="mb-4">
        <h2 class="fw-bold text-maroon mb-1">My Enrolled Subjects</h2>
        <p class="text-muted small">Overview of your registered academic courses.</p>
    </div>

    {{-- Important: Ensure row and g-4 are present --}}
    <div class="row g-4">
        @forelse($subjects as $subject)
            <div class="col-xl-3 col-lg-4 col-md-6"> {{-- 4 cards on XL screens, 3 on LG --}}
                <div class="card subject-card">
                    <div class="card-body p-4">
                        <h4 class="fw-bold text-dark mb-3">{{ data_get($subject, 'name') }}</h4>

                        <div class="info-row">
                            <i class="fas fa-user-circle"></i>
                            <span>{{ data_get($subject, 'teacher.name') ?? 'No Teacher' }}</span>
                        </div>

                        <div class="info-row">
                            <i class="fas fa-layer-group"></i>
                            <span>{{ data_get($subject, 'class_name') }}</span>
                        </div>

                        <div class="info-row">
                            <i class="fas fa-check-double"></i>
                            <span class="text-success fw-bold" style="font-size: 0.8rem;">Enrolled</span>
                        </div>

                        <a href="{{ route('student.subjects.detail', data_get($subject, 'id')) }}" class="btn-details">
                            View Subject Details <i class="fas fa-chevron-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div><br>
        @empty
            <div class="col-12"><p class="text-muted text-center">No subjects found.</p></div>
        @endforelse
    </div>
</div>
@endsection
