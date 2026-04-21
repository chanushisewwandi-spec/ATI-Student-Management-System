{{-- CSS --}}
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<x-app-layout>
    <div class="d-flex min-vh-100">
        @include('teacher._sidebar')

        <div class="flex-grow-1 p-4" style="background-color: #fdfdfd; overflow-y: auto;">
            {{-- Breadcrumb --}}
            <nav class="mb-3" aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}" class="text-decoration-none" style="color: #7a0b37;">Overview</a></li>
                    <li class="breadcrumb-item active">Notifications</li>
                </ol>
            </nav>

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-0">Notifications</h3>
                    <p class="text-muted small mb-0">Manage alerts and system messages</p>
                </div>
                <button type="button" class="btn text-white px-4 py-2 shadow-sm" style="background-color: #7a0b37; border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#createNotificationModal">
                    <i class="bi bi-plus-lg me-1"></i> New Notification
                </button>
            </div>

            <div id="ajaxAlert"></div>

            {{-- List --}}
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-0">
                    @forelse($notifications as $n)
                        <div class="p-4 border-bottom notification-item" id="notif-{{ $n->id }}">
                            <div class="d-flex align-items-start">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3 mt-1" style="width: 40px; height: 40px; background-color: #f8e7eb; color: #7a0b37; flex-shrink: 0;">
                                    <i class="bi bi-bell-fill"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h5 class="fw-bold mb-0">{{ $n->title }}</h5>
                                        <span class="badge rounded-pill bg-light text-muted fw-normal">To: {{ $n->recipient }}</span>
                                    </div>
                                    <p class="text-muted small mb-2">
                                        <i class="bi bi-clock-history me-1"></i>
                                        {{ $n->sent_at ? $n->sent_at->format('d M, Y | h:i A') : $n->created_at->format('d M, Y | h:i A') }}
                                    </p>
                                    <div class="text-secondary">{{ $n->message }}</div>
                                </div>
                                <div class="ms-3">
                                    {{-- Delete Button --}}
                                    <button class="btn btn-sm btn-outline-danger border-0" onclick="confirmDelete({{ $n->id }}, '{{ addslashes($n->title) }}')">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-bell-slash text-muted opacity-25" style="font-size: 4rem;"></i>
                            <p class="text-muted mt-3">No notifications found.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="mt-4">{{ $notifications->links() }}</div>
        </div>
    </div>

    {{-- Create Modal --}}
    <div class="modal fade" id="createNotificationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">Send New Notification</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="notificationForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Recipient</label>
                            <select name="recipient" class="form-select" required>
                                <option value="All Students">All Students</option>
                                <option value="HNDIT Students">HNDIT Students</option>
                                <option value="HNDA Students">HNDA Students</option>
                                <option value="HND-ENGINEERING Students">HND-ENGINEERING Students</option>
                                <option value="HND-ENGLISH Students">HND-ENGLISH Students</option>

                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Message</label>
                            <textarea name="message" class="form-control" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn text-white" style="background-color: #7a0b37;">Send Now</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content border-0 shadow text-center p-3">
                <div class="modal-body">
                    <i class="bi bi-trash3 text-danger mb-3" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold mt-3">Are you sure?</h5>
                    <p class="text-muted small">Delete: <b id="delNotifTitle"></b></p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">No</button>
                        <button type="button" id="confirmDeleteBtn" class="btn btn-danger">Yes, Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Modal objects Initialization
    const cModalEl = document.getElementById('createNotificationModal');
    const dModalEl = document.getElementById('deleteModal');
    const createModal = new bootstrap.Modal(cModalEl);
    const deleteModal = new bootstrap.Modal(dModalEl);

    let deleteId = null;

    // --- CREATE AJAX ---
    document.getElementById('notificationForm').onsubmit = async function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        try {
            const response = await fetch("{{ route('teacher.notifications.store') }}", {
                method: "POST",
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            const data = await response.json();
            if (data.success) {
                createModal.hide();
                location.reload();
            }
        } catch (error) {
            alert("Error saving notification.");
        }
    };

    // --- DELETE LOGIC ---
    function confirmDelete(id, title) {
        deleteId = id;
        document.getElementById('delNotifTitle').innerText = title;
        deleteModal.show();
    }

    document.getElementById('confirmDeleteBtn').onclick = async function() {
        if (!deleteId) return;

        try {
            const response = await fetch(`/teacher/notifications/${deleteId}`, {
                method: "DELETE",
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            if (data.success) {
                deleteModal.hide();
                const row = document.getElementById(`notif-${deleteId}`);
                if(row) row.remove();

                document.getElementById('ajaxAlert').innerHTML = `
                    <div class="alert alert-success border-0 shadow-sm mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i> ${data.message}
                    </div>`;
            }
        } catch (error) {
            alert("Error deleting notification.");
        }
    };
</script>
</x-app-layout>
