@extends('layouts.admin')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h2 class="mb-0"><i class="fas fa-user me-2"></i>User Details</h2>
        <p class="text-muted mb-0">View user information</p>
    </div>
    <div>
        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Edit
        </a>
        @if($user->id !== auth()->id())
            <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
                onsubmit="return confirm('Are you sure you want to delete this user?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash me-2"></i>Delete
                </button>
            </form>
        @endif
        <a href="{{ route('users.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to List
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                @if($user->profile_image)
                    <img src="{{ asset('storage/' . $user->profile_image) }}" 
                        class="rounded-circle mb-3" width="150" height="150">
                @else
                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center mx-auto mb-3" 
                        style="width: 150px; height: 150px; font-size: 48px;">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif
                <h3>{{ $user->name }}</h3>
                <p class="text-muted">{{ $user->email }}</p>
                @foreach($user->roles as $role)
                    <span class="badge bg-{{ $role->name === 'admin' ? 'danger' : 'primary' }} fs-6">
                        {{ ucfirst($role->name) }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">User Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Full Name:</th>
                        <td>{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email Address:</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Role:</th>
                        <td>
                            @foreach($user->roles as $role)
                                <span class="badge bg-{{ $role->name === 'admin' ? 'danger' : 'primary' }}">
                                    {{ ucfirst($role->name) }}
                                </span>
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <th>Email Verified:</th>
                        <td>
                            @if($user->email_verified_at)
                                <span class="badge bg-success">Verified</span>
                                <small class="text-muted">({{ $user->email_verified_at->format('M d, Y') }})</small>
                            @else
                                <span class="badge bg-warning">Not Verified</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Account Created:</th>
                        <td>{{ $user->created_at->format('F d, Y h:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Last Updated:</th>
                        <td>{{ $user->updated_at->format('F d, Y h:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Products Created:</th>
                        <td>{{ $user->products->count() }}</td>
                    </tr>
                </table>
            </div>
        </div>

        @if($user->roles->first())
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Permissions</h5>
            </div>
            <div class="card-body">
                @php
                    $permissions = $user->roles->first()->permissions;
                @endphp
                @if($permissions->count() > 0)
                    @foreach($permissions as $permission)
                        <span class="badge bg-secondary me-1 mb-1">{{ $permission->name }}</span>
                    @endforeach
                @else
                    <p class="text-muted mb-0">No permissions assigned to this role</p>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
