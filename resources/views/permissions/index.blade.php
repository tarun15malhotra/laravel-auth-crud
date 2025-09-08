@extends('layouts.admin')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h2 class="mb-0"><i class="fas fa-key me-2"></i>Permissions Management</h2>
        <p class="text-muted mb-0">Manage system permissions</p>
    </div>
    <a href="{{ route('permissions.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Permission
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="permissionsTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Guard</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($permissions as $permission)
                        <tr>
                            <td>{{ $permission->id }}</td>
                            <td>
                                <span class="badge bg-info fs-6">{{ $permission->name }}</span>
                            </td>
                            <td>{{ $permission->guard_name }}</td>
                            <td>{{ $permission->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('permissions.edit', $permission) }}" 
                                        class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('permissions.destroy', $permission) }}" 
                                        method="POST" 
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this permission?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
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
    $('#permissionsTable').DataTable({
        "pageLength": 10,
        "ordering": true,
        "searching": true,
        "language": {
            "search": "Search permissions:",
            "lengthMenu": "Show _MENU_ permissions per page",
            "info": "Showing _START_ to _END_ of _TOTAL_ permissions"
        }
    });
});
</script>
@endpush
@endsection
