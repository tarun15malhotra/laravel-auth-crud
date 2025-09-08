@extends('layouts.admin')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h2 class="mb-0"><i class="fas fa-user-tag me-2"></i>Role Details</h2>
        <p class="text-muted mb-0">View role information and permissions</p>
    </div>
    <div>
        <a href="{{ route('roles.edit', $role) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Edit
        </a>
        @if(!in_array($role->name, ['admin', 'user']))
            <form action="{{ route('roles.destroy', $role) }}" method="POST" class="d-inline"
                onsubmit="return confirm('Are you sure you want to delete this role?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash me-2"></i>Delete
                </button>
            </form>
        @endif
        <a href="{{ route('roles.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to List
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Role Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="150">Role Name:</th>
                        <td>
                            <span class="badge bg-{{ $role->name === 'admin' ? 'danger' : 'primary' }} fs-5">
                                {{ ucfirst($role->name) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Guard Name:</th>
                        <td>{{ $role->guard_name }}</td>
                    </tr>
                    <tr>
                        <th>Created:</th>
                        <td>{{ $role->created_at->format('F d, Y h:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Last Updated:</th>
                        <td>{{ $role->updated_at->format('F d, Y h:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Total Users:</th>
                        <td>{{ $role->users->count() }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Users with this Role</h5>
            </div>
            <div class="card-body">
                @if($role->users->count() > 0)
                    <ul class="list-group">
                        @foreach($role->users as $user)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $user->name }}</strong><br>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </div>
                                <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">No users assigned to this role</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Permissions</h5>
            </div>
            <div class="card-body">
                @if($role->permissions->count() > 0)
                    <div class="row">
                        @foreach($role->permissions as $permission)
                            <div class="col-md-6 mb-2">
                                <span class="badge bg-secondary d-block p-2">
                                    <i class="fas fa-check-circle me-1"></i>{{ $permission->name }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No permissions assigned to this role</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
