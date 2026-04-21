{{-- Google Fonts & Icons --}}
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
                    <li class="breadcrumb-item active" aria-current="page">Announcements</li>
                </ol>
            </nav>

            {{-- Header Section --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-0" style="color: #1a1a1a;">Announcements</h3>
                    <p class="text-muted small mb-0">Broadcast messages to students, classes, or parents</p>
                </div>
                <button type="button" class="btn text-white px-4 py-2 shadow-sm" style="background-color: #7a0b37; border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#createAnnouncementModal">
                    <i class="bi bi-plus-lg me-1"></i> New Announcement
                </button>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                </div>
            @endif

            {{-- Announcements List Card --}}
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-0">
                    @forelse($announcements as $a)
                        <div class="p-4 border-bottom announcement-item">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="fw-bold mb-0" style="color: #7a0b37;">{{ $a->title }}</h5>
                                <span class="badge rounded-pill px-3 py-2" style="background-color: #f1f3f5; color: #6c757d; font-size: 0.75rem;">
                                    <i class="bi bi-person-fill me-1"></i> To: {{ $a->recipient }}
                                </span>
                            </div>

                            <p class="text-muted small mb-3">
                                <i class="bi bi-calendar-event me-1"></i> {{ $a->created_at->format('M d, Y') }}
                                <span class="mx-2">•</span>
                                <i class="bi bi-clock me-1"></i> {{ $a->created_at->format('h:i A') }}
                            </p>

                            <div class="p-3 bg-light rounded-3" style="color: #4a4a4a; line-height: 1.6; border-left: 4px solid #7a0b37;">
                                {{ $a->message }}
                            </div>

                            <div class="mt-3 text-end">
                                <button type="button" class="text-decoration-none small fw-bold me-3 btn btn-link p-0" style="color: #3281d1;" onclick="editAnnouncement({{ $a->id }})">Edit</button>
                                <button type="button" class="text-decoration-none small fw-bold btn btn-link p-0" style="color: #e74a3b;" data-bs-toggle="modal" data-bs-target="#deleteAnnouncementModal" onclick="setDeleteId({{ $a->id }})">Delete</button>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-megaphone text-muted opacity-25" style="font-size: 4rem;"></i>
                            <p class="text-muted mt-3">No announcements found. Start by creating one!</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Pagination --}}
            <div class="mt-4 d-flex justify-content-center">
                {{ $announcements->links() ?? '' }}
            </div>

        </div> {{-- End Main Content Area --}}
    </div> {{-- End Main Wrapper --}}

    {{-- Create Announcement Modal --}}
    <div class="modal fade" id="createAnnouncementModal" tabindex="-1" aria-labelledby="createAnnouncementModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createAnnouncementModalLabel">New Announcement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('teacher.announcements.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="createTitle" class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" id="createTitle" required />
                        </div>
                        <div class="mb-3">
                            <label for="createMessage" class="form-label">Message</label>
                            <textarea name="message" class="form-control" id="createMessage" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="createRecipient" class="form-label">Recipient (optional)</label>
                            <input type="text" name="recipient" class="form-control" id="createRecipient" placeholder="all or class name" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn text-white" style="background-color: #7a0b37;">Send</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit Announcement Modal --}}
    <div class="modal fade" id="editAnnouncementModal" tabindex="-1" aria-labelledby="editAnnouncementModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAnnouncementModalLabel">Edit Announcement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="editAnnouncementForm" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editTitle" class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" id="editTitle" required />
                        </div>
                        <div class="mb-3">
                            <label for="editMessage" class="form-label">Message</label>
                            <textarea name="message" class="form-control" id="editMessage" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="editRecipient" class="form-label">Recipient (optional)</label>
                            <input type="text" name="recipient" class="form-control" id="editRecipient" placeholder="all or class name" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn text-white" style="background-color: #7a0b37;">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Announcement Modal --}}
    <div class="modal fade" id="deleteAnnouncementModal" tabindex="-1" aria-labelledby="deleteAnnouncementModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteAnnouncementModalLabel">Delete Announcement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this announcement? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" id="deleteAnnouncementForm" action="" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</x-app-layout>

<style>
    .announcement-item:last-child {
        border-bottom: none !important;
    }
    .announcement-item {
        transition: background-color 0.2s ease;
    }
    .announcement-item:hover {
        background-color: #fafafa;
    }
</style>

<script>
    function editAnnouncement(id) {
        fetch(`{{ url('teacher/announcements') }}/${id}/edit`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('editTitle').value = data.title;
                document.getElementById('editMessage').value = data.message;
                document.getElementById('editRecipient').value = data.recipient;
                document.getElementById('editAnnouncementForm').action = `{{ url('teacher/announcements') }}/${id}`;
                new bootstrap.Modal(document.getElementById('editAnnouncementModal')).show();
            })
            .catch(error => console.error('Error:', error));
    }

    function setDeleteId(id) {
        document.getElementById('deleteAnnouncementForm').action = `{{ url('teacher/announcements') }}/${id}`;
    }
</script>
