<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Booking</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #3a86ff;
            --primary-dark: #2667cc;
            --secondary-color: #ff6b6b;
            --light-bg: #f8f9fa;
            --dark-text: #2d3436;
            --light-text: #636e72;
            --border-radius: 12px;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dark-text);
            background-color: #f9fafb;
        }
        
        /* Modern Navbar */
        .navbar-custom {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            box-shadow: var(--shadow);
            padding: 0.8rem 0;
            transition: var(--transition);
        }
        
        .navbar-custom.scrolled {
            padding: 0.5rem 0;
            background: rgba(30, 60, 114, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .navbar-brand-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .logo-container {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .logo-container img {
            max-width: 80%;
            max-height: 80%;
        }
        
        .brand-text {
            font-weight: 700;
            font-size: 1.5rem;
            color: white;
            letter-spacing: 0.5px;
        }
        
        .brand-text span {
            color: var(--secondary-color);
        }
        
        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 0.5rem 1rem;
            margin: 0 2px;
            border-radius: 8px;
            transition: var(--transition);
        }
        
        .navbar-nav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white !important;
            transform: translateY(-2px);
        }
        
        .navbar-nav .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: white !important;
        }
        
        .nav-icon {
            margin-right: 6px;
            font-size: 0.9rem;
        }
        
        .dropdown-menu {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 0.5rem 0;
            margin-top: 10px;
        }
        
        .dropdown-item {
            padding: 0.6rem 1.5rem;
            color: var(--dark-text);
            transition: var(--transition);
        }
        
        .dropdown-item:hover {
            background-color: rgba(58, 134, 255, 0.1);
            color: var(--primary-color);
        }
        
        .dropdown-item:active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .dropdown-toggle::after {
            margin-left: 8px;
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 8px;
            font-size: 0.9rem;
        }
        
        .user-info {
            display: flex;
            align-items: center;
        }
        
        .user-name {
            font-weight: 500;
            color: var(--dark-text);
        }
        
        .user-role {
            font-size: 0.75rem;
            color: var(--light-text);
        }
        
        .navbar-toggler {
            border: none;
            padding: 0.5rem;
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.9%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        .notification-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            background-color: var(--secondary-color);
            color: white;
            font-size: 0.6rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Main content area */
        .main-content {
            margin-top: 20px;
            padding: 20px;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            min-height: 400px;
        }
        
        .page-title {
            color: var(--dark-text);
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--light-bg);
        }
        
        /* Footer */
        .footer {
            margin-top: 3rem;
            padding: 1.5rem 0;
            background-color: #f8f9fa;
            color: var(--light-text);
            font-size: 0.9rem;
            border-top: 1px solid #e9ecef;
        }
        
        /* Responsive adjustments */
        @media (max-width: 992px) {
            .navbar-nav {
                padding: 1rem 0;
            }
            
            .navbar-nav .nav-item {
                margin-bottom: 5px;
            }
            
            .dropdown-menu {
                margin-top: 0;
                box-shadow: none;
                border-left: 3px solid var(--primary-color);
                border-radius: 0 8px 8px 0;
            }
        }
        
        /* Animation for page content */
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <!-- Brand with logo -->
            <a class="navbar-brand" href="{{ route('tours.index') }}">
                <div class="navbar-brand-container">
                    <div class="logo-container">
                        <img src="./logo2.png" alt="Tour Booking Logo">
                    </div>
                    <div class="brand-text">Tour<span>Booking</span></div>
                </div>
            </a>
            
            <!-- Mobile toggle button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Navbar content -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <!-- Always visible links -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tours.index') }}">
                            <i class="fas fa-compass nav-icon"></i> Tours
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link"  href="{{ route('bookings.index') }}">
                            <i class="fas fa-map-marker-alt nav-icon"></i> Bookings
                        </a>
                    </li>
                    
                    
                    
                    <!-- Conditional links based on auth status -->
                    @guest
                        <!-- Guest links -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt nav-icon"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-light btn-sm ms-lg-2 mt-2 mt-lg-0" href="{{ route('register') }}">
                                <i class="fas fa-user-plus nav-icon"></i> Sign Up
                            </a>
                        </li>
                    @else
                        <!-- Authenticated user links -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt nav-icon"></i> Dashboard
                            </a>
                        </li>
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                <div class="user-avatar">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <div class="user-info d-none d-lg-flex flex-column">
                                    <span class="user-name">{{ Auth::user()->name }}</span>
                                    <span class="user-role">Premium Member</span>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </a>
                                </li>
                            </ul>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-5 pt-4">
        <div class="main-content fade-in">
            <h1 class="page-title">
                @if(Request::is('tours*'))
                    <i class="fas fa-compass me-2"></i> Tours
                @elseif(Request::is('dashboard*'))
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                @else
                   <!-- <p> Welcome to Tour Booking</p> -->
                @endif
            </h1>
            
            <!-- Dynamic content from Laravel -->
            @yield('content')
            
            
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <div class="logo-container me-3">
                            <img src="./logo2.png" alt="Tour Booking Logo" style="width: 30px;">
                        </div>
                        <div>
                            <h5 class="mb-0">Tour Booking</h5>
                            <small>Your gateway to unforgettable experiences</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <div class="text-muted">
                        &copy; {{ date('Y') }} Tour Booking. All rights reserved.
                    </div>
                    <div class="mt-2">
                        <a href="#" class="text-decoration-none text-muted me-3">Privacy Policy</a>
                        <a href="#" class="text-decoration-none text-muted">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-custom');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
        
        // Active link highlighting
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>