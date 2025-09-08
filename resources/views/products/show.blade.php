@extends('layouts.admin')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h2 class="mb-0"><i class="fas fa-eye me-2"></i>Product Details</h2>
        <p class="text-muted mb-0">View complete product information</p>
    </div>
    <div>
        @if(auth()->user()->hasRole('admin') || $product->user_id === auth()->id())
            @can('edit-product')
                <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-2"></i>Edit
                </a>
            @endcan
            @can('delete-product')
                <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Are you sure you want to delete this product?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Delete
                    </button>
                </form>
            @endcan
        @endif
        <a href="{{ route('products.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to List
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">{{ $product->title }}</h3>
                
                <div class="mb-4">
                    <h5 class="text-muted">Description</h5>
                    <p>{{ $product->description }}</p>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h5 class="text-muted">Price</h5>
                            <h2 class="text-success">${{ number_format($product->price, 2) }}</h2>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h5 class="text-muted">Owner</h5>
                            <p>
                                <i class="fas fa-user me-2"></i>{{ $product->user->name }}
                                <br>
                                <small class="text-muted">{{ $product->user->email }}</small>
                            </p>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h6 class="text-muted"><i class="fas fa-calendar-plus me-2"></i>Created</h6>
                            <p>{{ $product->created_at->format('F d, Y h:i A') }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h6 class="text-muted"><i class="fas fa-calendar-check me-2"></i>Last Updated</h6>
                            <p>{{ $product->updated_at->format('F d, Y h:i A') }}</p>
                        </div>
                    </div>
                </div>

                @if($product->deleted_at)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        This product was soft deleted on {{ $product->deleted_at->format('F d, Y h:i A') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">Product Image</h5>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" 
                        alt="{{ $product->title }}" 
                        class="img-fluid rounded">
                @else
                    <div class="text-center p-5 bg-light rounded">
                        <i class="fas fa-image fa-5x text-muted"></i>
                        <p class="text-muted mt-3">No image available</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h5 class="card-title mb-3">Quick Actions</h5>
                <div class="d-grid gap-2">
                    @if(auth()->user()->hasRole('admin') || $product->user_id === auth()->id())
                        @can('edit-product')
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>Edit Product
                            </a>
                        @endcan
                        @can('delete-product')
                            <form action="{{ route('products.destroy', $product) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="fas fa-trash me-2"></i>Delete Product
                                </button>
                            </form>
                        @endcan
                    @endif
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-list me-2"></i>Back to Products
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
