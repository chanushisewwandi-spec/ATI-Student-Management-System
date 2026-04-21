<x-app-layout>
    <x-admin-layout>
        {{-- Use the same CSS as Course Management for consistency --}}
        <link rel="stylesheet" href="{{ asset('css/admin_teacher.css') }}">
        <link rel="stylesheet" href="{{ asset('css/course.css') }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

        <div class="card full-width" id="main-content-wrapper">
            <div class="table-header">
                <h2 class="table-title"><i class="fas fa-chalkboard-teacher"></i> Teacher Management</h2>
                <button onclick="openAddModal()" class="btn-add-new">
                    <i class="fas fa-plus"></i> Add New Teacher
                </button>
            </div>

            <div id="js-alert-container">
                @if (session('success'))
                    <div class="js-success-alert">
                        <span><i class="fas fa-check-circle"></i> {{ session('success') }}</span>
                        <span style="cursor:pointer" onclick="this.parentElement.remove()">&times;</span>
                    </div>
                @endif
            </div>

            <div class="filter-section">
                <form action="{{ route('admin.teachers.index') }}" method="GET" class="filter-form">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Name, Email or Course Code...">
                    </div>
                    <div class="filter-controls">
                        <a href="{{ route('admin.teachers.index') }}" class="btn-reset"><i class="fas fa-undo"></i></a>
                        <button type="submit" class="btn-filter">Search</button>
                    </div>
                </form>
            </div>

            <div class="teacher-grid">
                @forelse($teachers as $teacher)
                    <div class="teacher-card">
                        <div class="card-header-top">
                            <div class="avatar">
                                {{ strtoupper(substr($teacher->name, 0, 1)) }}
                            </div>
                            <div class="teacher-info-main">
                                <h3 class="teacher-name">{{ $teacher->name }}</h3>
                                {{-- Show Course Code and Course Name --}}
                                <p class="teacher-subject">
                                    <i class="fas fa-graduation-cap"></i>
                                    @php
                                        $course = $courses->where('code', $teacher->course_code)->first();
                                    @endphp
                                    {{ $teacher->course_code }} {{ $course ? '- ' . $course->name : '' }}
                                </p>
                            </div>
                            <div class="card-actions">
                                <button onclick="editTeacher('{{ $teacher->id }}')" class="action-btn edit" title="Edit">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>

                                <button type="button" onclick="openDeleteModal('{{ $teacher->id }}')" class="action-btn delete" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>

                                <form id="deleteForm{{ $teacher->id }}" action="{{ route('admin.teachers.destroy', $teacher->id) }}" method="POST" style="display:none;">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </div>

                        <div class="contact-details">
                            <div class="contact-item">
                                <i class="far fa-envelope"></i> <span>{{ $teacher->email }}</span>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-phone-alt"></i> <span>{{ $teacher->phone ?? 'N/A' }}</span>
                            </div>
                        </div>

                        <div class="experience-footer">
                            <div class="stat-row">
                                <span>Experience</span>
                                <span class="stat-value">{{ $teacher->experience }}</span>
                            </div>
                            <div class="stat-row">
                                <span>Classes</span>
                                <span class="stat-value">{{ $teacher->classes_count }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="no-records">No teacher records found.</div>
                @endforelse
            </div>

            <div class="pagination-wrapper">
                {{ $teachers->appends(['search' => request('search')])->links() }}
            </div>
        </div>

        <div id="teacherModal" class="custom-modal">
            <div class="modal-content-box">
                <div class="modal-header-custom">
                    <div class="header-info">
                        <div class="header-icon"><i class="fas fa-user-plus"></i></div>
                        <div>
                            <h4 id="modalTitle">Add New Teacher</h4>
                            <p id="modalSubTitle">Fill in the details below to register a teacher.</p>
                        </div>
                    </div>
                    <span class="close-btn" onclick="closeModal()">&times;</span>
                </div>

                <form id="teacherForm" action="{{ route('admin.teachers.store') }}" method="POST" class="modal-form">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    <div class="section-divider"><span>PERSONAL INFORMATION</span></div>

                    <div class="form-group-full">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <div class="input-group-custom"><i class="fas fa-user"></i>
                            <input type="text" name="name" id="name" placeholder="Enter Full Name" required>
                        </div>
                    </div>

                    <div class="form-row-custom">
                        <div class="form-group-custom">
                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                            <div class="input-group-custom"><i class="fas fa-envelope"></i>
                                <input type="email" name="email" id="email" placeholder="example@gmail.com" required>
                            </div>
                        </div>
                        <div class="form-group-custom">
                            <label class="form-label">Phone Number</label>
                            <div class="input-group-custom"><i class="fas fa-phone"></i>
                                <input type="text" name="phone" id="phone" placeholder="07XXXXXXXX">
                            </div>
                        </div>
                    </div>

                    <div class="section-divider"><span>PROFESSIONAL DETAILS</span></div>

                    <div class="form-row-custom">
                        <div class="form-group-custom">
                            <label class="form-label">Course Specialization <span class="text-danger">*</span></label>
                            <div class="input-group-custom">
                                <i class="fas fa-graduation-cap"></i>
                                <select name="course_code" id="course_code" required style="width: 100%; border: none; outline: none; background: transparent; height: 40px;">
                                    <option value="" disabled selected>Select Course Code</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->code }}">{{ $course->code }} - {{ $course->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group-custom">
                            <label class="form-label">Experience (Years)</label>
                            <div class="input-group-custom"><i class="fas fa-history"></i>
                                <input type="text" name="experience" id="experience" placeholder="e.g. 5">
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer-custom">
                        <button type="button" class="btn-modal-cancel" onclick="closeModal()">Cancel</button>
                        <button type="submit" id="submitBtn" class="btn-modal-save">
                            <i class="fas fa-save"></i> Save Teacher
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="deleteModal" class="custom-modal">
            <div class="modal-content-box">
                <div class="modal-header-custom">
                    <div class="header-info">
                        <div class="header-icon" style="background: #f9e7f0; color:#78013f;"><i class="fas fa-exclamation-triangle"></i></div>
                        <div>
                            <h4>Confirm Deletion</h4>
                            <p>Are you sure you want to delete this teacher? This action cannot be undone.</p>
                        </div>
                    </div>
                    <span class="close-btn" onclick="closeDeleteModal()">&times;</span>
                </div>

                <div class="modal-footer-custom">
                    <button type="button" class="btn-modal-cancel" onclick="closeDeleteModal()">Cancel</button>
                    <button type="button" class="btn-modal-save" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>

        <script>
            const modal = document.getElementById("teacherModal");
            const deleteModal = document.getElementById("deleteModal");
            const form = document.getElementById("teacherForm");
            let currentDeleteId = null;

            function openAddModal() {
                form.reset();
                document.getElementById("modalTitle").innerText = "Add New Teacher";
                document.getElementById("formMethod").value = "POST";
                form.action = "{{ route('admin.teachers.store') }}";
                modal.style.display = "block";
            }

            function editTeacher(id) {
                form.reset();
                fetch(`/admin/manage-teachers/edit/${id}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) throw new Error('Teacher not found');
                    return response.json();
                })
                .then(data => {
                    document.getElementById("name").value = data.name;
                    document.getElementById("email").value = data.email;
                    document.getElementById("phone").value = data.phone || '';
                    document.getElementById("course_code").value = data.course_code || '';
                    document.getElementById("experience").value = data.experience || '';

                    document.getElementById("modalTitle").innerText = "Edit Teacher: " + data.name;
                    document.getElementById("formMethod").value = "PUT";
                    form.action = `/admin/manage-teachers/update/${id}`;
                    modal.style.display = "block";
                })
                .catch(err => alert("Error: " + err.message));
            }

            function openDeleteModal(id) {
                currentDeleteId = id;
                deleteModal.style.display = "block";
            }

            function closeDeleteModal() {
                deleteModal.style.display = "none";
                currentDeleteId = null;
            }

            document.getElementById("confirmDeleteBtn").addEventListener("click", function() {
                if (currentDeleteId) {
                    document.getElementById(`deleteForm${currentDeleteId}`).submit();
                }
            });

            function closeModal() {
                modal.style.display = "none";
            }

            window.onclick = (event) => {
                if (event.target == modal) closeModal();
                if (event.target == deleteModal) closeDeleteModal();
            }
        </script>

    </x-admin-layout>
</x-app-layout>
