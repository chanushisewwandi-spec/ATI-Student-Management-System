<link rel="stylesheet" href="{{ asset('css/user_dashboard.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<x-app-layout>
<x-admin-layout>

<div class="card full-width" id="main-content-wrapper">
    <div class="table-header">
        <h2 class="table-title"><i class="fas fa-users-cog"></i> User Management</h2>
        <button onclick="openAddModal()" class="btn-add-new">
            <i class="fas fa-plus"></i> Add New User
        </button>
    </div>

    @if ($errors->any())
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin-bottom: 20px; border-left: 5px solid #dc3545;">
            <strong>Registration failed:</strong>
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
        <form action="{{ route('admin.users.index') }}" method="GET" class="filter-form">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email...">
            </div>

            <div class="filter-controls">
                <a href="{{ route('admin.users.index') }}" class="btn-reset" title="Clear Filters">
                    <i class="fas fa-undo"></i>
                </a>
                <button type="submit" class="btn-filter">Search</button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="text-align: center;">ID</th>
                    <th style="text-align: center;">Name</th>
                    <th style="text-align: center;">Email</th>
                    <th style="text-align: center;">Role</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td style="text-align: center;"><strong>{{ $user->id }}</strong></td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td style="text-align: center;">
                            <span class="badge-role role-{{ strtolower($user->role) }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <div class="action-buttons">
                                <button onclick="viewUser({{ $user->id }})" class="btn-icon btn-view" title="View"><i class="fas fa-eye"></i></button>
                                <button onclick="editUser({{ $user->id }})" class="btn-icon btn-edit" title="Edit"><i class="fas fa-edit"></i></button>
                                <form id="deleteForm{{ $user->id }}" action="{{ route('admin.users.delete', $user->id) }}" method="POST" style="display: inline;">
                                    @csrf @method('DELETE')
                                </form>
                                <button onclick="openDeleteModal({{ $user->id }})" class="btn-icon btn-delete" title="Delete"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align: center; padding: 30px;">No user records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">{{ $users->links() }}</div>
</div>

<div id="userModal" class="custom-modal">
    <div class="modal-content-box">
        <div class="modal-header-custom">
            <div class="header-info">
                <div class="header-icon" id="modalIcon"><i class="fas fa-user-shield"></i></div>
                <div>
                    <h4 id="modalTitle">User Account</h4>
                    <p id="modalSubTitle">Manage system user credentials and access levels.</p>
                </div>
            </div>
            <span class="close-btn" onclick="closeModal()">&times;</span>
        </div>

        <form id="userForm" action="{{ route('admin.users.store') }}" method="POST" class="modal-form">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="section-divider"><span>BASIC INFORMATION</span></div>

            <div class="form-group-full mb-3">
                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                <div class="input-group-custom"><i class="far fa-user"></i>
                    <input type="text" name="name" id="name" placeholder="Enter full name" required>
                </div>
            </div>

            <div class="form-row-custom">
                <div class="form-group-custom">
                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                    <div class="input-group-custom"><i class="far fa-envelope"></i>
                        <input type="email" name="email" id="email" placeholder="e.g. user@system.com" required>
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label">System Role <span class="text-danger">*</span></label>
                    <div class="input-group-custom"><i class="fas fa-user-tag"></i>
                        <select name="role" id="role" required>
                            <option value="">-- Select Role --</option>
                            <option value="admin">Admin</option>
                            <option value="teacher">Teacher</option>
                            <option value="student">Student</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="section-divider"><span>SECURITY</span></div>
            <div class="form-group-full">
                <label class="form-label">Password <span class="text-danger" id="pwLabelAsterisk">*</span></label>
                <div class="input-group-custom"><i class="fas fa-lock"></i>
                    <input type="password" name="password" id="password" placeholder="Min. 8 characters">
                </div>
                <small id="pwHint" style="display:none; color: #666; margin-top: 5px; display: block;">Leave blank to keep existing password.</small>
            </div>

            <div class="modal-footer-custom">
                <button type="button" class="btn-modal-cancel" onclick="closeModal()">Cancel</button>
                <button type="submit" id="submitBtn" class="btn-modal-save">
                    <i class="fas fa-save"></i> Save User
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
                    <p>Are you sure you want to delete this user? This action cannot be undone.</p>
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
    const modal = document.getElementById("userModal");
    const form = document.getElementById("userForm");

    function openAddModal() {
        form.reset();
        document.getElementById("modalTitle").innerText = "Add New User";
        document.getElementById("formMethod").value = "POST";
        form.action = "{{ route('admin.users.store') }}";

        // Setup password field for new user
        document.getElementById("password").required = true;
        document.getElementById("pwLabelAsterisk").style.display = "inline";
        document.getElementById("pwHint").style.display = "none";

        enableInputs(true);
        document.getElementById("submitBtn").style.display = "block";
        modal.style.display = "block";
    }

    function viewUser(id) {
        fetchData(id, 'view');
    }

    function editUser(id) {
        fetchData(id, 'edit');
    }

    function fetchData(id, mode) {
        // Route එක admin/users/edit/{id} නිසා fetch URL එක මෙසේ විය යුතුය
        fetch(`/admin/users/edit/${id}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => {
            if (!response.ok) throw new Error('Data fetch failed');
            return response.json();
        })
        .then(data => {
            document.getElementById("name").value = data.name;
            document.getElementById("email").value = data.email;
            document.getElementById("role").value = data.role;

            // Edit වලදී password අනිවාර්ය නැත
            document.getElementById("password").required = false;
            document.getElementById("password").value = "";

            if (mode === 'view') {
                document.getElementById("modalTitle").innerText = "View User Profile";
                document.getElementById("submitBtn").style.display = "none";
                document.getElementById("pwHint").style.display = "none";
                document.getElementById("pwLabelAsterisk").style.display = "none";
                enableInputs(false);
            } else {
                document.getElementById("modalTitle").innerText = "Update User Profile";
                document.getElementById("formMethod").value = "PUT";
                // Route name එක admin.users.update
                form.action = `/admin/users/update/${id}`;
                document.getElementById("submitBtn").style.display = "block";
                document.getElementById("pwHint").style.display = "block";
                document.getElementById("pwLabelAsterisk").style.display = "none";
                enableInputs(true);
            }
            modal.style.display = "block";
        })
        .catch(err => {
            alert('Could not load user data.');
            console.error(err);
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
    const deleteModal = document.getElementById("deleteModal");
    let currentDeleteId = null;

    function openDeleteModal(userId) {
        currentDeleteId = userId;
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

    // Close modal when clicking outside
    window.onclick = function(event) {
        if (event.target == modal) closeModal();
        if (event.target == deleteModal) closeDeleteModal();
    }

</script>
</x-admin-layout>
</x-app-layout>
