<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Jenny Beauty & Jewelry')</title>
    
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    
   
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="bg-light">

   
    <div id="loading-screen">
        <div class="text-center">
            <div class="loader-spinner mb-3"></div>
            <h4 class="display-font text-pink" style="color: var(--accent-pink);">Admin Portal Loading...</h4>
        </div>
    </div>

    
    <div class="container-fluid">
        <div class="row">
            
           
            <div class="col-md-3 col-lg-2 px-0 dashboard-sidebar position-fixed start-0 top-0 d-none d-md-block">
                <div class="p-4 border-bottom d-flex align-items-center justify-content-between" style="border-color: var(--border-color) !important;">
                    <a href="{{ route('home') }}" class="navbar-brand">
                        <span class="navbar-brand-text fs-5">Jenny Admin</span>
                    </a>
                </div>
                
                <div class="p-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="sidebar-link {{ Route::is('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="sidebar-link {{ Route::is('admin.categories') ? 'active' : '' }}" href="{{ route('admin.categories') }}">
                                <i class="bi bi-tags"></i> Categories
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="sidebar-link {{ Route::is('admin.products') ? 'active' : '' }}" href="{{ route('admin.products') }}">
                                <i class="bi bi-grid-3x3-gap"></i> Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="sidebar-link {{ Route::is('admin.orders') ? 'active' : '' }}" href="{{ route('admin.orders') }}">
                                <i class="bi bi-cart-check"></i> Orders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="sidebar-link {{ Route::is('admin.customers') ? 'active' : '' }}" href="{{ route('admin.customers') }}">
                                <i class="bi bi-people"></i> Customers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="sidebar-link {{ Route::is('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}">
                                <i class="bi bi-bar-chart"></i> Reports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="sidebar-link {{ Route::is('admin.backups') ? 'active' : '' }}" href="{{ route('admin.backups') }}">
                                <i class="bi bi-database-gear"></i> Backups
                            </a>
                        </li>
                    </ul>
                    
                    <hr class="my-4" style="border-color: var(--border-color)">
                    
                    <!-- Logout -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100 py-2 border-0 text-start d-flex align-items-center gap-2" style="border-radius: 12px;">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

            
            <nav class="navbar navbar-expand-md d-md-none navbar-custom w-100">
                <div class="container-fluid">
                    <a class="navbar-brand" href="{{ route('home') }}">
                        <span class="navbar-brand-text fs-5">Jenny Admin</span>
                    </a>
                    
                    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    
                    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel" style="background-color: var(--bg-secondary);">
                        <div class="offcanvas-header border-bottom" style="border-color: var(--border-color) !important;">
                            <h5 class="offcanvas-title display-font" id="offcanvasNavbarLabel">Admin Menu</h5>
                            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                                <li><a class="sidebar-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                                <li><a class="sidebar-link" href="{{ route('admin.categories') }}"><i class="bi bi-tags"></i> Categories</a></li>
                                <li><a class="sidebar-link" href="{{ route('admin.products') }}"><i class="bi bi-grid-3x3-gap"></i> Products</a></li>
                                <li><a class="sidebar-link" href="{{ route('admin.orders') }}"><i class="bi bi-cart-check"></i> Orders</a></li>
                                <li><a class="sidebar-link" href="{{ route('admin.customers') }}"><i class="bi bi-people"></i> Customers</a></li>
                                <li><a class="sidebar-link" href="{{ route('admin.reports') }}"><i class="bi bi-bar-chart"></i> Reports</a></li>
                                <li><a class="sidebar-link" href="{{ route('admin.backups') }}"><i class="bi bi-database-gear"></i> Backups</a></li>
                                <li class="mt-4">
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger w-100"><i class="bi bi-box-arrow-right"></i> Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

           
            <div class="col-md-9 offset-md-3 col-lg-10 offset-lg-2 px-md-4 py-4" style="background-color: var(--bg-primary); min-height: 100vh;">
                
                <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom" style="border-color: var(--border-color) !important;">
                    <h1 class="h2 display-font m-0">@yield('page_title', 'Dashboard')</h1>
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-link text-reset p-1" id="theme-toggle" title="Toggle Theme" style="font-size: 1.2rem;">
                            <i class="bi bi-moon-stars-fill"></i>
                        </button>
                        <span class="badge bg-secondary p-2">{{ auth()->user()->name }} (Admin)</span>
                    </div>
                </div>

                @yield('content')
            </div>

        </div>
    </div>

    
    <div id="toast-container-root" class="toast-container-custom"></div>

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
   
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

   
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @yield('scripts')

    
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ session('success') }}", 'success');
            });
        </script>
    @endif
    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ session('error') }}", 'error');
            });
        </script>
    @endif
</body>
</html>
