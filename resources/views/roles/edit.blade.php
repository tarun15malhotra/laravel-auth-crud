@extends('layouts.admin')

@section('content')
<div class="content-header">
    <h2 class="mb-0"><i class="fas fa-user-tag me-2"></i>Edit Role</h2>
    <p class="text-muted mb-0">Update role and permissions</p>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('roles.update', $role) }}">
            @csrf
            @method('PUT')
            
            <!-- Role Name -->
            <div class="mb-4">
                <label for="name" class="form-label">Role Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                    id="name" name="name" value="{{ old('name', $role->name) }}" required autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if(in_array($role->name, ['admin', 'user']))
                    <small class="text-muted">System roles cannot be renamed.</small>
                @endif
            </div>

            <!-- Permissions -->
            <div class="mb-4">
                <label class="form-label">Permissions</label>
                <div class="border rounded p-3">
                    <div class="row">
                        @foreach($permissions as $permission)
                            <div class="col-md-4 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                        name="permissions[]" 
                                        value="{{ $permission->id }}" 
                                        id="permission_{{ $permission->id }}"
                                        {{ $role->hasPermissionTo($permission) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="permission_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($permissions->isEmpty())
                        <p class="text-muted mb-0">No permissions available. Create permissions first.</p>
                    @endif
                </div>
                @error('permissions')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <hr>

            <div class="d-flex justify-content-end">
                <a href="{{ route('roles.index') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Update Role
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
