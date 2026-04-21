@extends('layouts.student_app')

@section('title', 'Class Timetable')

@section('content')
<style>
    /* Theme Colors */
    :root {
        --maroon-main: #78013f;
        --maroon-light: rgba(120, 1, 63, 0.05);
        --maroon-hover: #5a012f;
    }

    .text-maroon { color: var(--maroon-main) !important; }

    /* Main Wrapper */
    .timetable-container {
        padding: 10px;
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Timetable Block */
    .day-wrapper {
        display: flex;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-bottom: 25px;
        overflow: hidden;
        border: 1px solid #f0f0f0;
    }

    /* Vertical Day Header (Desktop) */
    .day-side-header {
        background: var(--maroon-main);
        color: white;
        writing-mode: vertical-lr;
        transform: rotate(180deg);
        text-align: center;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 3px;
        padding: 20px 15px;
        width: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    /* Content Area */
    .schedule-content {
        flex: 1;
        padding: 25px;
    }

    /* Individual Slot Card */
    .slot-card {
        background: #fff;
        border: 1px solid #f1f1f1;
        border-left: 5px solid var(--maroon-main);
        border-radius: 12px;
        padding: 18px;
        height: 100%;
        transition: all 0.3s ease;
    }

    .slot-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(120, 1, 63, 0.1);
        border-color: var(--maroon-main);
    }

    .time-badge {
        display: inline-block;
        background: var(--maroon-light);
        color: var(--maroon-main);
        padding: 5px 15px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
        margin-bottom: 12px;
    }

    .subject-name {
        font-weight: 700;
        font-size: 1.05rem;
        color: #2d3748;
        margin-bottom: 8px;
        display: block;
    }

    .class-info {
        font-size: 0.9rem;
        color: #718096;
        display: flex;
        align-items: center;
    }

    .class-info i {
        margin-right: 8px;
        color: var(--maroon-main);
    }

    /* Mobile Responsive Adjustments */
    @media (max-width: 768px) {
        .day-wrapper {
            flex-direction: column;
        }

        .day-side-header {
            writing-mode: horizontal-tb;
            transform: none;
            width: 100%;
            padding: 12px;
            letter-spacing: 1px;
            font-size: 1rem;
        }

        .schedule-content {
            padding: 15px;
        }

        .slot-card {
            margin-bottom: 10px;
        }
    }
</style>

<div class="timetable-container">
    <div class="mb-4">
        <h2 class="fw-bold text-maroon mb-1">
            <i class="fas fa-calendar-alt me-2"></i> Weekly Class Schedule
        </h2>
        <p class="text-muted small">Your structured academic timetable for the current semester.</p>
    </div>

    @forelse($timetableData as $day => $schedule)
        <div class="day-wrapper">
            <div class="day-side-header">
                {{ $day }}
            </div>

            <div class="schedule-content">
                <div class="row g-3">
                    @foreach($schedule as $value)
                        <div class="col-xl-4 col-lg-6 col-md-6">
                            <div class="slot-card">
                                <div class="time-badge">
                                    <i class="far fa-clock me-1"></i> {{ $value['time_slot'] }}
                                </div>
                                <span class="subject-name">{{ $value['subject_name'] }}</span>
                                <div class="class-info">
                                    <i class="fas fa-door-open"></i>
                                    <span>Class: <strong>{{ $value['class_name'] }}</strong></span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm p-5 text-center">
            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No timetable records found.</h5>
            <p class="small text-secondary">Please contact the administration if this is an error.</p>
        </div>
    @endforelse
</div>
@endsection
