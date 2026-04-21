
    <link rel="stylesheet" href="{{ asset('css/student_dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<x-app-layout>
<x-admin-layout>

<div class="card full-width" id="main-content-wrapper">
    <div class="table-header">
        <h2 class="table-title"><i class="fas fa-users-cog"></i> Student List</h2>
        <button onclick="openAddModal()" class="btn-add-new">
            <i class="fas fa-plus"></i> Add New Student
        </button>
    </div>

    @if ($errors->any())
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin-bottom: 20px; border-left: 5px solid #dc3545;">
            <strong>Enter correct details:</strong>
            <ul style="margin-top: 5px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div id="js-alert-container"></div>

    @if (session('success'))
        <script>
            window.onload = function() {
                showSuccessMessage("{{ session('success') }}");
            };
        </script>
    @endif

    <div class="filter-section">
        <form action="{{ route('admin.students.index') }}" method="GET" class="filter-form">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Code, Name or Email...">
            </div>

            <div class="filter-controls">
                <select name="course" onchange="this.form.submit()">
                    <option value="">All Courses</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ request('course') == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>

                <a href="{{ route('admin.students.index') }}" class="btn-reset" title="Clear Filters">
                    <i class="fas fa-undo"></i>
                </a>
                <button type="submit" class="btn-filter">Search</button>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="data-table" >
            <thead>
                <tr>
                    <th style="text-align: center;">Student Code</th>
                    <th style="text-align: center;">Full Name</th>
                    <th style="text-align: center;">Email</th>
                    <th style="text-align: center;">Contact</th>
                    <th style="text-align: center;">Course</th>
                    <th style="text-align: center;">Joined Date</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td><strong>{{ $student->student_code }}</strong></td>
                        <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->contact_no ?? 'N/A' }}</td>
                        <td style="text-align: center;"><span class="badge-course">{{ $student->course?->name ?? 'Not Assigned' }}</span></td>
                        <td style="text-align: center;">{{ $student->enrollment_date }}</td>
                        <td style="text-align: center;">
                            <div class="action-buttons">
                                <button onclick="viewStudent({{ $student->id }})" class="btn-icon btn-view" title="View"><i class="fas fa-eye"></i></button>
                                <button onclick="editStudent({{ $student->id }})" class="btn-icon btn-edit" title="Edit"><i class="fas fa-edit"></i></button>
                                <button onclick="openDeleteModal({{ $student->id }}, '{{ $student->first_name }} {{ $student->last_name }}')" class="btn-icon btn-delete" title="Delete"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align: center; padding: 30px;">No student records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">{{ $students->links() }}</div>
</div>

