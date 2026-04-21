<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .syllabus-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transition: transform 0.2s;
        background-color: #fff;
    }
    .syllabus-header {
        background: linear-gradient(135deg, #7a0b37 0%, #a01d52 100%);
        color: white;
        border-radius: 16px;
        padding: 2.5rem 2rem;
    }
    /* Timeline Style for Syllabus Modules */
    .module-item {
        border-left: 3px solid #f0f0f0;
        padding-left: 1.5rem;
        position: relative;
        padding-bottom: 2rem;
    }
    .module-item:last-child {
        border-left-color: transparent;
    }
    .module-item::before {
        content: '';
        position: absolute;
        left: -9px;
        top: 0;
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background-color: #7a0b37;
        border: 3px solid #fff;
        box-shadow: 0 0 0 1px #e9ecef;
    }
    .info-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8e7eb;
        color: #7a0b37;
        border-radius: 10px;
        margin-right: 1rem;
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
    .btn-quick-action:hover {
        color: #7a0b37 !important;
    }
</style>

<x-app-layout>
    <div class="d-flex min-vh-100">
        @include('teacher._sidebar')

        <div class="flex-grow-1 p-4" style="background-color: #fdfdfd; overflow-y: auto;">
            {{-- Breadcrumb --}}
            <nav class="mb-4" aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="{{ route('teacher.subjects.index') }}" class="text-decoration-none" style="color: #7a0b37;">Subjects</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $subject->name }}</li>
                </ol>
            </nav>

            <div class="row g-4">
                {{-- Left Column: Syllabus Content --}}
                <div class="col-lg-8">
                    {{-- Header Card --}}
                    <div class="syllabus-header mb-4 shadow-sm">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge bg-white text-dark bg-opacity-50 mb-2 border-0">{{ $subject->course->code ?? 'CODE' }}</span>
                                <h2 class="fw-bold mb-2">{{ $subject->name }}</h2>
                                <p class="mb-0 opacity-75"><i class="bi bi-mortarboard me-2"></i>{{ $subject->class_name }}</p>
                            </div>
                            <div class="text-end d-none d-md-block">
                                <div class="bg-white bg-opacity-10 rounded-3 p-3 text-center backdrop-blur">
                                    <h4 class="fw-bold mb-0">{{ $subject->students_count ?? 0 }}</h4>
                                    <small class="opacity-75">Students Enrolled</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Description Section --}}
                    <div class="card syllabus-card mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3" style="color: #1a1a1a;">Course Description</h5>
                            <p class="text-muted mb-0" style="line-height: 1.6;">
                                {{ $subject->course->description ?? 'No detailed description available for this course yet.' }}
                            </p>
                        </div>
                    </div>

                    {{-- Syllabus Modules (Static Layout) --}}
                    <div class="card syllabus-card">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold mb-0" style="color: #1a1a1a;">Syllabus Outline</h5>
                                <button class="btn btn-sm btn-primary-soft rounded-3" onclick="openAddModal()">
                                    <i class="bi bi-plus-lg me-1"></i> Add Module
                                </button>
                            </div>

                            <div class="ms-2 mt-3">
                                @forelse($subject->modules as $module)
                                    <div class="module-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="fw-bold text-dark">{{ $module->title }}</h6>
                                                <p class="text-muted small mb-2">{{ $module->description }}</p>
                                                @if($module->duration)
                                                    <span class="badge bg-light text-secondary border">{{ $module->duration }}</span>
                                                @endif
                                            </div>
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-sm btn-light text-muted" title="Edit" onclick='openEditModal(@json($module))'><i class="bi bi-pencil"></i></button>
                                                <button class="btn btn-sm btn-light text-danger" title="Delete" onclick="showDeleteConfirmation({{ $module->id }})"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-4 text-muted">
                                        <i class="bi bi-journal-x fs-3 mb-2 d-block"></i>
                                        <p class="mb-0">No syllabus outline has been added for this subject yet.</p>
                                        <small>You can add modules by editing this subject.</small>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Info & Schedule --}}
                <div class="col-lg-4">
                    {{-- Schedule Card --}}
                    <div class="card syllabus-card mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4" style="color: #1a1a1a;">Class Schedule</h5>
                            @forelse($subject->schedules as $schedule)
                                <div class="d-flex align-items-center mb-3 pb-3 border-bottom last-border-0">
                                    <div class="info-icon">
                                        <i class="bi bi-clock"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark">{{ $schedule->day ?? 'Weekly' }}</h6>
                                        <small class="text-muted">{{ $schedule->time_slot }}</small>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-3">
                                    <i class="bi bi-calendar-x text-muted fs-4 mb-2"></i>
                                    <p class="text-muted small mb-0">No schedule assigned.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Quick Actions --}}
                    <div class="card syllabus-card bg-light border-0">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3 text-muted text-uppercase small">Quick Actions</h6>
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary bg-white border-0 shadow-sm text-start w-100 dropdown-toggle d-flex justify-content-between align-items-center btn-quick-action"
                                type="button" id="studentListDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-people me-2"></i> View Student List
                                </button>
                                <div class="dropdown-menu p-3 shadow border-0" aria-labelledby="studentListDropdown" style="width: 350px;">
                                    <h6 class="dropdown-header">Enrolled Students ({{ $subject->students->count() }})</h6>
                                    @if($subject->students->isNotEmpty())
                                        <ul class="list-unstyled mb-0" style="max-height: 300px; overflow-y: auto;">
                                            @foreach($subject->students as $student)
                                                <li class="py-2 px-2 rounded-2">
                                                    <div class="d-flex align-items-center">
                                                        <div class="d-flex align-items-center justify-content-center rounded-circle me-3 flex-shrink-0"
                                                        style="width: 35px; height: 35px; background-color: #f8e7eb; color: #7a0b37; font-weight: bold; font-size: 0.9rem;">
                                                            {{ strtoupper(substr($student->first_name, 0, 1)) }}
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold text-dark small">{{ $student->first_name }} {{ $student->last_name }}</div>
                                                            <div class="text-muted small text-truncate" style="max-width: 250px;">{{ $student->email }}</div>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <div class="text-center py-3 px-2">
                                            <p class="text-muted small mb-0">No students enrolled yet.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Module Modal --}}
    <div class="modal fade" id="moduleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="moduleModalLabel">Add Module</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="moduleForm">
                        @csrf
                        <input type="hidden" id="module_id" name="id">
                        <input type="hidden" name="subject_id" value="{{ $subject->id }}">

                        <div class="mb-3">
                            <label for="title" class="form-label text-muted small fw-bold">Module Title</label>
                            <input type="text" class="form-control" id="title" name="title" required placeholder="e.g. Introduction to Programming">
                        </div>
                        <div class="mb-3">
                            <label for="duration" class="form-label text-muted small fw-bold">Duration (Optional)</label>
                            <input type="text" class="form-control" id="duration" name="duration" placeholder="e.g. Week 1-2">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label text-muted small fw-bold">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" placeholder="Brief overview of the module..."></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary-soft py-2 fw-bold">Save Module</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteModuleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this module? This action cannot be undone.</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const moduleModal = new bootstrap.Modal(document.getElementById('moduleModal'));
        const moduleForm = document.getElementById('moduleForm');
        const modalTitle = document.getElementById('moduleModalLabel');

        function openAddModal() {
            moduleForm.reset();
            document.getElementById('module_id').value = '';
            modalTitle.innerText = 'Add Module';
            moduleModal.show();
        }

        function openEditModal(module) {
            moduleForm.reset();
            document.getElementById('module_id').value = module.id;
            document.getElementById('title').value = module.title;
            document.getElementById('duration').value = module.duration;
            document.getElementById('description').value = module.description;
            modalTitle.innerText = 'Edit Module';
            moduleModal.show();
        }

        moduleForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(moduleForm);
            const moduleId = document.getElementById('module_id').value;

            let url = "{{ route('teacher.modules.store') }}";
            let method = 'POST';

            if (moduleId) {
                url = `/teacher/modules/${moduleId}`;
                formData.append('_method', 'PUT');
            }

            fetch(url, {
                method: method,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // Reload page to show changes
                } else {
                    alert('Something went wrong!');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        });

        // --- Delete Module Logic ---
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModuleModal'));
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
        let moduleToDeleteId = null;

        function showDeleteConfirmation(id) {
            moduleToDeleteId = id;
            deleteModal.show();
        }

        confirmDeleteBtn.addEventListener('click', function() {
            if (!moduleToDeleteId) return;

            fetch(`/teacher/modules/${moduleToDeleteId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    deleteModal.hide();
                    location.reload();
                } else {
                    alert('Error deleting module.');
                }
            }).catch(err => alert('An error occurred.'));
        });
    </script>
</x-app-layout>
