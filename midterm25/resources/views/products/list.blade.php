@extends('layouts.master')

@section('title', 'Products')

@section('content')
<div class="row mb-3">
    <div class="col-md-12">
        @can('edit products')
        <a href="{{ route('products_create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Product
        </a>
        @endcan
    </div>
</div>

<div class="row">
    @forelse($products as $product)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $product->name }}</h5>
                <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                <p class="card-text">
                    <strong>Price:</strong> ${{ number_format($product->price, 2) }}<br>
                    <strong>Stock:</strong> {{ $product->quantity }} units
                </p>
                
                @auth
                    @if(auth()->user()->hasRole('Customer') && $product->quantity > 0)
                        <form method="POST" action="{{ route('purchase_product', $product->id) }}" class="mt-2">
                            @csrf
                            <div class="input-group">
                                <input type="number" name="quantity" class="form-control" min="1" max="{{ $product->quantity }}" value="1" required>
                                <button type="submit" class="btn btn-success">Purchase</button>
                            </div>
                        </form>
                    @endif
                    
                    @can('edit products')
                        <div class="mt-2">
                            <a href="{{ route('products_edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form method="POST" action="{{ route('products_delete', $product->id) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                            </form>
                        </div>
                    @endcan
                @endauth
            </div>
        </div>
    </div>
    @empty
    <div class="col-md-12">
        <div class="alert alert-info">
            No products available yet.
            @can('edit products')
                <a href="{{ route('products_create') }}">Create the first product</a>
            @endcan
        </div>
    </div>
    @endforelse
</div>
@endsection