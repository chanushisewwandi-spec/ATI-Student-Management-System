{{-- Google Fonts & Icons --}}
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('css/teacher.css') }}">

<x-app-layout>
    <div class="d-flex min-vh-100">

        {{-- Sidebar --}}
        @include('teacher._sidebar')

        {{-- Main Content Area --}}
        <div class="flex-grow-1 p-4" style="background-color: #fdfdfd; overflow-y: auto;">

            {{-- Breadcrumb --}}
            <nav class="mb-3" aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}" class="text-decoration-none" style="color: #7a0b37;">Overview</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Assignments</li>
                </ol>
            </nav>

            {{-- Header Section --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-0" style="color: #1a1a1a;"> Assignments</h3>
                    <p class="text-muted small mb-0">Create and manage tasks for your students</p>
                </div>
                <button class="btn text-white px-4 py-2 shadow-sm" style="background-color: #7a0b37; border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#addAssignmentModal">
                    <i class="bi bi-plus-lg me-1"></i> New Assignment
                </button>
            </div>

            {{-- Success Message Container --}}
            <div id="alertContainer"></div>

            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                </div>
            @endif

            {{-- Assignments List --}}
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-0">
                    @forelse($assignments as $a)
                        <div class="p-4 border-bottom assignment-card-item" id="row-{{ $a->id }}">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center mb-2">
                                        <h5 class="fw-bold mb-0 me-3" style="color: #1a1a1a;">{{ $a->title }}</h5>
                                        @if($a->subject)
                                        <span class="badge" style="background-color: #7f001e; color: #ffffff; font-weight: 500;" class="ms-1">
                                            {{ $a->subject->name }} ( {{ $a->class_name }})
                                        </span>
                                        @endif
                                    </div>
                                    <p class="text-muted small mb-3">
                                        <i class="bi bi-calendar-check me-1"></i> Due:
                                        <span class="fw-bold text-dark">
                                            {{ $a->due_date ? $a->due_date->format('d M, Y') : 'No deadline' }}
                                        </span>
                                    </p>
                                    <div class="text-secondary" style="font-size: 0.95rem;">
                                        {{ Str::limit($a->description, 180) }}
                                    </div>
                                </div>
                                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                    <div class="btn-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                        <button class="btn btn-light px-3" title="View" data-bs-toggle="modal" data-bs-target="#viewAssignmentModal"
                                                data-title="{{ $a->title }}"
                                                data-description="{{ $a->description }}"
data-class="{{ $a->class_name }}"
                                                data-subject="{{ $a->subject->name ?? 'No Subject' }}"
                                                data-due="{{ $a->due_date ? $a->due_date->format('Y-m-d') : 'No deadline' }}">
                                            <i class="bi bi-eye text-info"></i>
                                        </button>
                                        <button class="btn btn-light px-3 border-start" title="Edit" data-bs-toggle="modal" data-bs-target="#editAssignmentModal"
                                                data-id="{{ $a->id }}"
                                                data-title="{{ $a->title }}"
                                                data-description="{{ $a->description }}"
                                                data-class="{{ $a->class_name }}"
                                                data-subject="{{ $a->subject_id }}"
                                                data-due="{{ $a->due_date ? $a->due_date->format('Y-m-d') : '' }}">
                                            <i class="bi bi-pencil-square text-secondary"></i>
                                        </button>
                                        <button class="btn btn-light px-3 border-start" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteAssignmentModal"
                                                data-id="{{ $a->id }}" data-title="{{ $a->title }}">
                                            <i class="bi bi-trash3 text-danger"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-file-earmark-text text-muted opacity-25" style="font-size: 4rem;"></i>
                            <p class="text-muted mt-3">No assignments posted yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $assignments->links() }}
            </div>

        </div>
    </div>

    {{-- --- MODALS --- --}}

    {{-- Add Modal --}}
    <div class="modal fade" id="addAssignmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">New Assignment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addAssignmentForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Subject</label>
                                <select name="subject_id" class="form-select">
                                    <option value="">Select Subject</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Class Name</label>
                                <input type="text" name="class_name" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Due Date</label>
                            <input type="date" name="due_date" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn text-white" style="background-color: #7a0b37;">Save Assignment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- View Modal --}}
    <div class="modal fade" id="viewAssignmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="vTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                        <div class="mb-3">
                            <span class="badge" style="background-color: #f8e7eb; color: #7a0b37;" id="vClass"></span>
                            <span class="badge ms-1" style="background-color: #f8e7eb; color: #7a0b37; font-weight: 500;" id="vSubject"></span>
                            <span class="text-muted small ms-2"><i class="bi bi-clock"></i> Due: <span id="vDue"></span></span>
                        </div>
                    <p class="text-secondary" id="vDesc"></p>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div class="modal fade" id="editAssignmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Assignment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editAssignmentForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Title</label>
                            <input type="text" id="eTitle" name="title" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Subject</label>
                                <select id="eSubject" name="subject_id" class="form-select">
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Class</label>
                                <input type="text" id="eClass" name="class_name" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Due Date</label>
                            <input type="date" id="eDue" name="due_date" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea id="eDesc" name="description" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn text-white" style="background-color: #7a0b37;">Update Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div class="modal fade" id="deleteAssignmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content border-0 shadow text-center p-3">
                <div class="modal-body">
                    <i class="bi bi-trash3 text-danger mb-3" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold">Delete?</h5>
                    <p class="small text-muted">Are you sure you want to delete <b id="delName"></b>?</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">No, Keep</button>
                        <button type="button" id="confirmDelete" class="btn btn-danger btn-sm px-3">Yes, Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>

