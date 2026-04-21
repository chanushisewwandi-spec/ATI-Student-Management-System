@extends('layouts.student_app')

@section('title', data_get($subjectData, 'name'))

@section('content')
<style>
    .text-maroon { color: #78013f !important; }
    .info-box { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: #fff; padding: 25px; }

    .detail-row { display: flex; align-items: center; margin-bottom: 20px; }
    .icon-circle {
        width: 45px; height: 45px;
        background: rgba(120, 1, 63, 0.1);
        color: #78013f;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        margin-right: 15px;
        font-size: 1.2rem;
    }

    .performance-item {
        border: 1px solid #f0f0f0;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: 0.3s;
    }
    .performance-item:hover { border-left: 5px solid #78013f; background: #fafafa; }

    .grade-box {
        width: 45px; height: 45px;
        background: #78013f;
        color: white;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-weight: bold;
        margin-right: 15px;
    }
</style>

<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('student.subjects') }}" class="text-maroon text-decoration-none fw-bold">
            <i class="fas fa-arrow-left me-2"></i> Back to Subjects
        </a>
    </div><br>

    <div class="row g-4">
        {{-- Instructor & Subject Info --}}
        <div class="col-lg-5">
            <div class="info-box h-100">
                <h4 class="fw-bold text-maroon mb-4">{{ data_get($subjectData, 'name') }}</h4>

                <div class="detail-row">
                    <div class="icon-circle"><i class="fas fa-chalkboard-teacher"></i></div>
                    <div>
                        <small class="text-muted d-block">Instructor</small>
                        <span class="fw-bold">{{ data_get($subjectData, 'teacher.name') ?? 'Not Assigned' }}</span>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="icon-circle"><i class="fas fa-envelope"></i></div>
                    <div>
                        <small class="text-muted d-block">Contact Email</small>
                        <span class="fw-bold">{{ data_get($subjectData, 'teacher.email') ?? 'N/A' }}</span>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="icon-circle"><i class="fas fa-users"></i></div>
                    <div>
                        <small class="text-muted d-block">Class Schedule</small>
                        <span class="fw-bold">{{ data_get($subjectData, 'class_name') }}</span>
                    </div>
                </div>
            </div>
        </div><br>

        {{-- Academic Progress Section --}}
        <div class="col-lg-7">
            <div class="info-box h-100">
                <h4 class="fw-bold text-maroon mb-4"><i class="fas fa-chart-line me-2"></i> Academic Progress</h4>

                @forelse($studentMarks as $mark)
                    <div class="performance-item shadow-sm">
                        <div class="d-flex align-items-center">
                            <div class="grade-box">{{ data_get($mark, 'grade') ?? '?' }}</div>
                            <div>
                                <h5 class="fw-bold mb-0">{{ data_get($mark, 'exam_name') }}</h5>
                                <small class="text-muted">Dated: {{ data_get($mark, 'created_at') ? data_get($mark, 'created_at')->format('d M Y') : 'N/A' }}</small>
                            </div>
                        </div>
                        <div class="text-end">
                            <h5 class="fw-bold text-maroon mb-0">{{ data_get($mark, 'marks') }}%</h5>
                            <small class="text-muted fw-bold small">SCORE</small>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <p class="text-muted small">No performance records found yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
