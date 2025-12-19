<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Baknus Livestream - Bazar Jurusan SMK Bakti Nusantara')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #495057;
            --secondary-color: #6c757d;
            --accent-color: #F875AA;
            --light-bg: #f8f9fa;
            --text-dark: #212529;
            --text-light: #6c757d;
            --white: #ffffff;
            --border-color: #dee2e6;
        }
        
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
        }
        
        /* Typography */
        h1, h2, h3, h4, h5, h6,
        .display-1, .display-2, .display-3, .display-4, .display-5, .display-6 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }
        
        p, .lead, body, .card-text, .text-muted, .btn, .form-control, .nav-link {
            font-family: 'Inter', sans-serif;
        }
        
        .hero-section h1, .hero-section h2 {
            font-family: 'Playfair Display', serif;
            font-weight: 800;
        }
        
        .section-title, .fw-bold {
            font-family: 'Playfair Display', serif;
        }
        
        .top-bar {
            background-color: #4B9DA9;
            padding: 0.6rem 0;
            font-size: 0.85rem;
        }
        
        .social-links-top a {
            font-size: 0.9rem;
            transition: all 0.3s ease;
            padding: 0.2rem;
        }
        
        .social-links-top a:hover {
            color: #87CEEB !important;
        }
        
        .navbar-info {
            font-size: 0.85rem;
        }
        
        .social-links-navbar a {
            font-size: 0.9rem;
            transition: all 0.3s ease;
            padding: 0.3rem;
        }
        
        .social-links-navbar a:hover {
            color: #87CEEB !important;
        }
        
        .sidebar-filter {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            position: sticky;
            top: 2rem;
        }
        
        .filter-title {
            color: #4B9DA9;
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .filter-item {
            display: flex;
            justify-content: between;
            align-items: center;
            padding: 0.8rem 1rem;
            margin-bottom: 0.5rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid #f1f3f4;
        }
        
        .filter-item:hover {
            background: #f8f9fa;
            border-color: #4B9DA9;
        }
        
        .filter-item.active {
            background: #4B9DA9;
            color: white;
            border-color: #4B9DA9;
        }
        
        .filter-text {
            flex: 1;
            font-weight: 500;
        }
        
        .filter-count {
            background: rgba(255,255,255,0.2);
            padding: 0.2rem 0.6rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .filter-item:not(.active) .filter-count {
            background: #e9ecef;
            color: #6c757d;
        }
        
        .popular-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            margin-bottom: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .popular-item:hover {
            background: #e9ecef;
        }
        
        .popular-image {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
        }
        
        .popular-info h6 {
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .products-header {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .image-container {
            position: relative;
            margin-bottom: 0;
            display: inline-block;
            width: fit-content;
            line-height: 0;
        }
        
        .image-container img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            display: block;
            width: 100%;
        }
        
        .image-underline {
            width: 100%;
            height: 4px;
            background: #4B9DA9;
            margin: 0;
            padding: 0;
        }
        
        .content-text {
            padding: 2rem 0;
        }
        
        .table-primary {
            --bs-table-bg: #4B9DA9;
            --bs-table-color: white;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(75, 157, 169, 0.1);
        }
        
        .navbar {
            background: var(--white) !important;
            padding: 1.2rem 0;
            border-bottom: none;
        }
        
        .contact-info {
            font-size: 0.85rem;
        }
        
        .navbar-menu {
            background: white;
            padding: 0;
            border-top: 2px solid #87CEEB;
            border-bottom: 1px solid #e9ecef;
        }
        
        .navbar-menu .nav {
            gap: 3rem;
        }
        
        .navbar-menu .nav-item {
            position: relative;
        }
        
        .navbar-menu .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            padding: 1rem 0 !important;
            transition: all 0.3s ease;
            border-bottom: 2px solid transparent;
        }
        
        .navbar-menu .nav-link:hover,
        .navbar-menu .nav-link.active {
            color: #87CEEB !important;
            border-bottom-color: #87CEEB;
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
        }
        
        .search-form {
            width: 100%;
        }
        
        .search-form .form-control {
            border: 2px solid #e9ecef;
            border-right: none;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
        }
        
        .search-form .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: none;
        }
        
        .btn-search {
            background-color: var(--accent-color);
            border: 2px solid var(--accent-color);
            color: white;
            padding: 0.75rem 1.2rem;
        }
        
        .btn-search:hover {
            background-color: #e85d96;
            border-color: #e85d96;
        }
        

        
        .hero-section {
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: white;
            padding: 120px 0;
            position: relative;
            min-height: 600px;
            display: flex;
            align-items: center;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(108, 117, 125, 0.4);
            z-index: 1;
        }
        
        .hero-section .container {
            position: relative;
            z-index: 2;
        }
        
        .card {
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border-radius: 12px;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.15);
        }
        
        .btn-primary {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            border-radius: 8px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: #e85d96;
            border-color: #e85d96;
            transform: translateY(-2px);
        }
        
        .btn-outline-primary {
            border: 2px solid var(--accent-color);
            color: var(--accent-color);
            border-radius: 8px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            transform: translateY(-2px);
        }
        
        .footer {
            background: white;
            color: var(--text-dark);
            padding: 60px 0 20px;
            border-top: 4px solid #87CEEB;
            position: relative;
        }
        
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, #87CEEB, transparent);
        }
        
        .footer-title {
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--text-dark);
            position: relative;
        }
        
        .footer-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 30px;
            height: 2px;
            background: #87CEEB;
        }
        
        .footer-links li {
            margin-bottom: 0.8rem;
        }
        
        .footer-links a {
            color: var(--text-light) !important;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .footer-links a:hover {
            color: #87CEEB !important;
            padding-left: 5px;
        }
        
        .footer-contact {
            font-size: 0.9rem;
        }
        
        .newsletter-section {
            background: #f8f9fa;
            border: 2px solid #87CEEB;
            padding: 2rem;
            border-radius: 10px;
            margin: 3rem 0 2rem;
        }
        
        .newsletter-section h5 {
            color: var(--text-dark);
        }
        
        .newsletter-section p {
            color: var(--text-light);
        }
        
        .newsletter-form .form-control {
            border: none;
            padding: 0.8rem 1rem;
            border-radius: 5px 0 0 5px;
        }
        
        .btn-newsletter {
            background-color: var(--accent-color);
            border: none;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 0 5px 5px 0;
            font-weight: 600;
        }
        
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            background: #87CEEB;
            color: white !important;
            border-radius: 50%;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background: #4682B4;
            transform: translateY(-2px);
        }
        
        .jurusan-card {
            border-left: 4px solid var(--accent-color);
            background: var(--white);
        }
        
        .bg-primary {
            background-color: var(--primary-color) !important;
        }
        
        .bg-light {
            background-color: var(--light-bg) !important;
        }
        
        .text-primary {
            color: #4B9DA9 !important;
        }
        
        .badge {
            border-radius: 6px;
            padding: 8px 15px;
            font-weight: 600;
        }
        
        .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 3rem;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background-color: var(--accent-color);
            border-radius: 2px;
        }
        
        .footer-info p {
            margin-bottom: 1rem;
            color: var(--text-light);
            font-weight: 400;
        }
        
        .footer-bottom {
            border-top: 1px solid #87CEEB;
            margin-top: 3rem;
            padding-top: 2rem;
        }
        
        .footer-bottom p {
            color: var(--text-light);
        }
    </style>
    @yield('styles')
</head>
<body>
    @include('user.partials.header')
    
    <main>
        @yield('content')
    </main>
    
    @include('user.partials.footer')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>