<div id="studentModal" class="custom-modal">
    <div class="modal-content-box">
        <div class="modal-header-custom">
            <div class="header-info">
                <div class="header-icon" id="modalIcon"><i class="fas fa-user-plus"></i></div>
                <div>
                    <h4 id="modalTitle">Add New Student Record</h4>
                    <p id="modalSubTitle">Please enter the valid information below to register a student.</p>
                </div>
            </div>
            <span class="close-btn" onclick="closeModal()">&times;</span>
        </div>

        <form id="studentForm" action="{{ route('admin.students.store') }}" method="POST" class="modal-form">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="section-divider"><span>PERSONAL DETAILS</span></div>

            <div class="form-row-custom">
                <div class="form-group-custom">
                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                    <div class="input-group-custom"><i class="far fa-user"></i>
                        <input type="text" name="first_name" id="first_name" placeholder="Enter First Name" required>
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                    <div class="input-group-custom"><i class="far fa-user"></i>
                        <input type="text" name="last_name" id="last_name" placeholder="Enter Last Name" required>
                    </div>
                </div>
            </div>

            <div class="form-row-custom">
                <div class="form-group-custom">
                    <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                    <div class="input-group-custom"><i class="far fa-calendar-alt"></i>
                        <input type="date" name="dob" id="dob" required>
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label">Gender <span class="text-danger">*</span></label>
                    <div class="input-group-custom"><i class="fas fa-venus-mars"></i>
                        <select name="gender" id="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="section-divider"><span>CONTACT & ADDRESS</span></div>

            <div class="form-row-custom">
                <div class="form-group-custom">
                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                    <div class="input-group-custom"><i class="far fa-envelope"></i>
                        <input type="email" name="email" id="email" placeholder="e.g. name@example.com" required>
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label">Contact No</label>
                    <div class="input-group-custom"><i class="fas fa-phone"></i>
                        <input type="tel" name="contact_no" id="contact_no" placeholder="Enter Contact Number">
                    </div>
                </div>
            </div>

            <div class="form-group-full">
                <label class="form-label">Address <span class="text-danger">*</span></label>
                <div class="input-group-custom align-items-start">
                    <i class="fas fa-map-marker-alt" style="margin-top: 12px;"></i>
                    <textarea name="address" id="address" rows="2" placeholder="Enter Street Address" required></textarea>
                </div>
            </div>

            <div class="section-divider"><span>ACADEMIC DETAILS</span></div>

            <div class="form-row-custom">
                <div class="form-group-custom">
                    <label class="form-label">Enrollment Date <span class="text-danger">*</span></label>
                    <div class="input-group-custom"><i class="far fa-calendar-check"></i>
                        <input type="date" name="enrollment_date" id="enrollment_date" required>
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label">Class Name <span class="text-danger">*</span></label>
                    <div class="input-group-custom"><i class="fas fa-chalkboard"></i>
                        <input type="text" name="class_name" id="class_name" placeholder="e.g. Full time" required>
                    </div>
                </div>
            </div>

            <div class="form-group-full mb-4">
                <label class="form-label">Select Course <span class="text-danger">*</span></label>
                <div class="input-group-custom"><i class="fas fa-graduation-cap"></i>
                    <select name="course_id" id="course_id" required>
                        <option value="">-- Select Course --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="modal-footer-custom" id="modalFooter">
                <button type="button" class="btn-modal-cancel" onclick="closeModal()">Cancel</button>
                <button type="submit" id="submitBtn" class="btn-modal-save">
                    <i class="fas fa-save"></i> Save Student
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="custom-modal">
    <div class="modal-content-box">
        <div class="modal-header-custom">
            <div class="header-info">
                <div class="header-icon" style="background: #f9e7f0; color:#78013f;"><i class="fas fa-exclamation-triangle"></i></div>
                <div>
                    <h4>Confirm Deletion</h4>
                    <p>Are you sure you want to delete this student record?</p>
                </div>
            </div>
            <span class="close-btn" onclick="closeDeleteModal()">&times;</span>
        </div>
        <div class="modal-body" style="padding: 20px 30px;">
            <p id="deleteMessage">This action cannot be undone.</p>
        </div>
        <div class="modal-footer-custom">
            <button type="button" class="btn-modal-cancel" onclick="closeDeleteModal()">Cancel</button>
            <button type="button" id="confirmDeleteBtn" class="btn-modal-save" style="background:#78013f;" onclick="confirmDelete()">
                <i class="fas fa-trash"></i> Delete
            </button>
        </div>
    </div>
</div>

