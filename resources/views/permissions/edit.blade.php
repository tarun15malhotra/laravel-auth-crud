@extends('layouts.admin')

@section('content')
<div class="content-header">
    <h2 class="mb-0"><i class="fas fa-key me-2"></i>Edit Permission</h2>
    <p class="text-muted mb-0">Update permission details</p>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('permissions.update', $permission) }}">
            @csrf
            @method('PUT')
            
            <!-- Permission Name -->
            <div class="mb-4">
                <label for="name" class="form-label">Permission Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                    id="name" name="name" value="{{ old('name', $permission->name) }}" 
                    placeholder="e.g., edit-users, delete-posts" required autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Use lowercase with hyphens (e.g., create-product, edit-user)</small>
            </div>

            <hr>

            <div class="d-flex justify-content-end">
                <a href="{{ route('permissions.index') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Update Permission
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
