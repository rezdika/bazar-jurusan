<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-4">
                    <span class="text-white"><i class="fas fa-graduation-cap me-2"></i>SMK Bakti Nusantara - Unggul dalam Teknologi & Kreativitas</span>
                    <span class="text-white"><i class="fas fa-calendar me-2"></i>Pendaftaran Siswa Baru 2024/2025 Dibuka!</span>
                </div>
            </div>
            <div class="col-md-4 text-end">
                <div class="d-flex align-items-center justify-content-end gap-3">
                    <span class="text-white small">Follow Us:</span>
                    <div class="social-links-top">
                        <a href="#" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container">
        <div class="row w-100 align-items-center">
            <!-- Brand -->
            <div class="col-lg-3">
                <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                    <img src="{{ asset('assets/images/logosekolah.png') }}" alt="SMK Bakti Nusantara" height="55" class="me-3">
                    <div>
                        <strong style="font-size: 1.3rem;">Baknus Livestream</strong>
                        <small class="d-block text-muted" style="font-size: 0.75rem; line-height: 1;">SMK Bakti Nusantara</small>
                    </div>
                </a>
            </div>
            
            <!-- Search Form -->
            <div class="col-lg-6">
                <form class="search-form" role="search" action="{{ route('products') }}" method="GET">
                    <div class="input-group">
                        <input type="search" class="form-control" name="search" placeholder="Search..." aria-label="Search" value="{{ request('search') }}">
                        <button class="btn btn-search" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Contact Info -->
            <div class="col-lg-3 text-end">
                <div class="contact-info">
                    <small class="d-block text-muted"><i class="fas fa-phone me-1"></i>+62 21 1234 5678</small>
                    <small class="text-muted"><i class="fas fa-envelope me-1"></i>info@smkbn.sch.id</small>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Navigation Menu -->
<nav class="navbar-menu">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <!-- Menu Kiri -->
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products') ? 'active' : '' }}" href="{{ route('products') }}">
                        Produk
                    </a>
                </li>
               
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                        Kontak
                    </a>
                </li>
            </ul>
            
            <!-- Info Kanan -->
            <div class="navbar-info d-flex align-items-center gap-4">
                <div class="contact-info d-flex align-items-center gap-3">
                    <span class="text-muted"><i class="fas fa-phone me-1"></i>+62 21 1234 5678</span>
                    <span class="text-muted"><i class="fas fa-envelope me-1"></i>info@smkbn.sch.id</span>
                </div>
                <div class="social-links-navbar d-flex gap-2">
                    <a href="#" class="text-muted"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-muted"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-muted"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="text-muted"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
        </div>
    </div>
</nav>