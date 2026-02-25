<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Merwasco') }} - @yield('title')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    @yield('styles')
    
    <style>
        body {
            background-color: #f8fafc;
            overflow-x: hidden;
        }
        
        .main-content {
            margin-left: 260px;
            transition: margin-left 0.3s ease;
        }
        
        .navbar-brand img {
            height: 40px;
        }
        
        footer {
            margin-left: 260px;
            transition: margin-left 0.3s ease;
        }
        
        /* Responsive adjustments */
        @media (max-width: 991.98px) {
            .main-content,
            footer {
                margin-left: 70px;
            }
        }
        
        @media (max-width: 767.98px) {
            .main-content,
            footer {
                margin-left: 0;
            }
            
            .sidebar {
                width: 260px !important;
            }
        }
    </style>
</head>
<body>
    <!-- Include the sidebar component -->
    <x-admin_sidebar />
    
    <div class="main-content">
        <!-- Top Navigation Bar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm sticky-top">
            <div class="container-fluid">
                <button class="btn btn-outline-primary d-lg-none ms-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas">
                    <i class="bi bi-list"></i>
                </button>
                
                <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-bar-chart-line me-2 text-primary"></i>Merwasco
                </a>
                
                <div class="navbar-nav ms-auto">
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-2 fs-5"></i>
                            <span>Admin</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                           <li>
                             
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>

                            </li>


                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Main Content Area -->
        <main class="container-fluid p-4">
            @yield('content')
        </main>
        
        <!-- Offcanvas for mobile sidebar -->
        <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="sidebarOffcanvasLabel">{{ config('app.name', 'Merwasco') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body p-0">
                <x-admin_sidebar />
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-white border-top py-3 mt-5">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 text-center">
              <!-- Footer -->
            <!-- Footer -->
            <p class="mb-0">
                &copy; {{ date('Y') }} {{ config('app.name', 'Merwasco') }}. 
                All rights reserved 
                <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" style="text-decoration: none; color: inherit;">.</a>
            </p>
          


                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html>