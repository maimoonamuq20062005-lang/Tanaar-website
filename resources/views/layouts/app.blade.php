<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tanaar - Unique & Beautiful') - Tanaar Store</title>
    @php
        $viteManifest = public_path('build/manifest.json');
    @endphp
    @if (file_exists($viteManifest))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <script src="{{ asset('js/app.js') }}" defer></script>
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700;800&family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #e17f93;
            --primary-dark: #c96a7d;
            --primary-light: #f094a8;
            --secondary-color: #000000;
            --secondary-dark: #f5f5f5;
            --accent-color: #000000;
            --accent-warm: #000000;
            --dark-color: #000000;
            --dark-light: #1a1a1a;
            --success-color: #059669;
            --warning-color: #d97706;
            --error-color: #dc2626;
            --gradient-primary: linear-gradient(135deg, #FFFFFF 0%, #e17f93 100%);
            --gradient-secondary: linear-gradient(135deg, #e17f93 0%, #FFFFFF 100%);
            --gradient-dark: linear-gradient(135deg, #FFFFFF 0%, #f5f5f5 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: #FFFFFF;
            color: #000000;
            animation: fadeIn 0.6s ease-in;
        }
        
  
        h1, h2, h3, h4, h5, h6, p, span, div, a, li, td, th, label, input, textarea, select, button, i, .bi {
            color: #000000;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        
        /* Main font for headings, buttons, and important elements */
        h1, h2, h3, h4, h5, h6,
        .btn, .navbar-brand, .product-name, .product-price,
        .form-label, .card-title, .alert-heading {
            font-family: 'Poppins', sans-serif;
        }

        /* Navigation */
        .navbar-custom {
            background: var(--gradient-primary);
            box-shadow: 0 4px 20px rgba(255, 182, 193, 0.2);
            padding: 0.125rem 0;
            backdrop-filter: blur(10px);
            animation: slideDown 0.5s ease-out;
            position: relative;
            z-index: 1050;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .navbar-brand img {
            height: 60px;
            width: auto;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover img {
            transform: scale(1.05);
            opacity: 0.9;
        }

        .nav-link {
            color: #000000 !important;
            margin: 0 10px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 500;
            position: relative;
            padding: 2px 12px !important;
            border-radius: 8px;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--primary-color);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover {
            color: #000000 !important;
            transform: translateY(-2px);
            background: rgba(255, 182, 193, 0.1);
        }

        .nav-link:hover::before {
            width: 80%;
        }

        .nav-link.active {
            color: #000000 !important;
            background: rgba(255, 182, 193, 0.15);
        }

        .nav-link.active::before {
            width: 80%;
        }

        /* Dropdown Menu z-index */
        .dropdown-menu {
            z-index: 1060 !important;
        }

        .dropdown-item {
            color: #000000 !important;
        }

        .dropdown-item:hover {
            color: #000000 !important;
            background-color: rgba(225, 127, 147, 0.1);
        }

        /* Hero Section */
        .hero-section {
            background: var(--gradient-primary);
            color: var(--dark-color);
            padding: 120px 20px;
            text-align: center;
            margin-bottom: 50px;
            position: relative;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
        }

        .hero-section::before {
            display: none;
        }

        .hero-section::after {
            display: none;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .hero-section .container {
            position: relative;
            z-index: 1;
            animation: slideUp 0.8s ease-out;
        }

        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: none;
            color: #000000;
            animation: slideUp 0.8s ease-out 0.2s both;
        }

        .hero-section p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            text-shadow: none;
            color: #000000;
            animation: slideUp 0.8s ease-out 0.4s both;
        }

        /* Product Cards */
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
            animation: slideUp 0.6s ease-out;
            border: 1px solid #e2e8f0;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 24px rgba(128, 0, 32, 0.2);
            border-color: var(--primary-color);
        }

        .product-img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            background: #f1f5f9;
            transition: transform 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .product-card:hover .product-img {
            transform: scale(1.05);
        }

        .product-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            position: relative;
            z-index: 1;
            background: white;
        }

        .product-category {
            display: inline-block;
            background: #f5e6d3;
            color: var(--primary-color);
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 10px;
            width: fit-content;
            animation: slideInLeft 0.5s ease-out;
        }

        .product-name {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 8px;
            transition: color 0.3s ease;
        }

        .product-card:hover .product-name {
            color: var(--primary-color);
        }

        .product-description {
            color: #000000;
            font-size: 0.9rem;
            margin-bottom: 10px;
            flex-grow: 1;
            line-height: 1.6;
        }

        .product-price {
            font-size: 1.8rem;
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 15px;
        }

        .product-stock {
            font-size: 0.85rem;
            margin-bottom: 15px;
        }

        .stock-badge {
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: 600;
        }

        .stock-in {
            background: #d4edda;
            color: #155724;
        }

        .stock-out {
            background: #f8d7da;
            color: #721c24;
        }

        .btn-primary-custom {
            background: var(--gradient-primary);
            border: none;
            color: #000000;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .btn-primary-custom:hover {
            background: var(--gradient-secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(128, 0, 32, 0.4);
            color: #000000;
        }

        .btn-primary-custom:active {
            transform: translateY(0);
        }

        .btn-outline-custom {
            border: 2px solid var(--primary-color);
            color: #000000;
            background: transparent;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-outline-custom:hover {
            background: var(--gradient-primary);
            color: #000000;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(128, 0, 32, 0.3);
        }

        /* Search Section */
        .search-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 40px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            animation: slideUp 0.6s ease-out;
            border: 1px solid #e2e8f0;
        }

        .search-box {
            display: flex;
            gap: 10px;
        }

        .search-box input {
            flex: 1;
            padding: 14px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .search-box input:focus {
            border-color: var(--primary-color);
            background: white;
            box-shadow: 0 0 0 3px rgba(128, 0, 32, 0.1);
            outline: none;
        }

        .search-box button {
            padding: 14px 35px;
            background: var(--gradient-primary);
            border: none;
            border-radius: 8px;
            color: #000000;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .search-box button:hover {
            background: var(--gradient-secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(128, 0, 32, 0.3);
            color: #000000;
        }

        /* Footer */
        .footer {
            background: var(--primary-color);
            color: var(--primary-dark);
            padding: 60px 20px 25px;
            margin-top: 80px;
            position: relative;
            overflow: hidden;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--primary-dark);
        }

        .footer h5 {
            color: #000000;
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 1.2rem;
        }

        .footer-link {
            color: #000000;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            position: relative;
        }

        .footer-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-dark);
            transition: width 0.3s ease;
        }

        .footer-link:hover {
            color: #000000;
            transform: translateX(5px);
        }

        .footer-link:hover::after {
            width: 100%;
        }

        .footer-bottom {
            border-top: 1px solid var(--primary-dark);
            padding-top: 25px;
            text-align: center;
            margin-top: 40px;
            color: #000000;
        }

        /* Forms */
        .form-control-custom {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .form-control-custom:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(128, 0, 32, 0.1);
            background: white;
            outline: none;
        }

        .form-label {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 8px;
        }

        /* Alerts */
        .alert-custom {
            border: none;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid var(--success-color);
            box-shadow: 0 2px 8px rgba(5, 150, 105, 0.15);
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid var(--error-color);
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.15);
        }

        /* Pagination */
        .pagination {
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
        }

        .page-link {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            border-radius: 10px;
            transition: all 0.3s ease;
            margin: 0 3px;
        }

        .page-link:hover {
            background: var(--gradient-primary);
            color: #000000;
            border-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(128, 0, 32, 0.3);
        }

        .page-link.active {
            background: var(--gradient-primary);
            color: #000000;
            border-color: var(--primary-color);
            box-shadow: 0 2px 8px rgba(128, 0, 32, 0.3);
        }

        /* Cart */
        .cart-badge {
            background: var(--gradient-primary);
            color: #000000;
            border-radius: 50%;
            padding: 4px 9px;
            font-size: 0.75rem;
            font-weight: bold;
            position: absolute;
            top: -8px;
            right: -8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        }

        .cart-item {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        /* Scroll Animations */
        .fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease-out;
        }

        .fade-in-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .fade-in-left {
            opacity: 0;
            transform: translateX(-30px);
            transition: all 0.6s ease-out;
        }

        .fade-in-left.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .fade-in-right {
            opacity: 0;
            transform: translateX(30px);
            transition: all 0.6s ease-out;
        }

        .fade-in-right.visible {
            opacity: 1;
            transform: translateX(0);
        }

        /* Loading Animation */
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .loading-spinner {
            border: 3px solid rgba(99, 102, 241, 0.1);
            border-top: 3px solid var(--primary-color);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }

        /* Glassmorphism Effect */
        .glass-effect {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        /* Gradient Text */
        .gradient-text {
            color: var(--primary-color);
        }

        /* Shimmer Effect */
        .shimmer {
            background: linear-gradient(
                90deg,
                rgba(255,255,255,0) 0%,
                rgba(255,255,255,0.3) 50%,
                rgba(255,255,255,0) 100%
            );
            background-size: 1000px 100%;
            animation: shimmer 2s infinite;
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Selection Color */
        ::selection {
            background: var(--primary-color);
            color: #000000;
        }

        ::-moz-selection {
            background: var(--primary-color);
            color: #000000;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2rem;
            }

            .hero-section p {
                font-size: 1rem;
            }

            .product-card {
                margin-bottom: 20px;
            }

            .navbar-brand img {
                height: 110px;
            }
        }
    </style>

    <script>
        // Scroll animations
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, observerOptions);

            // Observe all elements with animation classes
            document.querySelectorAll('.fade-in-up, .fade-in-left, .fade-in-right').forEach(el => {
                observer.observe(el);
            });

            // Add stagger animation to product cards
            const productCards = document.querySelectorAll('.product-card');
            productCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                observer.observe(card);
            });
        });

        // Smooth hover effects for buttons
        document.querySelectorAll('.btn-primary-custom, .btn-outline-custom').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px) scale(1.05)';
            });
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    </script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Tanaar" style="height: 60px; width: auto;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link @if(Route::currentRouteName() == 'home') active @endif" href="{{ route('home') }}">
                            <i class="bi bi-house"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(Route::currentRouteName() == 'products.index') active @endif" href="{{ route('products.index') }}">
                            <i class="bi bi-shop"></i> Shop
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart"></i> Cart
                            @if(auth()->user() && auth()->user()->cart && auth()->user()->cart->items->count() > 0)
                                <span class="cart-badge">{{ auth()->user()->cart->items->count() }}</span>
                            @endif
                        </a>
                    </li>
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> {{ auth()->user()->first_name }}
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="bi bi-person"></i> Profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="bi bi-box"></i> My Orders</a></li>
                                @if(auth()->user()->is_seller || auth()->user()->is_admin)
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('seller.dashboard') }}"><i class="bi bi-shop"></i> Seller Dashboard</a></li>
                                @endif
                                @if(auth()->user()->is_admin)
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Admin Panel</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}"><i class="bi bi-person-plus"></i> Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Alerts -->
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-error alert-custom alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <h5 style="font-family: 'Dancing Script', cursive; font-weight: 600; color: #000000;">Tanaar</h5>
                    <p style="color: #000000;">Premium handcrafted gift items made with love and passion. Support local artisans.</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="footer-link">Home</a></li>
                        <li><a href="{{ route('products.index') }}" class="footer-link">Shop</a></li>
                        <li><a href="{{ route('cart.index') }}" class="footer-link">Cart</a></li>
                        <li><a href="#" class="footer-link">About Us</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Support</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('contact.show') }}" class="footer-link">Contact Us</a></li>
                        <li><a href="{{ route('support.shipping') }}" class="footer-link">Shipping Info</a></li>
                        <li><a href="{{ route('support.returns') }}" class="footer-link">Returns</a></li>
                        <li><a href="{{ route('support.faqs') }}" class="footer-link">FAQs</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Follow Us</h5>
                    <div class="social-links">
                        <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" class="footer-link me-3" title="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" class="footer-link me-3" title="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="https://x.com/" target="_blank" rel="noopener noreferrer" class="footer-link me-3" title="X (Twitter)">
                            <i class="bi bi-twitter"></i>
                        </a>
                        <a href="https://www.pinterest.com/" target="_blank" rel="noopener noreferrer" class="footer-link" title="Pinterest">
                            <i class="bi bi-pinterest"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Tanaar. All rights reserved. | Privacy Policy | Terms of Service</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
