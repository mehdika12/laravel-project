@extends('layouts.app')

@section('page-title', 'Products')

@section('content')
    <div class="table-container">
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <div>
                <span class="pagination-info">
                    Showing {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} of {{ $products->total() }}
                </span>
            </div>
            <div class="gap-2 d-flex">
                <form method="GET" action="{{ route('products.index') }}" class="d-flex">
                    <input type="text" name="search" class="form-control search-box" placeholder="Search..."
                        value="{{ request('search') }}">
                    <button class="btn btn-primary ms-2" type="submit"><i class="fas fa-search"></i></button>
                </form>
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> New
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <a href="{{ route('products.show', $product) }}"
                                    class="text-decoration-none fw-bold text-dark">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->category ?? '—' }}</td>
                            <td>${{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>{{ Str::limit($product->description, 50) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-between align-items-center">
            <div>
                {{ $products->appends(['search' => request('search')])->links() }}
            </div>
            <div>
                <span class="pagination-info">Page {{ $products->currentPage() }} of {{ $products->lastPage() }}</span>
            </div>
        </div>
    </div>
@endsection
