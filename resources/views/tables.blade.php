@extends('layouts.index')

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4">Tables</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Tables</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0"><i class="fas fa-table me-1"></i> Users Table</h5>

                @if(auth()->user()->role === 'admin')
                    <small class="text-muted">Admin sees all users.</small>
                @else
                    <small class="text-muted">You see only your own record.</small>
                @endif
            </div>

            <span id="roleBadge" class="badge text-bg-danger">
                {{ auth()->user()->role }}
            </span>
        </div>

        <div class="card-body">

            {{-- SEARCH only for admin --}}
            @if(auth()->user()->role === 'admin')
            <div class="mb-3">
                <input type="text" class="form-control" id="searchInput" placeholder="Search...">
            </div>
            @endif

            <div class="table-responsive" id="user-table">
                @include('users.pagination_data', ['users' => $users])
            </div>
        </div>
    </div>
</div>


<!-- ============ EDIT USER MODAL (Admin Only) ============ -->
@if(auth()->user()->role === 'admin')
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm" class="needs-validation" novalidate>
                    <input type="hidden" id="editUserId" name="id">
                    <div class="mb-3">
                        <label for="editUsername" class="form-label">Username</label>
                        <input type="text" class="form-control" id="editUsername" name="username" required>
                        <div class="invalid-feedback">Username is required.</div>
                    </div>
                    <div class="mb-3">
                        <label for="editEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="editEmail" name="email" required>
                        <div class="invalid-feedback">Valid email is required.</div>
                    </div>
                    <div class="mb-3" id="editRoleContainer">
                        <label for="editRole" class="form-label">Role</label>
                        <select class="form-select" id="editRole" name="role" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                        <div class="invalid-feedback">Please select a role.</div>
                    </div>
                    <div class="mb-3">
                        <label for="editPassword" class="form-label">New Password (Leave blank to keep current)</label>
                        <input type="password" class="form-control" id="editPassword" name="password" minlength="6">
                        <div class="invalid-feedback">Min 6 characters if provided.</div>
                    </div>
                    <div class="mb-3">
                        <label for="editPasswordConfirm" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="editPasswordConfirm" name="password_confirmation" minlength="6">
                        <div class="invalid-feedback">Passwords must match.</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveEditBtn">Save Changes</button>
            </div>
        </div>
    </div>
</div>
@endif

<script src="{{ asset('app.js') }}"></script>


@push('scripts')
<script>
// ========= Admin Only AJAX Search =========
@if(auth()->user()->role === 'admin')

function fetchUsers(url = '/tables', query = '') {
    $.ajax({
        url: url,
        type: "GET",
        data: { search: query },
        success: function(data) {
            $("#user-table").html(data);
        }
    });
}

$('#searchInput').on('keyup', function() {
    fetchUsers('/tables', $(this).val());
});

$(document).on('click', '#user-table .pagination a', function(e) {
    e.preventDefault();
    fetchUsers($(this).attr('href'), $('#searchInput').val());
});

// EDIT


// DELETE


@endif
</script>
@endpush

@endsection
