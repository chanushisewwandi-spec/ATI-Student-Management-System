{{-- Google Fonts & Icons --}}
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('css/teacher.css') }}">

<x-app-layout>
    <style>
        .status-card { border-radius: 12px; border: 1px solid #eee; background: #fff; }
        .status-icon { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }
        .btn-check:checked + .status-present { background-color: #2e7d32 !important; color: white !important; }
        .btn-check:checked + .status-absent { background-color: #c62828 !important; color: white !important; }
        .btn-check:checked + .status-late { background-color: #ef6c00 !important; color: white !important; }
        .status-present { background-color: #e8f5e9; color: #2e7d32; border: none; }
        .status-absent { background-color: #ffebee; color: #c62828; border: none; }
        .status-late { background-color: #fff3e0; color: #ef6c00; border: none; }
        .avatar-circle { width: 35px; height: 35px; background-color: #fce4ec; color: #7a0b37; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; }
    </style>

    <div class="d-flex min-vh-100">
        @include('teacher._sidebar')

        <div class="flex-grow-1 p-4" style="background-color: #fdfdfd; overflow-y: auto;">

            {{-- Breadcrumb Section --}}
            <nav class="mb-3" aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}" class="text-decoration-none" style="color: #7a0b37;">Overview</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Student Attendance</li>
                </ol>
            </nav>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-0" style="color: #1a1a1a;">Student Attendance</h3>
                    <p class="text-muted small mb-0">Record and manage student attendance for your classes</p>
                </div>
            </div>
            <div>
                {{-- Filter Section --}}
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <form method="GET" action="{{ route('teacher.attendance.index') }}" class="row g-3 align-items-end">
                            <div class="col-md-2">
                                <label class="small fw-bold text-muted">Date</label>
                                <input type="date" name="date" value="{{ $date }}" class="form-control bg-light border-0">
                            </div>
                            <div class="col-md-3">
                                <label class="small fw-bold text-muted">Select Course</label>
                                <select name="course_id" class="form-select bg-light border-0">
                                    <option value="">Select Course...</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                            {{ $course->name }} ({{ $course->code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="small fw-bold text-muted">Subject</label>
                                <select name="subject_name" class="form-select bg-light border-0">
                                    <option value="">Select Subject...</option>
                                    @foreach($teacherSubjects as $sub)
                                        <option value="{{ $sub->subject_name }}" {{ request('subject_name') == $sub->subject_name ? 'selected' : '' }}>{{ $sub->subject_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button class="btn text-white w-100 fw-bold" style="background-color: #7a0b37; border-radius: 8px;">Load Students</button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Stats Summary --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card status-card p-3 shadow-sm text-center">
                            <p class="text-muted small mb-1">Total Students</p>
                            <h4 class="fw-bold mb-0">{{ $stats['total'] }}</h4>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card status-card p-3 shadow-sm text-center">
                            <p class="text-success small mb-1">Present</p>
                            <h4 class="fw-bold mb-0 text-success">{{ $stats['present'] }}</h4>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card status-card p-3 shadow-sm text-center">
                            <p class="text-danger small mb-1">Absent</p>
                            <h4 class="fw-bold mb-0 text-danger">{{ $stats['absent'] }}</h4>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card status-card p-3 shadow-sm text-center">
                            <p class="text-warning small mb-1">Late</p>
                            <h4 class="fw-bold mb-0 text-warning">{{ $stats['late'] }}</h4>
                        </div>
                    </div>
                </div>

                {{-- Student List --}}
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-body p-0">
                        @if($students->count() > 0)
                        <form method="POST" action="{{ route('teacher.attendance.store') }}">
                            @csrf
                            <input type="hidden" name="date" value="{{ $date }}">
                            <input type="hidden" name="subject_name" value="{{ $subject_name }}">
                            <input type="hidden" name="course_id" value="{{ $courseId }}">

                            <div class="px-4 py-2">
                                @foreach($students as $student)
                                <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-3">{{ substr($student->first_name, 0, 1) }}</div>
                                        <div class="fw-bold">{{ $student->first_name }} {{ $student->last_name }}</div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <input type="radio" class="btn-check" name="attendance[{{ $student->id }}][status]" id="p-{{ $student->id }}" value="Present" {{ ($existing[$student->id] ?? 'Present') == 'Present' ? 'checked' : '' }}>
                                        <label class="btn btn-sm px-3 status-present" for="p-{{ $student->id }}">Present</label>

                                        <input type="radio" class="btn-check" name="attendance[{{ $student->id }}][status]" id="a-{{ $student->id }}" value="Absent" {{ ($existing[$student->id] ?? '') == 'Absent' ? 'checked' : '' }}>
                                        <label class="btn btn-sm px-3 status-absent" for="a-{{ $student->id }}">Absent</label>

                                        <input type="radio" class="btn-check" name="attendance[{{ $student->id }}][status]" id="l-{{ $student->id }}" value="Late" {{ ($existing[$student->id] ?? '') == 'Late' ? 'checked' : '' }}>
                                        <label class="btn btn-sm px-3 status-late" for="l-{{ $student->id }}">Late</label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="p-4">
                                <button type="submit" class="btn w-100 py-3 text-white fw-bold" style="background-color: #7a0b37; border-radius: 10px;">Save Attendance</button>
                            </div>
                        </form>
                        @else
                            <div class="p-5 text-center text-muted">Please select a subject to load the student list.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
