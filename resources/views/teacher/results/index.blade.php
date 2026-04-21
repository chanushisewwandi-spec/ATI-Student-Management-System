{{-- Bootstrap & Icons --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
{{-- Custom CSS --}}
<link rel="stylesheet" href="{{ asset('css/teacher.css') }}">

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
                    <li class="breadcrumb-item active" aria-current="page">Results Management</li>
                </ol>
            </nav>

            {{-- Header Section --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-0" style="color: #1a1a1a;">Results Management</h3>
                    <p class="text-muted small mb-0">Record and manage student examination marks</p>
                </div>
                <button type="button" class="btn text-white px-4 py-2 shadow-sm" style="background-color: #7a0b37; border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#addResultModal">
                    <i class="bi bi-plus-lg me-1"></i> Add New Result
                </button>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                </div>
            @endif

            {{-- Results Table Card --}}
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 text-uppercase small fw-bold text-muted">Student</th>
                                    <th class="py-3 text-uppercase small fw-bold text-muted">Class & Subject</th>
                                    <th class="py-3 text-uppercase small fw-bold text-muted">Exam Type</th>
                                    <th class="py-3 text-uppercase small fw-bold text-muted">Marks</th>
                                    <th class="py-3 text-uppercase small fw-bold text-muted text-center">Grade</th>
                                    <th class="py-3 text-center text-uppercase small fw-bold text-muted">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($results as $result)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px; background-color: #f8f9fc; color: #7a0b37; font-weight: bold; border: 1px solid #eee;">
                                                {{ substr(data_get($result, 'student.first_name'), 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ data_get($result, 'student.first_name') }} {{ data_get($result, 'student.last_name') }}</div>
                                                <div class="text-muted small">ID: {{ $result->student_id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $result->subject_name }}</div>
                                        <div class="text-muted small">{{ $result->class_name }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-2 py-1 fw-normal">
                                            {{ $result->exam_name }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold">{{ $result->marks }}%</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill px-3 py-2" style="background-color: {{ $result->marks >= 40 ? '#e7f5ee' : '#fceef3' }}; color: {{ $result->marks >= 40 ? '#198754' : '#7a0b37' }}; min-width: 45px;">
                                            {{ $result->grade }}
                                        </span>
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="btn-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                            <button type="button" class="btn btn-sm btn-light border-end edit-result-btn" title="Edit" data-result-id="{{ $result->id }}">
                                                <i class="bi bi-pencil-square text-primary"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-light delete-result-btn" title="Delete" data-result-id="{{ $result->id }}" data-student-name="{{ data_get($result, 'student.first_name') }} {{ data_get($result, 'student.last_name') }}" data-subject="{{ $result->subject_name }}">
                                                <i class="bi bi-trash3 text-danger"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-trophy d-block fs-1 mb-2 opacity-25"></i>
                                        No results recorded yet.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Pagination --}}
            <div class="mt-4 d-flex justify-content-center">
                {{ $results->links() }}
            </div>

        </div> {{-- End Main Content Area --}}
    </div> {{-- End Main Wrapper --}}

    {{-- Add Result Modal --}}
    <div class="modal fade" id="addResultModal" tabindex="-1" aria-labelledby="addResultModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title" id="addResultModalLabel">Add New Result</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addResultForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="student_id" class="form-label">Student</label>
                            <select name="student_id" id="student_id" class="form-select" required>
                                <option value="">Select a student</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}">{{ $student->first_name }} {{ $student->last_name }} ({{ $student->class_name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="class_name" class="form-label">Class Name</label>
                            <input type="text" name="class_name" id="class_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject_name" class="form-label">Subject Name</label>
                            <input type="text" name="subject_name" id="subject_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="exam_name" class="form-label">Exam Name</label>
                            <input type="text" name="exam_name" id="exam_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="marks" class="form-label">Marks</label>
                            <input type="number" name="marks" id="marks" class="form-control" min="0" max="100" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn text-white" style="background-color: #7a0b37;">Save Result</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit Result Modal --}}
    <div class="modal fade" id="editResultModal" tabindex="-1" aria-labelledby="editResultModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title" id="editResultModalLabel">Edit Result</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editResultForm">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <input type="hidden" id="edit_result_id" name="result_id">
                        <div class="mb-3">
                            <label for="edit_student_id" class="form-label">Student</label>
                            <select name="student_id" id="edit_student_id" class="form-select" required>
                                <option value="">Select a student</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}">{{ $student->first_name }} {{ $student->last_name }} ({{ $student->class_name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_class_name" class="form-label">Class Name</label>
                            <input type="text" name="class_name" id="edit_class_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_subject_name" class="form-label">Subject Name</label>
                            <input type="text" name="subject_name" id="edit_subject_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_exam_name" class="form-label">Exam Name</label>
                            <input type="text" name="exam_name" id="edit_exam_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_marks" class="form-label">Marks</label>
                            <input type="number" name="marks" id="edit_marks" class="form-control" min="0" max="100" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn text-white" style="background-color: #7a0b37;">Update Result</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Result Modal --}}
    <div class="modal fade" id="deleteResultModal" tabindex="-1" aria-labelledby="deleteResultModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteResultModalLabel">Delete Result</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this result? This action cannot be undone.</p>
                    <div id="deleteResultInfo" class="text-muted small"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="confirmDeleteBtn" class="btn btn-danger">Delete Result</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('addResultForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;

            // Disable button and show loading
            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...';

            fetch('{{ route("teacher.results.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('addResultModal'));
                    modal.hide();

                    // Reset form
                    this.reset();

                    // Show success message
                    showAlert('success', data.message);

                    // Reload page to update table (or implement dynamic update)
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    // Handle validation errors
                    if (data.errors) {
                        let errorMessage = 'Please fix the following errors:\n';
                        for (let field in data.errors) {
                            errorMessage += `- ${data.errors[field][0]}\n`;
                        }
                        showAlert('danger', errorMessage);
                    } else {
                        showAlert('danger', 'An error occurred while saving the result.');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('danger', 'An error occurred. Please try again.');
            })
            .finally(() => {
                // Re-enable button
                submitButton.disabled = false;
                submitButton.innerHTML = originalText;
            });
        });

        function showAlert(type, message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} border-0 shadow-sm mb-4`;
            alertDiv.setAttribute('role', 'alert');
            alertDiv.innerHTML = `<i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'} me-2"></i> ${message}`;
            document.querySelector('.flex-grow-1.p-4').insertBefore(alertDiv, document.querySelector('.card'));

            // Auto remove after 5 seconds
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }

        // Edit Result Functionality
        document.querySelectorAll('.edit-result-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const resultId = this.getAttribute('data-result-id');

                fetch(`{{ url('teacher/results') }}/${resultId}/edit`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    // Populate edit modal
                    document.getElementById('edit_result_id').value = data.result.id;
                    document.getElementById('edit_student_id').value = data.result.student_id;
                    document.getElementById('edit_class_name').value = data.result.class_name;
                    document.getElementById('edit_subject_name').value = data.result.subject_name;
                    document.getElementById('edit_exam_name').value = data.result.exam_name;
                    document.getElementById('edit_marks').value = data.result.marks;

                    // Update form action
                    document.getElementById('editResultForm').action = `{{ url('teacher/results') }}/${resultId}`;

                    // Show modal
                    const modal = new bootstrap.Modal(document.getElementById('editResultModal'));
                    modal.show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('danger', 'Error loading result data.');
                });
            });
        });

        // Edit Form Submission
        document.getElementById('editResultForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;

            // Disable button and show loading
            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Updating...';

            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editResultModal'));
                    modal.hide();

                    // Show success message
                    showAlert('success', data.message);

                    // Reload page to update table
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    // Handle validation errors
                    if (data.errors) {
                        let errorMessage = 'Please fix the following errors:\n';
                        for (let field in data.errors) {
                            errorMessage += `- ${data.errors[field][0]}\n`;
                        }
                        showAlert('danger', errorMessage);
                    } else {
                        showAlert('danger', 'An error occurred while updating the result.');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('danger', 'An error occurred. Please try again.');
            })
            .finally(() => {
                // Re-enable button
                submitButton.disabled = false;
                submitButton.innerHTML = originalText;
            });
        });

        // Delete Result Functionality
        let deleteResultId = null;

        document.querySelectorAll('.delete-result-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                deleteResultId = this.getAttribute('data-result-id');
                const studentName = this.getAttribute('data-student-name');
                const subject = this.getAttribute('data-subject');

                // Populate delete modal info
                document.getElementById('deleteResultInfo').innerHTML = `
                    <strong>Student:</strong> ${studentName}<br>
                    <strong>Subject:</strong> ${subject}
                `;

                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('deleteResultModal'));
                modal.show();
            });
        });

        // Confirm Delete
        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (!deleteResultId) return;

            const submitButton = this;
            const originalText = submitButton.innerHTML;

            // Disable button and show loading
            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Deleting...';

            fetch(`{{ url('teacher/results') }}/${deleteResultId}`, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('deleteResultModal'));
                    modal.hide();

                    // Show success message
                    showAlert('success', data.message);

                    // Reload page to update table
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showAlert('danger', 'An error occurred while deleting the result.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('danger', 'An error occurred. Please try again.');
            })
            .finally(() => {
                // Re-enable button
                submitButton.disabled = false;
                submitButton.innerHTML = originalText;
                deleteResultId = null;
            });
        });
    </script>
</x-app-layout>
