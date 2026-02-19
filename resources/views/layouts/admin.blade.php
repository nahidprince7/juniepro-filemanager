<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Turbine - Admin</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Custom CSS for admin layout -->
    <style>
        :root {
            --primary-color: #4285F4;
            --secondary-color: #0F9D58;
            --accent-color: #DB4437;
            --yellow-color: #F4B400;
            --light-color: #F0F0F0;
            --dark-color: #333333;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--light-color);
        }

        .navbar {
            background-color: var(--primary-color) !important;
        }

        .navbar .navbar-brand, .navbar .nav-link {
            color: white !important;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 255, 255, 0.8)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: #3367d6;
            border-color: #3367d6;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }

        .logo-container {
            display: flex;
            align-items: center;
        }

        .logo {
            height: 30px;
            margin-right: 10px;
        }

        #sidebar {
            min-height: calc(100vh - 56px);
            background-color: white;
            color: var(--primary-color);
            transition: all 0.3s;
            padding-top: 1rem;
            box-shadow: 0 1px 2px 0 rgba(60,64,67,0.3), 0 2px 6px 2px rgba(60,64,67,0.15);
            border-radius: 0 8px 8px 0;
            z-index: 100;
        }

        #sidebar .nav-link {
            color: var(--primary-color);
            padding: 12px 24px;
            border-radius: 0 20px 20px 0;
            margin: 4px 0;
            font-weight: 600;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
            background-color: rgba(241, 243, 244, 0.5);
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        #sidebar .nav-link i {
            margin-right: 12px;
            font-size: 20px;
            color: var(--primary-color);
        }

        #sidebar .nav-link:hover {
            color: var(--primary-color);
            background-color: #f1f3f4;
            font-weight: 700;
            box-shadow: 0 1px 2px rgba(60,64,67,0.3);
        }

        #sidebar .nav-link:hover i {
            color: var(--primary-color);
        }

        #sidebar .nav-link.active {
            color: var(--primary-color);
            background-color: #e8f0fe;
            font-weight: 700;
            box-shadow: inset 4px 0 0 var(--primary-color);
        }

        #sidebar .nav-link.active i {
            color: var(--primary-color);
        }


        /* Add a subtle divider between sidebar sections */
        #sidebar .nav-divider {
            height: 1px;
            background-color: #e0e0e0;
            margin: 12px 16px;
        }

        /* Sidebar header styling */
        #sidebar .sidebar-header {
            padding: 0 24px 16px;
            font-size: 15px;
            color: var(--primary-color);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e0e0e0;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md shadow-sm">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <div class="logo-container">
                        <svg class="logo" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-5-9h10v2H7z"/>
                            <path d="M10.3 8.29l-1.41 1.41 3.3 3.3-3.3 3.3 1.41 1.41 4.7-4.7z"/>
                        </svg>
                        <span>Turbine Admin</span>
                    </div>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                {{ Auth::user()->first_name }}
                            </a>

                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid mt-3">
            <div class="row">
                <!-- Sidebar -->
                <div id="sidebar" class="col-md-3 col-lg-2 d-md-block d-sm-block d-xs-block sidebar">
                    <div class="position-sticky pt-3">
                        <div class="sidebar-header">Main Navigation</div>
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.dashboard.path') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-folder"></i> File Manager
                                </a>
                            </li>
                            @if(Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                                    <i class="bi bi-people"></i> Manage Users
                                </a>
                            </li>
                            @endif
                            <!-- Add more sidebar items here as needed -->
                        </ul>
                    </div>
                </div>

                <!-- Main Content -->
                <main class="col-md-9 col-sm-9 col-xs-12 ms-sm-auto col-lg-10 px-md-4">
                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