<style>
    .assignment-card-item:last-child { border-bottom: none !important; }
    .assignment-card-item:hover { background-color: #fafafa; transition: 0.2s; }
</style>

<script>
    const csrf = "{{ csrf_token() }}";

    function showMsg(msg) {
        document.getElementById('alertContainer').innerHTML = `
            <div class="alert alert-success border-0 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill me-2"></i> ${msg}
            </div>`;
        setTimeout(() => location.reload(), 1000); // Reload to update list
    }

    // --- ADD ---
    document.getElementById('addAssignmentForm').onsubmit = async (e) => {
        e.preventDefault();
        const res = await fetch("{{ route('teacher.assignments.store') }}", {
            method: "POST",
            body: new FormData(e.target),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if(data.success) showMsg(data.message);
    };

    // --- VIEW ---
    document.getElementById('viewAssignmentModal').addEventListener('show.bs.modal', (e) => {
        const btn = e.relatedTarget;
        document.getElementById('vTitle').innerText = btn.dataset.title;
        document.getElementById('vClass').innerText = btn.dataset.class;
        document.getElementById('vSubject').innerText = btn.dataset.subject;
        document.getElementById('vDue').innerText = btn.dataset.due;
        document.getElementById('vDesc').innerText = btn.dataset.description;
    });

    // --- EDIT ---
    document.getElementById('editAssignmentModal').addEventListener('show.bs.modal', (e) => {
        const btn = e.relatedTarget;
        document.getElementById('edit_id').value = btn.dataset.id;
        document.getElementById('eTitle').value = btn.dataset.title;
        document.getElementById('eClass').value = btn.dataset.class;
        document.getElementById('eSubject').value = btn.dataset.subject;
        document.getElementById('eDue').value = btn.dataset.due;
        document.getElementById('eDesc').value = btn.dataset.description;
    });

    document.getElementById('editAssignmentForm').onsubmit = async (e) => {
        e.preventDefault();
        const id = document.getElementById('edit_id').value;
        const res = await fetch(`/teacher/assignments/${id}`, {
            method: "POST", // Spoofing PUT
            body: new FormData(e.target),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if(data.success) showMsg(data.message);
    };

    // --- DELETE ---
    let activeDelId = null;
    document.getElementById('deleteAssignmentModal').addEventListener('show.bs.modal', (e) => {
        const btn = e.relatedTarget;
        activeDelId = btn.dataset.id;
        document.getElementById('delName').innerText = btn.dataset.title;
    });

    document.getElementById('confirmDelete').onclick = async () => {
        const res = await fetch(`/teacher/assignments/${activeDelId}`, {
            method: "DELETE",
            headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if(data.success) showMsg(data.message);
    };
</script>
