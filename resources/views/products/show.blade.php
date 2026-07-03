@extends('layouts.app')

@section('page-title', 'Product Details')

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="bg-white card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-box me-2"></i> {{ $product->name }}</h5>
                    <div>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @if ($product->image)
                            <div class="mb-3 text-center col-12">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    class="rounded img-fluid" style="max-height: 200px;">
                            </div>
                        @endif
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Name</label>
                            <p class="form-control-plaintext">{{ $product->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">SKU</label>
                            <p class="form-control-plaintext">{{ $product->sku }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Category</label>
                            <p class="form-control-plaintext">{{ $product->category ?? '—' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Price</label>
                            <p class="form-control-plaintext">${{ number_format($product->price, 2) }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Stock</label>
                            <p class="form-control-plaintext">{{ $product->stock }}</p>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Description</label>
                            <p class="form-control-plaintext">{{ $product->description ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
