<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Admin Panel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        
        <!-- DataTables CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Figtree', sans-serif;
            }
            .wrapper {
                display: flex;
                min-height: 100vh;
            }
            .sidebar {
                width: 250px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            }
            .sidebar .nav-link {
                color: rgba(255,255,255,0.8);
                transition: all 0.3s;
                border-radius: 8px;
                margin: 5px 10px;
                padding: 10px 15px;
            }
            .sidebar .nav-link:hover {
                background: rgba(255,255,255,0.2);
                color: white;
            }
            .sidebar .nav-link.active {
                background: rgba(255,255,255,0.3);
                color: white;
            }
            .sidebar .dropdown-menu {
                background: rgba(0,0,0,0.2);
                border: none;
                margin-left: 20px;
            }
            .sidebar .dropdown-item {
                color: rgba(255,255,255,0.8);
                padding: 8px 15px;
            }
            .sidebar .dropdown-item:hover {
                background: rgba(255,255,255,0.1);
                color: white;
            }
            .main-content {
                flex: 1;
                background: #f8f9fa;
                display: flex;
                flex-direction: column;
            }
            .top-header {
                background: white;
                padding: 15px 30px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .content-area {
                flex: 1;
                padding: 30px;
            }
            .content-header {
                background: white;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.05);
                margin-bottom: 20px;
            }
            .card {
                border: none;
                border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            }
            .sidebar-logo {
                padding: 20px;
                text-align: center;
                border-bottom: 1px solid rgba(255,255,255,0.2);
            }
            .sidebar-logo h3 {
                color: white;
                margin: 0;
                font-weight: 600;
            }
            .footer {
                background: white;
                padding: 20px;
                text-align: center;
                border-top: 1px solid #dee2e6;
            }
            .dropdown-toggle::after {
                margin-left: auto;
            }
            .sidebar .dropdown-toggle {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
        </style>
    </head>
    <body>
        <div class="wrapper">
            <!-- Sidebar -->
            <nav class="sidebar">
                <div class="sidebar-logo">
                    <h3><i class="fas fa-store"></i> Admin Panel</h3>
                </div>
                
                <ul class="nav flex-column mt-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                    </li>
                    
                    <!-- Products Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('products.*') ? 'active' : '' }}" 
                           href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-box me-2"></i> Products
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('products.index') }}">
                                <i class="fas fa-list me-2"></i>All Products
                            </a></li>
                            @can('create-product')
                            <li><a class="dropdown-item" href="{{ route('products.create') }}">
                                <i class="fas fa-plus me-2"></i>Add Product
                            </a></li>
                            @endcan
                        </ul>
                    </li>
                    
                    @if(auth()->user()->hasRole('admin'))
                    <!-- Users Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('users.*') ? 'active' : '' }}" 
                           href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-users me-2"></i> Users
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('users.index') }}">
                                <i class="fas fa-list me-2"></i>All Users
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('users.create') }}">
                                <i class="fas fa-user-plus me-2"></i>Add User
                            </a></li>
                        </ul>
                    </li>
                    
                    <!-- Roles & Permissions Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('roles.*', 'permissions.*') ? 'active' : '' }}" 
                           href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-user-shield me-2"></i> Access Control
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('roles.index') }}">
                                <i class="fas fa-user-tag me-2"></i>Roles
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('permissions.index') }}">
                                <i class="fas fa-key me-2"></i>Permissions
                            </a></li>
                        </ul>
                    </li>
                    @endif
                    
                    <!-- Profile Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('profile.*') ? 'active' : '' }}" 
                           href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-user-cog me-2"></i> Profile
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="fas fa-edit me-2"></i>Edit Profile
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}#password">
                                <i class="fas fa-lock me-2"></i>Change Password
                            </a></li>
                        </ul>
                    </li>
                    
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>

            <!-- Main content -->
            <div class="main-content">
                <!-- Top Header -->
                <div class="top-header">
                    <div>
                        <h4 class="mb-0">Welcome, {{ auth()->user()->name }}!</h4>
                        <small class="text-muted">{{ now()->format('l, F d, Y') }}</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="dropdown me-3">
                            <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-bell"></i>
                                <span class="badge bg-danger">3</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><h6 class="dropdown-header">Notifications</h6></li>
                                <li><a class="dropdown-item" href="#">
                                    <i class="fas fa-box text-primary me-2"></i>New product added
                                </a></li>
                                <li><a class="dropdown-item" href="#">
                                    <i class="fas fa-user text-success me-2"></i>New user registered
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-center" href="#">View all</a></li>
                            </ul>
                        </div>
                        
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                                @if(auth()->user()->profile_image)
                                    <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" class="rounded-circle me-2" width="30" height="30">
                                @else
                                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                        <i class="fas fa-user" style="font-size: 14px;"></i>
                                    </div>
                                @endif
                                {{ auth()->user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fas fa-user me-2"></i>My Profile
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}#password">
                                    <i class="fas fa-lock me-2"></i>Change Password
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Content Area -->
                <div class="content-area">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @yield('content')
                </div>
                
                <!-- Footer -->
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-0">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                            </div>
                            <div class="col-md-6 text-end">
                                <p class="mb-0">
                                    Made with <i class="fas fa-heart text-danger"></i> using Laravel {{ app()->version() }}
                                </p>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>

        <!-- jQuery and Bootstrap JS -->
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        
        <!-- DataTables JS -->
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
        
        @stack('scripts')
    </body>
</html>
