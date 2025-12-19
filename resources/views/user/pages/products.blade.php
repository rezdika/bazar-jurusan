@extends('user.main')

@section('title', 'Produk - Baknus Livestream')

@section('content')
<!-- Header Section -->
<section class="hero-section" style="background-image: url('{{ asset('assets/images/banner/banner all.jpg') }}');">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-4 fw-bold mb-3">Produk Bazar Jurusan</h1>
                <p class="lead fs-4 mb-4">Temukan berbagai produk kreatif dan inovatif dari siswa SMK Bakti Nusantara</p>
                
                <!-- Search Bar -->
                <div class="search-container mx-auto" style="max-width: 600px;">
                    <div class="input-group input-group-lg">
                        <input type="text" class="form-control" id="searchInput" placeholder="Cari produk berdasarkan nama atau kategori..." style="border-radius: 50px 0 0 50px; border: 2px solid #fff; background: rgba(255,255,255,0.9);">
                        <button class="btn btn-primary" type="button" id="searchBtn" style="border-radius: 0 50px 50px 0; border: 2px solid #fff; padding: 0 30px;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <div class="mt-3">
                        <small class="text-white-50">Contoh: "aplikasi mobile", "desain logo", "PPLG", "animasi"</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products Section with Sidebar -->
<section class="py-5">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Filter -->
            <div class="col-lg-3">
                <div class="sidebar-filter">
                    <div class="filter-header">
                        <h4 class="fw-bold mb-4">Filter Produk</h4>
                    </div>
                    
                    <!-- Categories Filter -->
                    <div class="filter-section mb-4">                        <h6 class="filter-title">Kategori Produk</h6>
                        <div class="filter-options">
                            <div class="filter-item active" data-filter="all">
                                <span class="filter-text">Semua Produk</span>
                                <span class="filter-count">15</span>
                            </div>
                            <div class="filter-item" data-filter="aksesoris">
                                <span class="filter-text">Aksesoris</span>
                                <span class="filter-count">8</span>
                            </div>
                            <div class="filter-item" data-filter="fashion">
                                <span class="filter-text">Fashion</span>
                                <span class="filter-count">5</span>
                            </div>
                            <div class="filter-item" data-filter="merchandise">
                                <span class="filter-text">Merchandise</span>
                                <span class="filter-count">2</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Price Range Filter -->
                    <div class="filter-section mb-4">
                        <h6 class="filter-title">Rentang Harga</h6>
                        <div class="filter-options">
                            <div class="filter-item" data-price="all">
                                <span class="filter-text">Semua Harga</span>
                            </div>
                            <div class="filter-item" data-price="0-100000">
                                <span class="filter-text">< Rp 100.000</span>
                            </div>
                            <div class="filter-item" data-price="100000-300000">
                                <span class="filter-text">Rp 100.000 - 300.000</span>
                            </div>
                            <div class="filter-item" data-price="300000-500000">
                                <span class="filter-text">Rp 300.000 - 500.000</span>
                            </div>
                            <div class="filter-item" data-price="500000+">
                                <span class="filter-text">> Rp 500.000</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Popular Products -->
                    <div class="filter-section">
                        <h6 class="filter-title">Produk Populer</h6>
                        <div class="popular-products">
                            <div class="popular-item">
                                <div class="popular-image">
                                    <i class="fas fa-shopping-bag fa-2x text-success"></i>
                                </div>
                                <div class="popular-info">
                                    <h6 class="mb-1">Tas Korean</h6>
                                    <small class="text-muted">Fashion</small>
                                    <div class="text-primary fw-bold">Rp 156.000</div>
                                </div>
                            </div>
                            <div class="popular-item">
                                <div class="popular-image">
                                    <i class="fas fa-box fa-2x text-success"></i>
                                </div>
                                <div class="popular-info">
                                    <h6 class="mb-1">Elmoti Bundling 3</h6>
                                    <small class="text-muted">Fashion</small>
                                    <div class="text-primary fw-bold">Rp 100.000</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="col-lg-9">
                <div class="products-header mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Semua Produk <span class="text-muted">(15 produk)</span></h4>
                        <div class="d-flex gap-2">
                            <select class="form-select form-select-sm" style="width: auto;">
                                <option>Urutkan: Terbaru</option>
                                <option>Harga: Rendah ke Tinggi</option>
                                <option>Harga: Tinggi ke Rendah</option>
                                <option>Nama: A-Z</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row g-4" id="products-container">
            
            <!-- Aksesoris Products -->
            <div class="col-lg-4 col-md-6 product-item" data-category="aksesoris">
                <div class="card h-100">
                    <div class="card-img-top bg-primary d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-ring fa-4x text-white"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">Aksesoris</span>
                        <h5 class="card-title">Gelang Inisial Serut</h5>
                        <p class="card-text">Gelang dengan inisial yang dapat disesuaikan dengan desain serut yang elegan.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold">Rp 9.500</span>
                            <button class="btn btn-outline-primary btn-sm">Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 product-item" data-category="fashion">
                <div class="card h-100">
                    <div class="card-img-top bg-success d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-shopping-bag fa-4x text-white"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-success mb-2">Fashion</span>
                        <h5 class="card-title">Tas Korean</h5>
                        <p class="card-text">Tas bergaya Korean dengan desain trendy dan kualitas premium.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold">Rp 156.000</span>
                            <button class="btn btn-outline-primary btn-sm">Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 product-item" data-category="fashion">
                <div class="card h-100">
                    <div class="card-img-top bg-success d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-tshirt fa-4x text-white"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-success mb-2">Fashion</span>
                        <h5 class="card-title">Elmoti Polos</h5>
                        <p class="card-text">Kaos elmoti dengan desain polos yang simpel dan nyaman dipakai.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold">Rp 20.000</span>
                            <button class="btn btn-outline-primary btn-sm">Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 product-item" data-category="fashion">
                <div class="card h-100">
                    <div class="card-img-top bg-success d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-tshirt fa-4x text-white"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-success mb-2">Fashion</span>
                        <h5 class="card-title">Elmoti Motif</h5>
                        <p class="card-text">Kaos elmoti dengan berbagai motif menarik dan desain kreatif.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold">Rp 35.000</span>
                            <button class="btn btn-outline-primary btn-sm">Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 product-item" data-category="fashion">
                <div class="card h-100">
                    <div class="card-img-top bg-success d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-box fa-4x text-white"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-success mb-2">Fashion</span>
                        <h5 class="card-title">Elmoti Bundling 3</h5>
                        <p class="card-text">Paket bundling 3 kaos elmoti dengan harga hemat dan pilihan motif beragam.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold">Rp 100.000</span>
                            <button class="btn btn-outline-primary btn-sm">Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 product-item" data-category="aksesoris">
                <div class="card h-100">
                    <div class="card-img-top bg-primary d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-thumbtack fa-4x text-white"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">Aksesoris</span>
                        <h5 class="card-title">Pin Besar</h5>
                        <p class="card-text">Pin dengan ukuran besar, cocok untuk koleksi atau hadiah dengan desain menarik.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold">Rp 3.000</span>
                            <button class="btn btn-outline-primary btn-sm">Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 product-item" data-category="aksesoris">
                <div class="card h-100">
                    <div class="card-img-top bg-primary d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-thumbtack fa-4x text-white"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">Aksesoris</span>
                        <h5 class="card-title">Pin Kecil</h5>
                        <p class="card-text">Pin dengan ukuran kecil yang praktis dan mudah dipasang di berbagai tempat.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold">Rp 2.000</span>
                            <button class="btn btn-outline-primary btn-sm">Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 product-item" data-category="aksesoris">
                <div class="card h-100">
                    <div class="card-img-top bg-primary d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-key fa-4x text-white"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">Aksesoris</span>
                        <h5 class="card-title">Keychain Akrilik</h5>
                        <p class="card-text">Gantungan kunci dari bahan akrilik berkualitas dengan desain custom yang menarik.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold">Rp 12.000</span>
                            <button class="btn btn-outline-primary btn-sm">Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 product-item" data-category="merchandise">
                <div class="card h-100">
                    <div class="card-img-top bg-warning d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-sticky-note fa-4x text-white"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-warning mb-2">Merchandise</span>
                        <h5 class="card-title">Stiker</h5>
                        <p class="card-text">Stiker dengan berbagai desain menarik, cocok untuk dekorasi laptop, HP, atau barang lainnya.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold">Rp 1.000</span>
                            <button class="btn btn-outline-primary btn-sm">Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 product-item" data-category="aksesoris">
                <div class="card h-100">
                    <div class="card-img-top bg-primary d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-key fa-4x text-white"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">Aksesoris</span>
                        <h5 class="card-title">Keychain Clay</h5>
                        <p class="card-text">Gantungan kunci dari bahan clay dengan bentuk unik dan warna-warna cerah.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold">Rp 7.000</span>
                            <button class="btn btn-outline-primary btn-sm">Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 product-item" data-category="aksesoris">
                <div class="card h-100">
                    <div class="card-img-top bg-primary d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-mobile-alt fa-4x text-white"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">Aksesoris</span>
                        <h5 class="card-title">Strap Phone</h5>
                        <p class="card-text">Tali gantungan HP dengan desain stylish dan bahan berkualitas untuk keamanan HP.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold">Rp 2.500</span>
                            <button class="btn btn-outline-primary btn-sm">Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 product-item" data-category="merchandise">
                <div class="card h-100">
                    <div class="card-img-top bg-warning d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-coffee fa-4x text-white"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-warning mb-2">Merchandise</span>
                        <h5 class="card-title">Gelas Mug</h5>
                        <p class="card-text">Gelas mug dengan desain custom yang unik, cocok untuk hadiah atau koleksi pribadi.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold">Rp 17.000</span>
                            <button class="btn btn-outline-primary btn-sm">Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 product-item" data-category="aksesoris">
                <div class="card h-100">
                    <div class="card-img-top bg-primary d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-crown fa-4x text-white"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">Aksesoris</span>
                        <h5 class="card-title">Headband</h5>
                        <p class="card-text">Headband dengan desain trendy dan nyaman dipakai untuk berbagai aktivitas.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold">Rp 10.000</span>
                            <button class="btn btn-outline-primary btn-sm">Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 product-item" data-category="aksesoris">
                <div class="card h-100">
                    <div class="card-img-top bg-primary d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-paperclip fa-4x text-white"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">Aksesoris</span>
                        <h5 class="card-title">Hair Clip</h5>
                        <p class="card-text">Jepit rambut dengan desain cantik dan bahan berkualitas untuk menata rambut.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold">Rp 5.000</span>
                            <button class="btn btn-outline-primary btn-sm">Detail</button>
                        </div>
                    </div>
                </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterItems = document.querySelectorAll('.filter-item[data-filter]');
    const productItems = document.querySelectorAll('.product-item');
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');

    // Filter by category
    filterItems.forEach(item => {
        item.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active filter
            filterItems.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Clear search
            searchInput.value = '';
            
            // Filter products
            productItems.forEach(product => {
                if (filter === 'all' || product.getAttribute('data-category') === filter) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
            
            updateProductCount();
        });
    });
    
    // Get search parameter from URL
    const urlParams = new URLSearchParams(window.location.search);
    const urlSearch = urlParams.get('search');
    if (urlSearch) {
        searchInput.value = urlSearch;
        performSearch();
    }
    
    // Search functionality
    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        
        if (searchTerm === '') {
            // Show all products if search is empty
            productItems.forEach(product => {
                product.style.display = 'block';
            });
        } else {
            productItems.forEach(product => {
                const title = product.querySelector('.card-title').textContent.toLowerCase();
                const category = product.querySelector('.badge').textContent.toLowerCase();
                const description = product.querySelector('.card-text').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || category.includes(searchTerm) || description.includes(searchTerm)) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
        }
        
        // Reset filter active state when searching
        if (searchTerm !== '') {
            filterItems.forEach(btn => btn.classList.remove('active'));
        }
        
        updateProductCount();
        
        // Update URL without page reload
        if (searchTerm) {
            const newUrl = new URL(window.location);
            newUrl.searchParams.set('search', searchTerm);
            window.history.replaceState({}, '', newUrl);
        } else {
            const newUrl = new URL(window.location);
            newUrl.searchParams.delete('search');
            window.history.replaceState({}, '', newUrl);
        }
    }
    
    // Search event listeners
    searchBtn.addEventListener('click', performSearch);
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            performSearch();
        }
    });
    
    // Real-time search
    searchInput.addEventListener('input', function() {
        if (this.value.length >= 2 || this.value.length === 0) {
            performSearch();
        }
    });
    
    // Update product count
    function updateProductCount() {
        const visibleProducts = document.querySelectorAll('.product-item[style*="block"], .product-item:not([style*="none"])');
        const searchTerm = searchInput.value.trim();
        const activeFilter = document.querySelector('.filter-item.active');
        
        let headerText = 'Hasil Pencarian';
        if (searchTerm === '' && activeFilter) {
            headerText = activeFilter.getAttribute('data-filter') === 'all' ? 'Semua Produk' : activeFilter.querySelector('.filter-text').textContent;
        } else if (searchTerm !== '') {
            headerText = `Hasil untuk "${searchTerm}"`;
        }
        
        document.querySelector('.products-header h4').innerHTML = `${headerText} <span class="text-muted">(${visibleProducts.length} produk)</span>`;
    }
});
</script>
@endsection