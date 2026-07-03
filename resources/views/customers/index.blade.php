@extends('layouts.app')

@section('page-title', 'Customers')

@section('content')
    <div class="table-container">
        <div class="flex-wrap mb-3 d-flex justify-content-between align-items-center">
            <div>
                <span class="pagination-info">
                    Showing {{ $customers->firstItem() ?? 0 }} - {{ $customers->lastItem() ?? 0 }} of
                    {{ $customers->total() }}
                </span>
            </div>
            <div class="gap-2 d-flex">
                <form method="GET" action="{{ route('customers.index') }}" class="d-flex">
                    <input type="text" name="search" class="form-control search-box" placeholder="Search..."
                        value="{{ request('search') }}">
                    <button class="btn btn-primary ms-2" type="submit"><i class="fas fa-search"></i></button>
                </form>
                <a href="{{ route('customers.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> New
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Description</th>
                        <th>City</th>
                        <th>Website</th>
                        <th>Address</th>
                        <th>Country</th>
                        <th>Rating</th>
                        <th>Orders</th>
                        <th>Revenue</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr> <a href="{{ route('customers.show', $customer) }}"
                                class="text-decoration-none fw-bold text-dark">
                                <td>
                                    <a href="{{ route('customers.show', $customer) }}"
                                        class="text-decoration-none fw-bold text-dark">
                                        {{ $customer->name }}
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('customers.show', $customer) }}"
                                        class="text-decoration-none fw-bold text-dark">
                                        {{ $customer->email ?? '—' }}
                                </td>
                                <td><a href="{{ route('customers.show', $customer) }}"
                                        class="text-decoration-none fw-bold text-dark">
                                        {{ $customer->phone ?? '—' }}</td>
                                <td> <a href="{{ route('customers.show', $customer) }}"
                                        class="text-decoration-none fw-bold text-dark">

                                        @if ($customer->activities)
                                            <span class="badge badge-activity">{{ $customer->activities }}</span>
                                        @else
                                            —
                                        @endif
                                </td>
                                <td><a href="{{ route('customers.show', $customer) }}"
                                        class="text-decoration-none fw-bold text-dark">
                                        {{ $customer->city ?? '—' }}


                                </td>
                                <td> <a href="{{ route('customers.show', $customer) }}"
                                        class="text-decoration-none fw-bold text-dark">
                                        {{ $customer->website ?? '—' }}


                                </td>
                                <td> <a href="{{ route('customers.show', $customer) }}"
                                        class="text-decoration-none fw-bold text-dark">
                                        {{ $customer->street ?? '—' }}


                                </td>
                                <td><a href="{{ route('customers.show', $customer) }}"
                                        class="text-decoration-none fw-bold text-dark">
                                        {{ $customer->country ?? '—' }}</td>
                                <td> <a href="{{ route('customers.show', $customer) }}"
                                        class="text-decoration-none fw-bold text-dark">

                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $customer->rating)
                                                <i class="fas fa-star star-filled"></i>
                                            @else
                                                <i class="far fa-star star-empty"></i>
                                            @endif
                                        @endfor
                                </td>
                                <td><a href="{{ route('customers.show', $customer) }}"
                                        class="text-decoration-none fw-bold text-dark">
                                        {{ $customer->orders_count }}</td>
                                <td><a href="{{ route('customers.show', $customer) }}"
                                        class="text-decoration-none fw-bold text-dark">
                                        ${{ number_format($customer->revenue, 0) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No customers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex-wrap mt-3 d-flex justify-content-between align-items-center">
            <div>
                {{ $customers->appends(['search' => request('search')])->links('pagination::bootstrap-5') }}
            </div>
            <div>
                <span class="pagination-info">Page {{ $customers->currentPage() }} of {{ $customers->lastPage() }}</span>
            </div>
        </div>
    </div>
@endsection
