@extends('layouts.admin')

@section('content')
<div class="content-header">
    <h2 class="mb-0"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h2>
    <p class="text-muted mb-0">Welcome back, {{ auth()->user()->name }}!</p>
</div>

<div class="row">
    <!-- Statistics Cards -->
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Total Products</h6>
                        <h2 class="mb-0">{{ \App\Models\Product::count() }}</h2>
                    </div>
                    <div>
                        <i class="fas fa-box fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">My Products</h6>
                        <h2 class="mb-0">{{ \App\Models\Product::where('user_id', auth()->id())->count() }}</h2>
                    </div>
                    <div>
                        <i class="fas fa-user-tag fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Total Users</h6>
                        <h2 class="mb-0">{{ \App\Models\User::count() }}</h2>
                    </div>
                    <div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Your Role</h6>
                        <h2 class="mb-0">{{ auth()->user()->roles->first()->name ?? 'User' }}</h2>
                    </div>
                    <div>
                        <i class="fas fa-user-shield fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Recent Products</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Owner</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(\App\Models\Product::with('user')->latest()->take(5)->get() as $product)
                                <tr>
                                    <td>{{ Str::limit($product->title, 30) }}</td>
                                    <td>${{ number_format($product->price, 2) }}</td>
                                    <td>{{ $product->user->name }}</td>
                                    <td>{{ $product->created_at->format('M d') }}</td>
                                    <td>
                                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('products.index') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-right me-2"></i>View All Products
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Quick Info</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Account Type:</strong>
                    <span class="badge bg-{{ auth()->user()->hasRole('admin') ? 'danger' : 'primary' }}">
                        {{ auth()->user()->roles->first()->name ?? 'User' }}
                    </span>
                </div>
                <div class="mb-3">
                    <strong>Email:</strong><br>
                    {{ auth()->user()->email }}
                </div>
                <div class="mb-3">
                    <strong>Member Since:</strong><br>
                    {{ auth()->user()->created_at->format('F d, Y') }}
                </div>
                <hr>
                <div class="d-grid gap-2">
                    @can('create-product')
                        <a href="{{ route('products.create') }}" class="btn btn-success">
                            <i class="fas fa-plus me-2"></i>Create New Product
                        </a>
                    @endcan
                    <a href="{{ route('profile.edit') }}" class="btn btn-secondary">
                        <i class="fas fa-user-cog me-2"></i>Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
