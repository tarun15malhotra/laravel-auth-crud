@extends('layouts.admin')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h2 class="mb-0"><i class="fas fa-user-tag me-2"></i>Roles Management</h2>
        <p class="text-muted mb-0">Manage user roles and their permissions</p>
    </div>
    <a href="{{ route('roles.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Role
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="rolesTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Permissions</th>
                        <th>Users Count</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                        <tr>
                            <td>{{ $role->id }}</td>
                            <td>
                                <span class="badge bg-{{ $role->name === 'admin' ? 'danger' : 'primary' }} fs-6">
                                    {{ ucfirst($role->name) }}
                                </span>
                            </td>
                            <td>
                                @foreach($role->permissions as $permission)
                                    <span class="badge bg-secondary me-1">{{ $permission->name }}</span>
                                @endforeach
                                @if($role->permissions->isEmpty())
                                    <span class="text-muted">No permissions</span>
                                @endif
                            </td>
                            <td>{{ $role->users->count() }}</td>
                            <td>{{ $role->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('roles.show', $role) }}" 
                                        class="btn btn-sm btn-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('roles.edit', $role) }}" 
                                        class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if(!in_array($role->name, ['admin', 'user']))
                                        <form action="{{ route('roles.destroy', $role) }}" 
                                            method="POST" 
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this role?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#rolesTable').DataTable({
        "pageLength": 10,
        "ordering": true,
        "searching": true,
        "language": {
            "search": "Search roles:",
            "lengthMenu": "Show _MENU_ roles per page",
            "info": "Showing _START_ to _END_ of _TOTAL_ roles"
        }
    });
});
</script>
@endpush
@endsection
