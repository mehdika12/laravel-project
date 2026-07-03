@extends('layouts.app')

@section('page-title', 'New Customer')

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="bg-white card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i> New Customer</h5>
                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('customers.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <!-- Name -->
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-bold">Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Phone -->
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-bold">Phone</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                    id="phone" name="phone" value="{{ old('phone') }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Country -->
                            <div class="col-md-6">
                                <label for="country" class="form-label fw-bold">Country</label>
                                <input type="text" class="form-control @error('country') is-invalid @enderror"
                                    id="country" name="country" value="{{ old('country') }}">
                                @error('country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Address -->
                            <div class="col-12">
                                <label for="street" class="form-label fw-bold">Street</label>
                                <input type="text" class="form-control @error('street') is-invalid @enderror"
                                    id="street" name="street" value="{{ old('street') }}">
                                @error('street')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label for="street2" class="form-label fw-bold">Street 2</label>
                                <input type="text" class="form-control @error('street2') is-invalid @enderror"
                                    id="street2" name="street2" value="{{ old('street2') }}">
                                @error('street2')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="city" class="form-label fw-bold">City</label>
                                <input type="text" class="form-control @error('city') is-invalid @enderror"
                                    id="city" name="city" value="{{ old('city') }}">
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="state" class="form-label fw-bold">State</label>
                                <input type="text" class="form-control @error('state') is-invalid @enderror"
                                    id="state" name="state" value="{{ old('state') }}">
                                @error('state')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="zip" class="form-label fw-bold">ZIP</label>
                                <input type="text" class="form-control @error('zip') is-invalid @enderror" id="zip"
                                    name="zip" value="{{ old('zip') }}">
                                @error('zip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Tax ID -->
                            <div class="col-md-6">
                                <label for="tax_id" class="form-label fw-bold">Tax ID</label>
                                <input type="text" class="form-control @error('tax_id') is-invalid @enderror"
                                    id="tax_id" name="tax_id" value="{{ old('tax_id') }}">
                                @error('tax_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Partner Level -->
                            <div class="col-md-6">
                                <label for="partner_level" class="form-label fw-bold">Partner Level</label>
                                <input type="text" class="form-control @error('partner_level') is-invalid @enderror"
                                    id="partner_level" name="partner_level" value="{{ old('partner_level') }}">
                                @error('partner_level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Website -->
                            <div class="col-md-6">
                                <label for="website" class="form-label fw-bold">Website</label>
                                <input type="url" class="form-control @error('website') is-invalid @enderror"
                                    id="website" name="website" value="{{ old('website') }}"
                                    placeholder="https://example.com">
                                @error('website')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Language -->
                            <div class="col-md-6">
                                <label for="language" class="form-label fw-bold">Language</label>
                                <input type="text" class="form-control @error('language') is-invalid @enderror"
                                    id="language" name="language" value="{{ old('language') }}">
                                @error('language')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Tags -->
                            <div class="col-12">
                                <label for="tags" class="form-label fw-bold">Tags (comma-separated)</label>
                                <input type="text" class="form-control @error('tags') is-invalid @enderror"
                                    id="tags" name="tags" value="{{ old('tags') }}"
                                    placeholder="e.g. B2B, VIP, Consulting">
                                @error('tags')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Is Company -->
                            <div class="col-12">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="is_company" name="is_company"
                                        value="1" {{ old('is_company') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_company">Is Company</label>
                                </div>
                            </div>
                            <!-- Image -->
                            <div class="col-12">
                                <label for="image" class="form-label fw-bold">Image</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror"
                                    id="image" name="image" accept="image/*">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Rating, Orders, Revenue (optional) -->
                            <div class="col-md-4">
                                <label for="rating" class="form-label fw-bold">Rating (1-5)</label>
                                <input type="number" class="form-control @error('rating') is-invalid @enderror"
                                    id="rating" name="rating" min="1" max="5"
                                    value="{{ old('rating', 3) }}">
                                @error('rating')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="orders_count" class="form-label fw-bold">Orders Count</label>
                                <input type="number" class="form-control @error('orders_count') is-invalid @enderror"
                                    id="orders_count" name="orders_count" min="0"
                                    value="{{ old('orders_count', 0) }}">
                                @error('orders_count')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="revenue" class="form-label fw-bold">Revenue</label>
                                <input type="number" step="0.01"
                                    class="form-control @error('revenue') is-invalid @enderror" id="revenue"
                                    name="revenue" min="0" value="{{ old('revenue', 0) }}">
                                @error('revenue')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Submit -->
                            <div class="mt-4 col-12">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i>
                                    Create</button>
                                <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
