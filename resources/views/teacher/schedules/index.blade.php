{{-- Bootstrap & Icons --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
{{-- Custom CSS --}}
<link rel="stylesheet" href="{{ asset('css/teacher.css') }}">

<!-- Ensure CSRF Token is available -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
    .day-section h6 {
        font-size: 0.9rem;
        letter-spacing: 0.5px;
    }
    .card {
        transition: transform 0.2s ease;
    }
    .card:hover {
        transform: translateY(-2px);
    }
    .btn-light:hover {
        background-color: #f0f0f0;
    }
    .slot-item:hover {
        background-color: #f2f2f2 !important;
        transform: translateX(5px);
    }
    .btn-group .btn:hover {
        transform: translateY(-2px);
    }
</style>

<x-app-layout>
    <div class="d-flex min-vh-100">

        {{-- Sidebar එක ඇතුළත් කිරීම --}}
        @include('teacher._sidebar')

        {{-- Main Content Area --}}
        <div class="flex-grow-1 p-4" style="background-color: #fdfdfd; overflow-y: auto;">

            {{-- Breadcrumb Section --}}
            <nav class="mb-3" aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}" class="text-decoration-none" style="color: #7a0b37;">Overview</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Class Schedule</li>
                </ol>
            </nav>

            {{-- Header Section --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-0" style="color: #1a1a1a;">My Class Schedule</h3>
                    <p class="text-muted small mb-0">View and manage your weekly teaching time slots</p>
                </div>
                <button type="button" class="btn text-white px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addScheduleModal" style="background-color: #7a0b37; border-radius: 8px;">
                    <i class="bi bi-plus-lg me-1"></i> Add Slot
                </button>
            </div>

            <div id="alert-container"></div>

            {{-- Schedule Table Card --}}
            <div class="schedule-container">
                @php
                    // දත්ත දින අනුව group කිරීම
                    $groupedSchedules = $schedules->groupBy('day');
                    // දවස් නිවැරදි පිළිවෙලට පෙන්වීමට array එකක්
                    $daysOrder = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                @endphp

                @forelse($daysOrder as $day)
                    @if(isset($groupedSchedules[$day]))
                        {{-- ප්‍රධාන Card එක (දවස සහ එම දවසේ සියලුම slots මෙයට ඇතුළත් වේ) --}}
                        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px; background-color: #ffffff;">
                            <div class="card-body p-4">
                                {{-- දවසේ නම (Card එක ඇතුළත උඩින්ම) --}}
                                <h5 class="fw-bold mb-4" style="color: #333; border-bottom: 1px solid #eee; padding-bottom: 15px;">
                                    {{ $day }}
                                </h5>

                                <div class="slots-wrapper">
                                    @foreach($groupedSchedules[$day] as $schedule)
                                        {{-- එක් එක් Time Slot එක සඳහා ඇතුළත ඇති අළු පැහැති කුඩා Card/Row එක --}}
                                        <div class="slot-item mb-3 p-3" style="background-color: #f8f9fa; border-radius: 12px; transition: 0.3s;">
                                            <div class="row align-items-center">
                                                {{-- Time Slot --}}
                                                <div class="col-md-2 border-end">
                                                    <div class="d-flex align-items-center" style="color: #7a0b37;">
                                                        <i class="bi bi-clock-fill me-2"></i>
                                                        <span class="fw-bold small">{{ $schedule->time_slot }}</span>
                                                    </div>
                                                </div>

                                                {{-- Subject & Class Info --}}
                                                <div class="col-md-7 ps-4">
                                                    <h6 class="fw-bold mb-1" style="color: #1a1a1a;">{{ $schedule->subject_name }}</h6>
                                                    <p class="text-muted small mb-0">{{ $schedule->class_name }} - {{ $schedule->course_id ?? 'N/A' }}</p>
                                                </div>

                                                {{-- Action Buttons --}}
                                                <div class="col-md-3 text-end">
                                                    <div class="btn-group">
                                                        <button onclick="openEditModal({{ json_encode($schedule) }})" class="btn btn-sm btn-outline-primary border-0 bg-white shadow-sm me-2" style="border-radius: 8px;">
                                                            <i class="bi bi-pencil-square text-primary"></i>
                                                        </button>
                                                        <button onclick="deleteSchedule({{ $schedule->id }})" class="btn btn-sm btn-outline-danger border-0 bg-white shadow-sm" style="border-radius: 8px;">
                                                            <i class="bi bi-trash3"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="card border-0 shadow-sm p-5 text-center" style="border-radius: 15px;">
                        <i class="bi bi-calendar-x fs-1 text-muted mb-3"></i>
                        <p class="text-muted fw-bold">No schedule slots found for this week.</p>
                    </div>
                @endforelse
            </div>
        </div> {{-- End Main Content Area --}}
    </div> {{-- End Main Wrapper --}}

    {{-- Add Schedule Modal --}}
    <div class="modal fade" id="addScheduleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Add New Schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addScheduleForm">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Day</label>
                            <select name="day" class="form-select" required>
                                <option value="" selected disabled>Select Day</option>
                                <option value="Monday">Monday</option>
                                <option value="Tuesday">Tuesday</option>
                                <option value="Wednesday">Wednesday</option>
                                <option value="Thursday">Thursday</option>
                                <option value="Friday">Friday</option>
                                <option value="Saturday">Saturday</option>
                                <option value="Sunday">Sunday</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Time Slot</label>
                            <input type="text" name="time_slot" class="form-control" placeholder="e.g. 08:30 AM - 10:30 AM" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Subject Name</label>
                            <select name="subject_name" id="add_subject_name" class="form-select" required onchange="updateCourseId(this, 'add_course_id')">
                                <option value="" selected disabled>Select Subject</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->name }}" data-course-id="{{ $subject->course->id ?? '' }}">{{ $subject->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Class Name</label>
                            <input type="text" name="class_name" class="form-control" placeholder="e.g. Full time / Part time" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Course ID</label>
                            <input type="text" name="course_id" id="add_course_id" class="form-control" readonly>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn text-white" style="background-color: #7a0b37;" onclick="saveSchedule()">Save Schedule</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Schedule Modal --}}
    <div class="modal fade" id="deleteScheduleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger">Delete Schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted">Are you sure you want to delete this schedule slot? This action cannot be undone.</p>
                    <input type="hidden" id="delete_id">
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger text-white" onclick="confirmDeleteSchedule()">Delete</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Schedule Modal --}}
    <div class="modal fade" id="editScheduleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Edit Schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editScheduleForm">
                        <input type="hidden" name="id" id="edit_id">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Day</label>
                            <select name="day" id="edit_day" class="form-select" required>
                                <option value="Monday">Monday</option>
                                <option value="Tuesday">Tuesday</option>
                                <option value="Wednesday">Wednesday</option>
                                <option value="Thursday">Thursday</option>
                                <option value="Friday">Friday</option>
                                <option value="Saturday">Saturday</option>
                                <option value="Sunday">Sunday</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Time Slot</label>
                            <input type="text" name="time_slot" id="edit_time_slot" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Subject Name</label>
                            <select name="subject_name" id="edit_subject_name" class="form-select" required onchange="updateCourseId(this, 'edit_course_id')">
                                <option value="" disabled>Select Subject</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->name }}" data-course-id="{{ $subject->course->id ?? '' }}">{{ $subject->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Class Name</label>
                            <input type="text" name="class_name" id="edit_class_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Course ID</label>
                            <input type="text" name="course_id" id="edit_course_id" class="form-control" readonly>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn text-white" style="background-color: #7a0b37;" onclick="updateSchedule()">Update Schedule</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function updateCourseId(selectElement, targetInputId) {
            const selectedOption = selectElement.options[selectElement.selectedIndex];
            const courseId = selectedOption.getAttribute('data-course-id');
            document.getElementById(targetInputId).value = courseId ? courseId : '';
        }

        function showAlert(message, type = 'success') {
            const alertContainer = document.getElementById('alert-container');
            alertContainer.innerHTML = `
                <div class="alert alert-${type} alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'} me-2"></i> ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            setTimeout(() => {
                const alert = bootstrap.Alert.getOrCreateInstance(alertContainer.querySelector('.alert'));
                if(alert) alert.close();
            }, 3000);
        }

        function saveSchedule() {
            const form = document.getElementById('addScheduleForm');
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            fetch("{{ route('teacher.schedule.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message);
                    const modal = bootstrap.Modal.getInstance(document.getElementById('addScheduleModal'));
                    modal.hide();
                    form.reset();
                    setTimeout(() => location.reload(), 1000); // Reload to show new data
                } else {
                    showAlert('Error adding schedule. Please check inputs.', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('An unexpected error occurred.', 'danger');
            });
        }

        function openEditModal(schedule) {
            document.getElementById('edit_id').value = schedule.id;
            document.getElementById('edit_day').value = schedule.day;
            document.getElementById('edit_time_slot').value = schedule.time_slot;
            document.getElementById('edit_subject_name').value = schedule.subject_name;
            document.getElementById('edit_class_name').value = schedule.class_name;
            document.getElementById('edit_course_id').value = schedule.course_id || '';

            const modal = new bootstrap.Modal(document.getElementById('editScheduleModal'));
            modal.show();
        }

        function updateSchedule() {
            const form = document.getElementById('editScheduleForm');
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            const id = data.id;

            fetch(`/teacher/schedule/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message);
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editScheduleModal'));
                    modal.hide();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showAlert('Error updating schedule.', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('An unexpected error occurred.', 'danger');
            });
        }

        function deleteSchedule(id) {
            document.getElementById('delete_id').value = id;
            const modal = new bootstrap.Modal(document.getElementById('deleteScheduleModal'));
            modal.show();
        }

        function confirmDeleteSchedule() {
            const id = document.getElementById('delete_id').value;
            const modalEl = document.getElementById('deleteScheduleModal');
            const modal = bootstrap.Modal.getInstance(modalEl);

            fetch(`/teacher/schedule/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message);
                    modal.hide();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showAlert('Error deleting schedule.', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('An unexpected error occurred.', 'danger');
            });
        }
    </script>
</x-app-layout>
