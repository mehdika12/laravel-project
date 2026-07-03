@extends('layouts.app')

@section('page-title', 'Customer Details')

@section('content')

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="bg-white card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-user-circle me-2"></i>
                        {{ $customer->is_company ? 'Company' : 'company' }}
                    </h5>
                    <div>
                        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <a href="#" class="btn btn-primary btn-sm">
                            <a href="{{ route('customers.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Edit
                            </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="row g-3">

                            @if ($customer->image)
                                <div class="mb-3 text-center col-12">
                                    <img src="{{ asset('storage/' . $customer->image) }}" alt="{{ $customer->name }}"
                                        class="rounded img-fluid" style="max-height: 200px;">
                                </div>
                            @endif

                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Name</label>
                            <p class="form-control-plaintext">{{ $customer->name }}</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email</label>
                            <p class="form-control-plaintext">{{ $customer->email ?? '—' }}</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Phone</label>
                            <p class="form-control-plaintext">{{ $customer->phone ?? '—' }}</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Website</label>
                            <p class="form-control-plaintext">
                                @if ($customer->website)
                                    <a href="{{ $customer->website }}" target="_blank">{{ $customer->website }}</a>
                                @else
                                    —
                                @endif
                            </p>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Address</label>
                            <p class="form-control-plaintext">
                                {{ $customer->street ?? '' }}<br>
                                {{ $customer->street2 ? $customer->street2 . '<br>' : '' }}
                                {{ $customer->city ? $customer->city . ', ' : '' }}
                                {{ $customer->state ? $customer->state . ' ' : '' }}
                                {{ $customer->zip ?? '' }}
                                @if ($customer->country)
                                    <br>{{ $customer->country }}
                                @endif
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tax ID</label>
                            <p class="form-control-plaintext">{{ $customer->tax_id ?? 'notapplicable' }}</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Partner Level</label>
                            <p class="form-control-plaintext">{{ $customer->partner_level ?? '—' }}</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Language</label>
                            <p class="form-control-plaintext">{{ $customer->language ?? '—' }}</p>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Tags</label>
                            <p class="form-control-plaintext">
                                @if ($customer->tags)
                                    @foreach (explode(',', $customer->tags) as $tag)
                                        <span class="badge bg-secondary me-1">{{ trim($tag) }}</span>
                                    @endforeach
                                @else
                                    —
                                @endif
                            </p>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Rating</label>
                            <p class="form-control-plaintext">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $customer->rating)
                                        <i class="fas fa-star star-filled"></i>
                                    @else
                                        <i class="far fa-star star-empty"></i>
                                    @endif
                                @endfor
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Orders</label>
                            <p class="form-control-plaintext">{{ $customer->orders_count }}</p>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Revenue</label>
                            <p class="form-control-plaintext">${{ number_format($customer->revenue, 0) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
