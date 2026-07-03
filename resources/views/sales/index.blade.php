@extends('layouts.app')

@section('page-title', 'Sales Orders')

@section('content')
    <div class="table-container">
        <div class="flex-wrap mb-3 d-flex justify-content-between align-items-center">
            <div>
                <span class="pagination-info">
                    Showing {{ $orders->firstItem() ?? 0 }} - {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }}
                </span>
            </div>
            <div class="gap-2 d-flex">
                <form method="GET" action="{{ route('sales.index') }}" class="d-flex">
                    <input type="text" name="search" class="form-control search-box"
                        placeholder="Search by number or customer..." value="{{ request('search') }}">
                    <button class="btn btn-primary ms-2" type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Number</th>
                        <th>Creation Date</th>
                        <th>Customer</th>
                        <th>Salesperson</th>
                        <th>Company</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('sales.show', $order) }}" class="text-decoration-none fw-bold text-dark">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td>{{ $order->created_at->format('M d, g:i A') }}</td>
                            <td>{{ $order->customer->name }}</td>
                            <td>{{ $order->salesperson->name ?? '—' }}</td>
                            <td>{{ $order->company ?? '—' }}</td>
                            <td>${{ number_format($order->total, 2) }}</td>
                            <td>
                                @php
                                    $badgeClass = match ($order->status) {
                                        'draft' => 'secondary',
                                        'quotation' => 'info',
                                        'sales_order' => 'success',
                                        'cancelled' => 'danger',
                                        default => 'secondary',
                                    };
                                @endphp
                                <span
                                    class="badge bg-{{ $badgeClass }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No sales orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex-wrap mt-3 d-flex justify-content-between align-items-center">
            <div>
                {{ $orders->appends(['search' => request('search')])->links('pagination::bootstrap-5') }}
            </div>
            <div>
                <span class="pagination-info">Page {{ $orders->currentPage() }} of {{ $orders->lastPage() }}</span>
            </div>
        </div>
    </div>
@endsection
