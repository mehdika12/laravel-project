@extends('layouts.app')

@section('page-title', 'Order ' . $salesOrder->order_number)

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="bg-white card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">
                            <i class="fas fa-file-invoice me-2"></i>
                            {{ $salesOrder->order_number }}
                            <span
                                class="badge bg-{{ $salesOrder->status == 'sales_order' ? 'success' : ($salesOrder->status == 'cancelled' ? 'danger' : 'info') }} ms-2">
                                {{ ucfirst(str_replace('_', ' ', $salesOrder->status)) }}
                            </span>
                        </h5>
                        <small class="text-muted">
                            Created {{ optional($salesOrder->created_at)->format('M d, Y g:i A') ?: 'N/A' }}
                        </small>
                    </div>
                    <div>
                        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Customer Info -->
                        <div class="col-md-4">
                            <h6 class="fw-bold">Customer</h6>
                            @if ($salesOrder->customer)
                                <p>
                                    <strong>{{ $salesOrder->customer->name }}</strong><br>
                                    @if ($salesOrder->customer->street)
                                        {{ $salesOrder->customer->street }}<br>
                                    @endif
                                    @if ($salesOrder->customer->city || $salesOrder->customer->state)
                                        {{ $salesOrder->customer->city }}, {{ $salesOrder->customer->state }}
                                        {{ $salesOrder->customer->zip }}<br>
                                    @endif
                                    {{ $salesOrder->customer->country ?? '' }}<br>
                                    @if ($salesOrder->customer->tax_id)
                                        <span class="badge bg-light text-dark">Tax ID:
                                            {{ $salesOrder->customer->tax_id }}</span>
                                    @endif
                                </p>
                            @else
                                <p class="text-muted">No customer assigned</p>
                            @endif

                            <hr>
                            <h6 class="fw-bold">Salesperson</h6>
                            <p>{{ optional($salesOrder->salesperson)->name ?? '—' }}</p>

                            <hr>
                            <h6 class="fw-bold">Company</h6>
                            <p>{{ $salesOrder->company ?? '—' }}</p>
                        </div>

                        <!-- Order Lines -->
                        <div class="col-md-8">
                            <h6 class="fw-bold">Order Lines</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Description</th>
                                            <th class="text-end">Qty</th>
                                            <th class="text-end">Unit Price</th>
                                            <th class="text-end">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($salesOrder->lines as $line)
                                            <tr>
                                                <td>{{ $line->product_name ?? '—' }}</td>
                                                <td>{{ $line->description ?? '—' }}</td>
                                                <td class="text-end">{{ $line->quantity }}</td>
                                                <td class="text-end">${{ number_format($line->unit_price, 2) }}</td>
                                                <td class="text-end">${{ number_format($line->subtotal, 2) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">No order lines.</td>
                                            </tr>
                                        @endforelse
                                        <tr>
                                            <td colspan="4" class="text-end fw-bold">Total</td>
                                            <td class="text-end fw-bold">${{ number_format($salesOrder->total, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