<style>
/* Responsive Table CSS */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch; /* smooth scrolling for iOS */
            margin-bottom: 1rem;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px; /* Table එක ඕනවට වඩා කුඩා වීම වලක්වා scroll bar එක පෙන්වීමට */
        }

        .data-table th, .data-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
    /* Search Bar Styles */
    .filter-section { background: #fdfdfd; padding: 15px; border-radius: 12px;  border: 1px solid #eee; }
    .filter-form { display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap; }

    .search-box { flex: 1; position: relative; min-width: 250px; }
    .search-box i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa; }
    .search-box input { width: 100%; padding: 10px 15px 10px 40px; border: 1px solid #ddd; border-radius: 8px; outline: none; transition: 0.3s; }
    .search-box input:focus { border-color: #78013f; box-shadow: 0 0 5px rgba(120, 1, 63, 0.2); }

    .filter-controls { display: flex; gap: 10px; align-items: center; }
    .filter-controls select {  border-radius: 8px; border: 1px solid #ddd; outline: none; cursor: pointer; }

    .btn-filter { background: #78013f; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; }
    .btn-reset { background: #f8f9fa; color: #333; border: 1px solid #ddd; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 8px; text-decoration: none; }
    .btn-reset:hover { background: #eee; }

    @media (max-width: 768px) {
        .filter-form { flex-direction: column; align-items: stretch; }
        .filter-controls { justify-content: space-between; }
    }

    .table-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .table-title { color: #78013f; margin: 0; font-weight: 700; font-size: 1.5rem; }
    .btn-add-new { background-color: #78013f; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; transition: 0.3s; font-weight: 600; }
    .btn-add-new:hover { background-color: #a40256; transform: translateY(-2px); }
    .badge-course { background: #f2e6ed; color: #78013f; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .action-buttons { display: flex; gap: 8px; justify-content: center; }
    .btn-icon { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 8px; color: white; text-decoration: none; border: none; cursor: pointer; }
    .btn-view { background-color: #17a2b8; }
    .btn-edit { background-color: #ffc107; }
    .btn-delete { background-color: #dc3545; }
    .btn-icon:hover { opacity: 0.8; }

    /* --- Modal Custom Style --- */
    .custom-modal { display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(8px); }
    .modal-content-box { background: #fff; margin: 1% auto; width: 95%; max-width: 700px; border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.2); animation: slideIn 0.4s ease-out; overflow-y: auto; max-height: 95vh; }
    @keyframes slideIn { from { transform: translateY(-30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    .modal-header-custom { padding: 20px 30px; border-bottom: 1px solid #f1f1f1; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; background: white; z-index: 10; }
    .header-info { display: flex; gap: 15px; align-items: center; }
    .header-icon { width: 40px; height: 40px; background: #f9e7f0; color: #78013f; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; }

    .header-info h4 { margin: 0; color: #333; font-weight: 800; font-size: 16px; }
    .header-info p { margin: 0; font-size: 12px; color: #777; }
    .close-btn { font-size: 24px; cursor: pointer; color: #ccc; }

    .modal-form { padding: 10px 30px 25px; }
    .section-divider { margin: 20px 0 15px; display: flex; align-items: center; color: #78013f; font-weight: 700; font-size: 14px; letter-spacing: 1px; }
    .section-divider::after { content: ""; flex: 1; height: 1px; background: #eee; margin-left: 15px; }

    .form-label { font-weight: 600; font-size: 13px; color: #1a1919; margin-bottom: 6px; display: block; }
    .form-row-custom { display: flex; gap: 20px; margin-bottom: 15px; }
        /* Mobile වලදී නැවත එක යට එක පෙන්වීමට */
    @media (max-width: 600px) {
        .form-row-custom { flex-direction: column; gap: 0;}
    }
    .form-group-custom { flex: 1; }
    .input-group-custom { display: flex; align-items: center; background: #f8f9fa; border: 1px solid #e0e0e0; border-radius: 10px; padding: 0 15px; }
    .input-group-custom i { color: #aaa; font-size: 14px; width: 20px; }
    .input-group-custom input, .input-group-custom select, .input-group-custom textarea { border: none; background: transparent; padding: 10px; width: 100%; outline: none; }
    .modal-footer-custom { border-top: 1px solid #f1f1f1; padding: 20px 30px; display: flex; justify-content: end; gap: 12px; background: white; }
    .btn-modal-save { background: #78013f; color: white; border: none; padding: 10px 25px; border-radius: 10px; font-weight: 600; cursor: pointer; }
    .btn-modal-save:hover { background: #a40256; }
    .btn-modal-cancel { background: transparent; border: 1px solid #ddd; padding: 10px 25px; border-radius: 10px; cursor: pointer; }
    .js-success-alert { background: #d4edda; color: #155724; padding: 15px 20px; border-radius: 10px; margin-bottom: 20px; border-left: 5px solid #28a745; display: flex; justify-content: space-between; }
</style>

<script>
    const modal = document.getElementById("studentModal");
    const form = document.getElementById("studentForm");

    function openAddModal() {
        form.reset();
        document.getElementById("modalTitle").innerText = "Add New Student Record";
        document.getElementById("modalSubTitle").innerText = "Enter details to register a new student.";
        document.getElementById("formMethod").value = "POST";
        form.action = "{{ route('admin.students.store') }}";
        document.getElementById("submitBtn").style.display = "block";
        enableInputs(true);
        modal.style.display = "block";
    }
    function viewStudent(id) {
        fetchData(id, 'view');
    }
    function editStudent(id) {
        fetchData(id, 'edit');
    }
    function fetchData(id, mode) {
        fetch(`/admin/students/${id}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                // Populate fields
                document.getElementById("first_name").value = data.first_name;
                document.getElementById("last_name").value = data.last_name;
                document.getElementById("dob").value = data.dob;
                document.getElementById("gender").value = data.gender;
                document.getElementById("email").value = data.email;
                document.getElementById("contact_no").value = data.contact_no || '';
                document.getElementById("address").value = data.address;
                document.getElementById("enrollment_date").value = data.enrollment_date;
                document.getElementById("class_name").value = data.class_name;
                document.getElementById("course_id").value = data.course_id;

                if (mode === 'view') {
                    document.getElementById("modalTitle").innerText = "Student Details";
                    document.getElementById("submitBtn").style.display = "none";
                    enableInputs(false);
                } else {
                    document.getElementById("modalTitle").innerText = "Edit Student Record";
                    document.getElementById("formMethod").value = "PUT";
                    form.action = `/admin/students/${id}`;
                    document.getElementById("submitBtn").style.display = "block";
                    enableInputs(true);
                }
                modal.style.display = "block";
            })
            .catch(error => {
                console.error('There was a problem with the fetch operation:', error);
                alert('Failed to fetch student data. Please try again.');
            });
    }

    function enableInputs(status) {
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            if (input.name !== "_token" && input.name !== "_method") {
                input.disabled = !status;
            }
        });
    }

    function closeModal() { modal.style.display = "none"; }

    window.onclick = function(event) { if (event.target == modal) closeModal(); }

    function showSuccessMessage(message) {
        let container = document.getElementById("js-alert-container");
        container.innerHTML = `<div class="js-success-alert"><span><i class="fas fa-check-circle"></i> ${message}</span><span style="cursor:pointer" onclick="this.parentElement.remove()">&times;</span></div>`;
        setTimeout(() => { if(container.firstChild) container.firstChild.remove(); }, 5000);
    }

    // Delete Modal Functions
    let deleteStudentId = null;

    function openDeleteModal(id, name) {
        deleteStudentId = id;
        document.getElementById("deleteMessage").innerText = `Are you sure you want to delete the record for "${name}"? This action cannot be undone.`;
        document.getElementById("deleteModal").style.display = "block";
    }

    function closeDeleteModal() {
        document.getElementById("deleteModal").style.display = "none";
        deleteStudentId = null;
    }

    function confirmDelete() {
        if (!deleteStudentId) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch(`/admin/students/${deleteStudentId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            if (response.ok) {
                showSuccessMessage("Student record deleted successfully.");
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                throw new Error('Failed to delete student');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the student. Please try again.');
        })
        .finally(() => {
            closeDeleteModal();
        });
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById("studentModal");
        const deleteModal = document.getElementById("deleteModal");
        if (event.target == modal) closeModal();
        if (event.target == deleteModal) closeDeleteModal();
    }
</script>
</x-admin-layout>
</x-app-layout>
