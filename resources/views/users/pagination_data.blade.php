<div id="usersTableContainer">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="usersTbody">
            @forelse($users as $u)
            <tr>
                <td>{{ $u->username }}</td>
                <td>{{ $u->email }}</td>
                <td>
                    <span class="badge {{ $u->role == 'admin' ? 'bg-danger' : 'bg-secondary' }}">
                        {{ strtoupper($u->role) }}
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-primary me-1 btn-edit" 
                            data-id="{{ $u->id }}">
                        Edit
                    </button>

                    <button class="btn btn-sm btn-danger btn-delete" 
                            data-id="{{ $u->id }}" 
                            data-username="{{ $u->username }}">
                        Delete
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-muted">No users found</td>
            </tr>
            @endforelse
        </tbody>

        <tfoot>
            <tr>
                <td colspan="4">
                    <div class="d-flex justify-content-center mb-0">
                        {!! $users->links('pagination::bootstrap-5') !!}
                    </div>
                </td>
            </tr>
        </tfoot>
    </table>
</div>
