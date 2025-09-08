<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ config('theme.mode', 'light') }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Admin Panel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        
        <!-- Icons & Libraries -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
        
        <!-- Custom Theme CSS -->
        <link rel="stylesheet" href="{{ asset('css/admin-theme.css') }}">
        
        <!-- Dynamic Theme Variables -->
        <style>
            :root {
                --primary-gradient: {{ config('theme.gradients.' . config('theme.active_gradient', 'default')) }};
            }
        </style>
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="theme-{{ config('theme.active_theme_class', 'modern') }}">
        <div class="admin-wrapper">
            <!-- Sidebar Overlay for Mobile -->
            <div class="sidebar-overlay" id="sidebarOverlay"></div>
            
            <!-- Sidebar -->
            <aside class="admin-sidebar" id="adminSidebar">
                <div class="sidebar-header">
                    <a href="{{ route('dashboard') }}" class="sidebar-logo">
                        <div class="sidebar-logo-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <span class="sidebar-logo-text">{{ config('theme.name', 'Admin Panel') }}</span>
                    </a>
                </div>
                
                <nav class="sidebar-nav">
                    <ul class="sidebar-menu">
                        <!-- Dashboard -->
                        <li class="sidebar-menu-item">
                            <a href="{{ route('dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <span class="sidebar-menu-icon">
                                    <i class="fas fa-home"></i>
                                </span>
                                <span class="sidebar-menu-text">Dashboard</span>
                            </a>
                        </li>
                        
                        <!-- Products Section -->
                        <li class="sidebar-menu-item">
                            <a href="#productsMenu" class="sidebar-menu-link sidebar-dropdown-toggle {{ request()->routeIs('products.*') ? 'active' : '' }}" 
                               data-bs-toggle="collapse">
                                <span class="sidebar-menu-icon">
                                    <i class="fas fa-shopping-bag"></i>
                                </span>
                                <span class="sidebar-menu-text">Products</span>
                            </a>
                            <div class="collapse {{ request()->routeIs('products.*') ? 'show' : '' }}" id="productsMenu">
                                <ul class="sidebar-dropdown-menu">
                                    <li>
                                        <a href="{{ route('products.index') }}" class="sidebar-dropdown-item">
                                            <i class="fas fa-list me-2"></i>All Products
                                        </a>
                                    </li>
                                    @can('create-product')
                                    <li>
                                        <a href="{{ route('products.create') }}" class="sidebar-dropdown-item">
                                            <i class="fas fa-plus me-2"></i>Add Product
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </div>
                        </li>
                        
                        @if(auth()->user()->hasRole('admin'))
                        <!-- Users Section -->
                        <li class="sidebar-menu-item">
                            <a href="#usersMenu" class="sidebar-menu-link sidebar-dropdown-toggle {{ request()->routeIs('users.*') ? 'active' : '' }}" 
                               data-bs-toggle="collapse">
                                <span class="sidebar-menu-icon">
                                    <i class="fas fa-users"></i>
                                </span>
                                <span class="sidebar-menu-text">Users</span>
                            </a>
                            <div class="collapse {{ request()->routeIs('users.*') ? 'show' : '' }}" id="usersMenu">
                                <ul class="sidebar-dropdown-menu">
                                    <li>
                                        <a href="{{ route('users.index') }}" class="sidebar-dropdown-item">
                                            <i class="fas fa-list me-2"></i>All Users
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('users.create') }}" class="sidebar-dropdown-item">
                                            <i class="fas fa-user-plus me-2"></i>Add User
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        
                        <!-- Access Control Section -->
                        <li class="sidebar-menu-item">
                            <a href="#accessMenu" class="sidebar-menu-link sidebar-dropdown-toggle {{ request()->routeIs('roles.*', 'permissions.*') ? 'active' : '' }}" 
                               data-bs-toggle="collapse">
                                <span class="sidebar-menu-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </span>
                                <span class="sidebar-menu-text">Access Control</span>
                            </a>
                            <div class="collapse {{ request()->routeIs('roles.*', 'permissions.*') ? 'show' : '' }}" id="accessMenu">
                                <ul class="sidebar-dropdown-menu">
                                    <li>
                                        <a href="{{ route('roles.index') }}" class="sidebar-dropdown-item">
                                            <i class="fas fa-user-tag me-2"></i>Roles
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('permissions.index') }}" class="sidebar-dropdown-item">
                                            <i class="fas fa-key me-2"></i>Permissions
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        @endif
                        
                        <!-- Settings Section -->
                        <li class="sidebar-menu-item">
                            <a href="#settingsMenu" class="sidebar-menu-link sidebar-dropdown-toggle {{ request()->routeIs('profile.*') ? 'active' : '' }}" 
                               data-bs-toggle="collapse">
                                <span class="sidebar-menu-icon">
                                    <i class="fas fa-cog"></i>
                                </span>
                                <span class="sidebar-menu-text">Settings</span>
                            </a>
                            <div class="collapse {{ request()->routeIs('profile.*') ? 'show' : '' }}" id="settingsMenu">
                                <ul class="sidebar-dropdown-menu">
                                    <li>
                                        <a href="{{ route('profile.edit') }}" class="sidebar-dropdown-item">
                                            <i class="fas fa-user-edit me-2"></i>Edit Profile
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('profile.edit') }}#password" class="sidebar-dropdown-item">
                                            <i class="fas fa-lock me-2"></i>Change Password
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        
                        <!-- Logout -->
                        <li class="sidebar-menu-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="sidebar-menu-link w-100 text-start border-0">
                                    <span class="sidebar-menu-icon">
                                        <i class="fas fa-sign-out-alt"></i>
                                    </span>
                                    <span class="sidebar-menu-text">Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </nav>
            </aside>

            <!-- Main Content -->
            <main class="admin-main">
                <!-- Header -->
                <header class="admin-header">
                    <div class="header-left">
                        <button class="sidebar-toggle" id="sidebarToggle">
                            <i class="fas fa-bars"></i>
                        </button>
                        
                        @if(config('theme.features.search'))
                        <div class="header-search">
                            <i class="fas fa-search header-search-icon"></i>
                            <input type="text" class="header-search-input" placeholder="Search...">
                        </div>
                        @endif
                    </div>
                    
                    <div class="header-right">
                        @if(config('theme.features.notifications'))
                        <!-- Notifications -->
                        <div class="dropdown">
                            <button class="header-btn" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-bell"></i>
                                <span class="notification-badge">3</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li class="dropdown-header">
                                    <h6 class="mb-0">Notifications</h6>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="#">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle p-2 me-3">
                                                <i class="fas fa-shopping-bag"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">New Product Added</h6>
                                                <small class="text-muted">2 minutes ago</small>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li class="text-center">
                                    <a class="dropdown-item" href="#">View All</a>
                                </li>
                            </ul>
                        </div>
                        @endif
                        
                        <!-- Theme Toggle -->
                        <button class="header-btn" id="themeToggle">
                            <i class="fas fa-moon"></i>
                        </button>
                        
                        <!-- User Menu -->
                        <div class="dropdown">
                            <button class="header-user dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                @if(auth()->user()->profile_image)
                                    <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" class="header-user-avatar">
                                @else
                                    <div class="header-user-avatar bg-primary text-white d-flex align-items-center justify-content-center">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div class="header-user-info">
                                    <span class="header-user-name">{{ auth()->user()->name }}</span>
                                    <span class="header-user-role">{{ auth()->user()->roles->first()->name ?? 'User' }}</span>
                                </div>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="fas fa-user me-2"></i>My Profile
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}#password">
                                        <i class="fas fa-lock me-2"></i>Change Password
                                    </a>
                                </li>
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
                </header>
                
                <!-- Content Area -->
                <div class="admin-content">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show animate-fade-in" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show animate-fade-in" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @yield('content')
                </div>
                
                @if(config('theme.features.footer'))
                <!-- Footer -->
                <footer class="admin-footer">
                    <div class="text-muted">
                        &copy; {{ date('Y') }} {{ config('app.name') }}. Version {{ config('theme.version', '1.0.0') }}
                    </div>
                    <div class="text-muted">
                        Made with <i class="fas fa-heart text-danger"></i> using Laravel {{ app()->version() }}
                    </div>
                </footer>
                @endif
            </main>
        </div>

        <!-- Scripts -->
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
        
        <!-- Custom Admin JS -->
        <script>
            // Sidebar Toggle
            document.getElementById('sidebarToggle').addEventListener('click', function() {
                document.getElementById('adminSidebar').classList.toggle('collapsed');
                document.getElementById('sidebarOverlay').classList.toggle('show');
            });
            
            // Mobile Sidebar Overlay
            document.getElementById('sidebarOverlay').addEventListener('click', function() {
                document.getElementById('adminSidebar').classList.remove('collapsed');
                this.classList.remove('show');
            });
            
            // Theme Toggle
            document.getElementById('themeToggle').addEventListener('click', function() {
                const html = document.documentElement;
                const currentTheme = html.getAttribute('data-theme');
                const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                html.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                
                // Update icon
                const icon = this.querySelector('i');
                icon.className = newTheme === 'light' ? 'fas fa-moon' : 'fas fa-sun';
            });
            
            // Load saved theme
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme) {
                document.documentElement.setAttribute('data-theme', savedTheme);
                const icon = document.getElementById('themeToggle').querySelector('i');
                icon.className = savedTheme === 'light' ? 'fas fa-moon' : 'fas fa-sun';
            }
        </script>
        
        @stack('scripts')
    </body>
</html>
