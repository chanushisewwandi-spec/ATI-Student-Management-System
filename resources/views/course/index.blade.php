<x-app-layout>
    <x-admin-layout>
        <link rel="stylesheet" href="{{ asset('css/course.css') }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

        <div class="card full-width" id="main-content-wrapper">
            <div class="table-header">
                <h2 class="table-title"><i class="fas fa-book"></i> Course Details</h2>
                <button onclick="openAddModal()" class="btn-add-new">
                    <i class="fas fa-plus"></i> Add New Course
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
                <form action="{{ route('course.index') }}" method="GET" class="filter-form">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by ID, Code or Name...">
                    </div>
                    <div class="filter-controls">
                        <a href="{{ route('course.index') }}" class="btn-reset"><i class="fas fa-undo"></i></a>
                        <button type="submit" class="btn-filter">Search</button>
                    </div>
                </form>
            </div>

            <div class="course-grid">
                @forelse($courses as $course)
                    <div class="course-card">
                        <div class="card-header-top">
                            <div class="course-info-main">
                                <h3 class="course-name">{{ $course->name }}</h3>
                                <p class="course-code">{{ $course->code ?? 'N/A' }}</p>
                            </div>
                            <div class="card-actions">
                                <button onclick="viewSubjects('{{ $course->id }}', '{{ $course->name }}')" class="action-btn view-subjects" title="View/Add Subjects" style="color: #78013f;">
                                    <i class="fas fa-list-ul"></i>
                                </button>

                                <button onclick="editCourse('{{ $course->id }}')" class="action-btn edit" title="Edit">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>

                                <button type="button" onclick="openDeleteModal('{{ $course->id }}', 'course')" class="action-btn delete" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>

                                <form id="deleteForm{{ $course->id }}" action="{{ route('course.destroy', $course->id) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </div>

                        <p class="course-description">{{ Str::limit($course->description, 80) ?? 'No description available.' }}</p>

                        <div class="course-meta">
                            <div class="meta-item">
                                <i class="far fa-clock"></i> <span>{{ $course->duration ?? 'N/A' }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-fingerprint"></i> <span>ID: {{ $course->id }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-info-circle"></i>
                                <span class="status-badge {{ strtolower($course->status) }}">{{ $course->status }}</span>
                            </div>
                        </div>

                        @php
                            $enrolled = $course->students_count;
                            $capacity = $course->capacity ?? 40;
                            $percentage = $capacity > 0 ? ($enrolled / $capacity) * 100 : 0;
                        @endphp

                        <div class="course-meta">
                            <div class="meta-item">
                                <i class="fas fa-users"></i>
                                <span>{{ $enrolled }}/{{ $capacity }} Students</span>
                            </div>
                        </div>

                        <div class="enrollment-section">
                            <div class="enrollment-label">
                                <span>Enrollment Progress</span>
                                <span>{{ round($percentage) }}%</span>
                            </div>
                            <div class="progress-bar-container">
                                <div class="progress-fill" style="width: {{ $percentage }}%; background-color: {{ $percentage >= 90 ? '#e53e3e' : '#78013f' }};"></div>
                            </div>
                        </div>

                        <div class="card-footer-instructor">
                            <span>Instructor: <strong>{{ $course->teacher ? $course->teacher->name : 'Not Assigned' }}</strong></span>
                        </div>
                    </div>
                @empty
                    <div class="no-records">No courses found.</div>
                @endforelse
            </div>

            <div class="pagination-wrapper">
                {{ $courses->appends(['search' => request('search')])->links() }}
            </div>
        </div>

        <div id="courseModal" class="custom-modal">
            <div class="modal-content-box">
                <div class="modal-header-custom">
                    <div class="header-info">
                        <div class="header-icon"><i class="fas fa-book-medical"></i></div>
                        <div>
                            <h4 id="modalTitle">Add New Course</h4>
                            <p id="modalSubTitle">Fill in the details below to create a new course.</p>
                        </div>
                    </div>
                    <span class="close-btn" onclick="closeModal()">&times;</span>
                </div>

                <form id="courseForm" action="{{ route('course.store') }}" method="POST" class="modal-form">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">
                    <div class="section-divider"><span>BASIC INFORMATION</span></div>
                    <div class="form-group-full">
                        <label class="form-label">Course Name <span class="text-danger">*</span></label>
                        <div class="input-group-custom"><i class="fas fa-graduation-cap"></i>
                            <input type="text" name="name" id="name" placeholder="Enter Course Name" required>
                        </div>
                    </div>
                    <div class="form-row-custom">
                        <div class="form-group-custom">
                            <label class="form-label">Course Code</label>
                            <div class="input-group-custom"><i class="fas fa-barcode"></i>
                                <input type="text" name="code" id="code" placeholder="e.g. HNDIT">
                            </div>
                        </div>
                        <div class="form-group-custom">
                            <label class="form-label">Course ID (System Generated)</label>
                            <div class="input-group-custom"><i class="fas fa-id-badge"></i>
                                <input type="text" id="display_course_id" placeholder="Auto generated" readonly style="background: #f4f4f4;">
                            </div>
                        </div>
                    </div>
                    <div class="form-row-custom">
                        <div class="form-group-custom">
                            <label class="form-label">Duration</label>
                            <div class="input-group-custom"><i class="far fa-clock"></i>
                                <input type="text" name="duration" id="duration" placeholder="e.g. 6 Months">
                            </div>
                        </div>
                        <div class="form-group-custom">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <div class="input-group-custom"><i class="fas fa-toggle-on"></i>
                                <select name="status" id="status" required>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group-full">
                        <label class="form-label">Instructor</label>
                        <div class="input-group-custom"><i class="fas fa-user-tie"></i>
                            <select name="teacher_id" id="teacher_id">
                                <option value="">-- Select Instructor --</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group-full">
                        <label class="form-label">Description</label>
                        <div class="input-group-custom" style="align-items: flex-start; padding-top: 5px;">
                            <i class="fas fa-align-left" style="margin-top: 10px;"></i>
                            <textarea name="description" id="description" rows="3" placeholder="Enter course description..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn-modal-cancel" onclick="closeModal()">Cancel</button>
                        <button type="submit" id="submitBtn" class="btn-modal-save">
                            <i class="fas fa-save"></i> Save Course
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="subjectModal" class="custom-modal">
            <div class="modal-content-box">
                <div class="modal-header-custom">
                    <div class="header-info">
                        <div class="header-icon"><i class="fas fa-layer-group"></i></div>
                        <div>
                            <h4 id="subjectModalTitle">Course Subjects</h4>
                            <p id="subjectModalSubTitle">View or add subjects for this course.</p>
                        </div>
                    </div>
                    <span class="close-btn" onclick="closeSubjectModal()">&times;</span>
                </div>

                <div class="modal-body" style="padding: 20px 30px;">
                    <div style="background: #fdf2f8; padding: 15px; border-radius: 12px; margin-bottom: 20px; border: 1px dashed #78013f;">
                        <h5 style="font-size: 13px; color: #78013f; margin-bottom: 10px; font-weight: 700;">ADD NEW SUBJECT</h5>
                        <form id="quickSubjectForm" style="display: grid; grid-template-columns: 2fr 1fr 1.5fr auto; gap: 8px; align-items: end;">
                            @csrf
                            <input type="hidden" name="course_id" id="hidden_course_id">
                            <div>
                                <label style="font-size: 11px; display: block; margin-bottom: 3px;">Subject Name</label>
                                <input type="text" name="name" id="sub_name" placeholder="Subject Name" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px;">
                            </div>
                            <div>
                                <label style="font-size: 11px; display: block; margin-bottom: 3px;">Class</label>
                                <select name="class_name" id="sub_class" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; background: white;">
                                    <option value="Full Time">Full Time</option>
                                    <option value="Part Time">Part Time</option>
                                </select>
                            </div>
                            <div>
                                <label style="font-size: 11px; display: block; margin-bottom: 3px;">Assign Teacher</label>
                                <select name="teacher_id" id="sub_teacher" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; background: white;">
                                    <option value="">-- Select Teacher --</option>
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" style="background: #78013f; color: white; border: none; padding: 9px 15px; border-radius: 6px; cursor: pointer;">
                                <i class="fas fa-plus"></i>
                            </button>
                        </form>
                        <div id="subject-msg" style="font-size: 11px; margin-top: 5px; display: none;"></div>
                    </div>

                    <div class="section-divider"><span>CURRENTLY ASSIGNED</span></div>
                    <div id="subjectsListContainer" style="max-height: 250px; overflow-y: auto;"></div>
                </div>

                <div class="modal-footer-custom">
                    <button type="button" class="btn-modal-cancel" onclick="closeSubjectModal()">Close</button>
                </div>
            </div>
        </div>

        <div id="deleteModal" class="custom-modal">
            <div class="modal-content-box">
                <div class="modal-header-custom">
                    <div class="header-info">
                        <div class="header-icon" style="background: #f9e7f0; color:#78013f;"><i class="fas fa-exclamation-triangle"></i></div>
                        <div>
                            <h4 id="deleteModalTitle">Confirm Deletion</h4>
                            <p id="deleteModalMsg">Are you sure you want to delete this? This action cannot be undone.</p>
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
            const modal = document.getElementById("courseModal");
            const subjectModal = document.getElementById("subjectModal");
            const deleteModal = document.getElementById("deleteModal");
            const form = document.getElementById("courseForm");
            const quickSubForm = document.getElementById("quickSubjectForm");

            // Delete Variables
            let currentDeleteId = null;
            let deleteType = 'course'; // 'course' or 'subject'

            function openAddModal() {
                form.reset();
                document.getElementById("modalTitle").innerText = "Add New Course";
                document.getElementById("formMethod").value = "POST";
                form.action = "{{ route('course.store') }}";
                modal.style.display = "block";
            }

            function editCourse(id) {
                form.reset();
                fetch(`/course/edit/${id}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                .then(response => response.json())
                .then(data => {
                    document.getElementById("display_course_id").value = data.id;
                    document.getElementById("name").value = data.name;
                    document.getElementById("code").value = data.code || '';
                    document.getElementById("duration").value = data.duration || '';
                    document.getElementById("status").value = data.status;
                    document.getElementById("description").value = data.description || '';
                    document.getElementById("teacher_id").value = data.teacher_id || '';
                    document.getElementById("modalTitle").innerText = "Edit Course: " + data.name;
                    document.getElementById("formMethod").value = "PUT";
                    form.action = `/course/update/${id}`;
                    modal.style.display = "block";
                });
            }

            function viewSubjects(id, name) {
                document.getElementById("subjectModalTitle").innerText = "Subjects - " + name;
                document.getElementById("hidden_course_id").value = id;
                loadSubjects(id);
                subjectModal.style.display = "block";
            }

            function loadSubjects(id) {
                const container = document.getElementById("subjectsListContainer");
                container.innerHTML = '<p style="text-align:center;">Loading...</p>';

                fetch(`/course/${id}/subjects`, { headers: { 'Accept': 'application/json' } })
                .then(response => response.json())
                .then(data => {
                    if(data.length > 0) {
                        let listHtml = '<div style="display: flex; flex-direction: column; gap: 10px;">';
                        data.forEach(sub => {
                            let teacherName = sub.teacher ? sub.teacher.name : (sub.teacher_id ? 'ID: ' + sub.teacher_id : 'Not Assigned');

                            listHtml += `
                                <div id="sub-row-${sub.id}" style="padding: 10px 15px; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #78013f; display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <div style="font-weight: 600; color: #333; font-size: 14px;">${sub.name}</div>
                                        <div style="font-size: 11px; color: #666;">
                                            <span style="background:#eee; padding:2px 5px; border-radius:4px;">${sub.class_name}</span> | Teacher: ${teacherName}
                                        </div>
                                    </div>
                                    <button onclick="openDeleteModal(${sub.id}, 'subject')" style="color: #e53e3e; background: none; border: none; cursor: pointer; font-size: 14px;" title="Delete Subject">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>`;
                        });
                        listHtml += '</div>';
                        container.innerHTML = listHtml;
                    } else {
                        container.innerHTML = '<p style="text-align:center; color: #999; font-size: 13px;">No subjects found.</p>';
                    }
                });
            }

            // Centralized Delete Modal Function
            function openDeleteModal(id, type) {
                currentDeleteId = id;
                deleteType = type;

                const title = document.getElementById("deleteModalTitle");
                const msg = document.getElementById("deleteModalMsg");

                if(type === 'course') {
                    title.innerText = "Delete Course";
                    msg.innerText = "Are you sure you want to delete this course? This action cannot be undone.";
                } else {
                    title.innerText = "Delete Subject";
                    msg.innerText = "Are you sure you want to delete this subject from the course?";
                }

                deleteModal.style.display = "block";
            }

            function closeDeleteModal() {
                deleteModal.style.display = "none";
                currentDeleteId = null;
            }

            // Handle Deletion Logic
            document.getElementById("confirmDeleteBtn").onclick = async function() {
                if (!currentDeleteId) return;

                if (deleteType === 'course') {
                    document.getElementById(`deleteForm${currentDeleteId}`).submit();
                } else {
                    // AJAX Delete for Subject
                    try {
                        const response = await fetch(`/course/subject/delete/${currentDeleteId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                            }
                        });
                        const result = await response.json();
                        if(result.success) {
                            const row = document.getElementById(`sub-row-${currentDeleteId}`);
                            if(row) row.remove();
                            closeDeleteModal();
                        } else {
                            alert(result.message || "Failed to delete");
                        }
                    } catch (error) {
                        alert("Error deleting subject");
                    }
                }
            };

            quickSubForm.onsubmit = async (e) => {
                e.preventDefault();
                const courseId = document.getElementById("hidden_course_id").value;
                const formData = new FormData(quickSubForm);
                const msg = document.getElementById("subject-msg");
                const submitBtn = quickSubForm.querySelector('button[type="submit"]');

                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

                try {
                    const response = await fetch(`/course/${courseId}/add-subject`, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        }
                    });

                    const result = await response.json();

                    if (response.ok && result.success) {
                        msg.style.display = "block";
                        msg.style.color = "#155724";
                        msg.style.background = "#d4edda";
                        msg.style.padding = "5px 10px";
                        msg.style.borderRadius = "5px";
                        msg.innerText = result.message;

                        quickSubForm.reset();
                        loadSubjects(courseId);

                        setTimeout(() => { msg.style.display = "none"; }, 3000);
                    } else {
                        alert("Error: " + (result.message || "Please check your input."));
                    }
                } catch (error) {
                    alert("Something went wrong!");
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-plus"></i>';
                }
            };

            function closeModal() { modal.style.display = "none"; }
            function closeSubjectModal() { subjectModal.style.display = "none"; }

            window.onclick = (event) => {
                if (event.target == modal) closeModal();
                if (event.target == subjectModal) closeSubjectModal();
                if (event.target == deleteModal) closeDeleteModal();
            }
        </script>
    </x-admin-layout>
</x-app-layout>
