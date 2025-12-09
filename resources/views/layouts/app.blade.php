<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            width: 230px;
            position: fixed;
            top: 0; left: 0;
            background: #343a40;
            padding-top: 70px;
        }
        .sidebar a {
            color: #cfd8dc;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
        }
        .sidebar a:hover,
        .sidebar .active {
            background: #495057;
            color: #fff;
        }
        .content {
            margin-left: 230px;
            padding-top: 70px;
        }
        .navbar {
            position: fixed;
            width: 100%;
            z-index: 1000;
        }
    </style>

</head>
<body>

    {{-- Top Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                Admin Panel
            </a>

            <div class="d-flex align-items-center">
                @auth
                    <span class="text-white me-3">Hi, {{ auth()->user()->name }}</span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-outline-light">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Sidebar --}}
    <div class="sidebar">
        <a href="{{ route('admin.dashboard') }}" 
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
           Dashboard
        </a>

        <a href="{{ route('admin.orders') }}"
           class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
           Orders
        </a>

        <a href="{{ route('admin.products.index') }}"
          class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">
           Products
        </a>
        
        <a href="{{ route('home') }}">
           Back to Shop
        </a>
    </div>

    {{-- Main Content --}}
    <div class="content">
        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
