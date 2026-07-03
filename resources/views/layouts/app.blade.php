<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CRM') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f4f7f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 70px;
            /* space for fixed navbar */
        }

        .navbar-custom {
            background: linear-gradient(90deg, #0d6e6e 0%, #0a4c4c 100%);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 0.5rem 1rem;
        }

        .navbar-custom .navbar-brand {
            color: #fff;
            font-weight: 600;
            font-size: 1.4rem;
        }

        .navbar-custom .navbar-brand i {
            margin-right: 8px;
        }

        .navbar-custom .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            padding: 0.5rem 1.2rem !important;
            border-radius: 6px;
            transition: background 0.2s;
        }

        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: #fff !important;
        }

        .navbar-custom .nav-link i {
            margin-right: 6px;
        }

        .navbar-custom .user-info {
            display: flex;
            align-items: center;
            color: #fff;
            margin-right: 15px;
        }

        .navbar-custom .user-info .avatar {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 8px;
            color: #fff;
        }

        .navbar-custom .btn-logout {
            color: #fff;
            border-color: rgba(255, 255, 255, 0.4);
        }

        .navbar-custom .btn-logout:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.7);
        }

        .main-content {
            padding: 20px;
        }

        .page-header {
            background: #fff;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-container {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .table thead th {
            border-bottom: 2px solid #e9ecef;
            color: #495057;
            font-weight: 600;
        }

        .table tbody tr:hover {
            background: #f8f9fa;
        }

        .star-filled {
            color: #f1c40f;
        }

        .star-empty {
            color: #ddd;
        }

        .search-box {
            max-width: 280px;
        }

        .pagination-info {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .btn-primary {
            background-color: #0d6e6e;
            border-color: #0d6e6e;
        }

        .btn-primary:hover {
            background-color: #0a4c4c;
            border-color: #0a4c4c;
        }

        .badge-activity {
            background: #e9ecef;
            color: #495057;
        }

        /* Smaller pagination */
        .pagination-sm .page-link {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
    </style>
</head>

<body>
    <!-- Fixed Navbar -->
    <nav class="navbar navbar-expand-md navbar-custom fixed-top">
        <div class="container-fluid">
            <!-- Brand -->
            <a class="navbar-brand" href="{{ route('customers.index') }}">
                <i class="fas fa-cubes"></i> Odoo v6.9
            </a>

            <!-- Toggle button for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar links -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a href="{{ route('customers.index') }}"
                            class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i> Customers
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('products.index') }}"
                            class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                            <i class="fas fa-box"></i> Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('sales.index') }}"
                            class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
                            <i class="fas fa-shopping-cart"></i> Sales
                        </a>

                    </li>
                </ul>

                <!-- Right side: user info + logout -->
                <div class="d-flex align-items-center">
                    <div class="user-info d-none d-md-flex">
                        <div class="avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <span>{{ Auth::user()->name ?? 'User' }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-logout btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid main-content">
        <!-- Page Header (optional) -->
        <div class="page-header">
            <h5 class="mb-0">@yield('page-title', 'Dashboard')</h5>
            <!-- You can add extra buttons here if needed -->
        </div>

        <!-- Yield content -->
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
