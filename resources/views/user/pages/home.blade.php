@extends('user.main')

@section('title', 'Beranda - Baknus Livestream')

@section('styles')
<style>
.section-spacing {
    padding: 40px 0;
}

.section-spacing-sm {
    padding: 40px 0;
}

.content-spacing {
    margin-bottom: 40px;
}

.image-container {
    position: relative;
    margin-bottom: 15px;
}

.content-text {
    padding: 0;
    margin-top: -10px;
}

.table-responsive {
    margin-top: 30px;
}

.bg-white.p-4 {
    padding: 40px !important;
}

.faq-sidebar {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.faq-category {
    cursor: pointer;
    padding: 15px 20px;
    border-radius: 8px;
    transition: all 0.3s;
    margin-bottom: 8px;
    border: 1px solid #e9ecef;
    background: white;
}

.faq-category:hover, .faq-category.active {
    background: #4B9DA9;
    color: white;
    border-color: #4B9DA9;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(75, 157, 169, 0.3);
}

.faq-item {
    border: 1px solid #e9ecef;
    border-radius: 12px;
    margin-bottom: 20px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    transition: all 0.3s;
}

.faq-item:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

.faq-question {
    cursor: pointer;
    padding: 20px 25px;
    background: white;
    transition: all 0.3s;
    border-bottom: 1px solid #f0f0f0;
}

.faq-question:hover {
    background: #f8f9fa;
}

.faq-question h6 {
    color: #4B9DA9 !important;
    font-weight: 600;
}

.faq-answer {
    padding: 20px 25px;
    display: none;
    background: #fafafa;
    border-top: 1px solid #f0f0f0;
}
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-section" style="background-image: url('{{ asset('assets/images/banner/banner all.jpg') }}');">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-3 fw-bold mb-4">Baknus Livestream</h1>
                <h2 class="h2 mb-4">Bazar Jurusan SMK Bakti Nusantara</h2>
                <p class="lead mb-5 fs-4">Saksikan dan dukung kreativitas siswa SMK Bakti Nusantara melalui pameran produk dari 5 jurusan unggulan kami dalam acara livestream yang menarik!</p>
                <div class="d-flex gap-3 flex-wrap mb-5">
                    <a href="{{ route('products') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i>Lihat Produk
                    </a>
                    <a href="#jurusan" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-info-circle me-2"></i>Pelajari Lebih Lanjut
                    </a>
                </div>
                
                <!-- Logo Jurusan -->
                <div class="jurusan-logos">
                    <p class="text-white mb-3 fw-semibold">5 Jurusan Unggulan:</p>
                    <div class="d-flex gap-4 flex-wrap align-items-center">
                        <div class="logo-item d-flex align-items-center">
                            <img src="{{ asset('assets/images/logo_jurusan/pplg.png') }}" alt="PPLG" height="40" class="me-2">
                            <span class="text-white fw-semibold">PPLG</span>
                        </div>
                        <div class="logo-item d-flex align-items-center">
                            <img src="{{ asset('assets/images/logo_jurusan/dkv.png') }}" alt="DKV" height="40" class="me-2">
                            <span class="text-white fw-semibold">DKV</span>
                        </div>
                        <div class="logo-item d-flex align-items-center">
                            <img src="{{ asset('assets/images/logo_jurusan/anm.png') }}" alt="Animasi" height="40" class="me-2">
                            <span class="text-white fw-semibold">Animasi</span>
                        </div>
                        <div class="logo-item d-flex align-items-center">
                            <img src="{{ asset('assets/images/logo_jurusan/bdp.png') }}" alt="Pemasaran" height="40" class="me-2">
                            <span class="text-white fw-semibold">Pemasaran</span>
                        </div>
                        <div class="logo-item d-flex align-items-center">
                            <img src="{{ asset('assets/images/logo_jurusan/akt.png') }}" alt="Akuntansi" height="40" class="me-2">
                            <span class="text-white fw-semibold">Akuntansi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section-spacing-sm" style="background-image: url('{{ asset('assets/images/bg-cta.png') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; margin-top: 70px;">
    <div class="container text-center">
        <h3 class="fw-bold content-spacing">Jangan Lewatkan Acara Ini!</h3>
        <p class="lead mb-5 fs-5">Dukung kreativitas siswa SMK Bakti Nusantara dengan melihat dan membeli produk-produk unggulan mereka.</p>
        <div class="d-flex justify-content-center gap-4 flex-wrap">
            <a href="{{ route('products') }}" class="btn btn-primary btn-lg px-4 py-3">
                <i class="fas fa-shopping-cart me-2"></i>Lihat Semua Produk
            </a>
            <a href="{{ route('contact') }}" class="btn btn-outline-primary btn-lg px-4 py-3">
                <i class="fas fa-phone me-2"></i>Hubungi Kami
            </a>
        </div>
    </div>
</section>

<!-- Pentas Seni Section -->
<section style="padding: 20px 0;">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <div class="image-container">
                    <img src="{{ asset('assets/images/siswa/pplg.png') }}" alt="Pentas Seni" class="img-fluid rounded">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="content-text">
                    <h2 class="fw-bold mb-3 text-primary">Pentas Seni Baknus Livestream</h2>
                    <p class="mb-4 fs-6">Baknus Livestream tidak hanya menampilkan bazar produk, tetapi juga menghadirkan pentas seni yang memukau dari siswa-siswi SMK Bakti Nusantara. Acara ini menjadi wadah bagi siswa untuk menunjukkan bakat dan kreativitas mereka di bidang seni dan budaya.</p>
                    <p class="mb-4 fs-6">Pentas seni akan menampilkan berbagai pertunjukan seperti tari tradisional, musik modern, drama, dan pertunjukan kreatif lainnya yang mencerminkan keberagaman budaya dan talenta siswa dari berbagai jurusan.</p>
                    <ul class="list-unstyled">
                        <li class="mb-3"><i class="fas fa-music text-primary me-3"></i>Pertunjukan Musik & Band</li>
                        <li class="mb-3"><i class="fas fa-theater-masks text-primary me-3"></i>Drama & Teater</li>
                        <li class="mb-3"><i class="fas fa-palette text-primary me-3"></i>Seni Rupa & Instalasi</li>
                        <li class="mb-3"><i class="fas fa-video text-primary me-3"></i>Pertunjukan Multimedia</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bazar Jurusan Section -->
<section class="bg-light" style="padding: 20px 0;">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6 order-lg-2">
                <div class="image-container">
                    <img src="{{ asset('assets/images/siswa/akt.png') }}" alt="Bazar Jurusan" class="img-fluid rounded">
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <div class="content-text">
                    <h2 class="fw-bold mb-3 text-primary">Bazar Jurusan SMK Bakti Nusantara</h2>
                    <p class="mb-4 fs-6">Bazar jurusan merupakan pameran produk unggulan dari 5 jurusan di SMK Bakti Nusantara. Setiap jurusan akan menampilkan hasil karya terbaik siswa yang mencerminkan kompetensi dan keahlian yang telah dipelajari selama masa pendidikan.</p>
                    <p class="mb-5 fs-6">Dari aplikasi mobile hingga desain grafis, dari video animasi hingga strategi pemasaran, semua produk yang dipamerkan merupakan hasil kerja keras dan dedikasi siswa dalam mengembangkan keterampilan di bidang masing-masing.</p>
                    <div class="row g-4">
                        <div class="col-6">
                            <div class="d-flex align-items-center p-2">
                                <img src="{{ asset('assets/images/logo_jurusan/pplg.png') }}" alt="PPLG" height="35" class="me-3">
                                <span class="fw-semibold">PPLG</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center p-2">
                                <img src="{{ asset('assets/images/logo_jurusan/dkv.png') }}" alt="DKV" height="35" class="me-3">
                                <span class="fw-semibold">DKV</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center p-2">
                                <img src="{{ asset('assets/images/logo_jurusan/anm.png') }}" alt="Animasi" height="35" class="me-3">
                                <span class="fw-semibold">Animasi</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center p-2">
                                <img src="{{ asset('assets/images/logo_jurusan/bdp.png') }}" alt="Pemasaran" height="35" class="me-3">
                                <span class="fw-semibold">Pemasaran</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center p-2">
                                <img src="{{ asset('assets/images/logo_jurusan/akt.png') }}" alt="Akuntansi" height="35" class="me-3">
                                <span class="fw-semibold">Akuntansi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Timeline & Jadwal Section -->
<section class="section-spacing">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold content-spacing">Jadwal Acara Baknus Livestream</h2>
            <p class="text-muted fs-5">Rundown lengkap acara pentas seni dan bazar jurusan</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="table-responsive shadow-sm rounded">
                    <table class="table table-hover mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th scope="col" class="py-3">Waktu</th>
                                <th scope="col" class="py-3">Kegiatan</th>
                                <th scope="col" class="py-3">Lokasi</th>
                                <th scope="col" class="py-3">Penanggung Jawab</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-semibold py-3">08:00 - 08:30</td>
                                <td class="py-3">Registrasi & Persiapan</td>
                                <td class="py-3">Lobby Utama</td>
                                <td class="py-3">Panitia</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold py-3">08:30 - 09:00</td>
                                <td class="py-3">Pembukaan & Sambutan</td>
                                <td class="py-3">Aula Utama</td>
                                <td class="py-3">Kepala Sekolah</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold py-3">09:00 - 10:30</td>
                                <td class="py-3">Pentas Seni - Sesi 1</td>
                                <td class="py-3">Panggung Utama</td>
                                <td class="py-3">Tim Seni & Budaya</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold py-3">10:30 - 12:00</td>
                                <td class="py-3">Bazar Jurusan - Sesi 1</td>
                                <td class="py-3">Area Pameran</td>
                                <td class="py-3">Masing-masing Jurusan</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold py-3">12:00 - 13:00</td>
                                <td class="py-3">Istirahat & Makan Siang</td>
                                <td class="py-3">Kantin</td>
                                <td class="py-3">-</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold py-3">13:00 - 14:30</td>
                                <td class="py-3">Pentas Seni - Sesi 2</td>
                                <td class="py-3">Panggung Utama</td>
                                <td class="py-3">Tim Seni & Budaya</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold py-3">14:30 - 16:00</td>
                                <td class="py-3">Bazar Jurusan - Sesi 2</td>
                                <td class="py-3">Area Pameran</td>
                                <td class="py-3">Masing-masing Jurusan</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold py-3">16:00 - 16:30</td>
                                <td class="py-3">Penutupan & Doorprize</td>
                                <td class="py-3">Aula Utama</td>
                                <td class="py-3">Panitia</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="section-spacing bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold content-spacing">Pertanyaan yang Sering Diajukan</h2>
            <p class="text-muted fs-5">Temukan jawaban untuk pertanyaan umum seputar Baknus Livestream</p>
        </div>
        
        <div class="row g-4">
            <!-- Sidebar Filter -->
            <div class="col-lg-3">
                <div class="faq-sidebar">
                    <h5 class="fw-bold mb-4" style="color: #4B9DA9;">Kategori FAQ</h5>
                    <div class="faq-category active" data-category="all">
                        <i class="fas fa-list me-2"></i>Semua Pertanyaan
                    </div>
                    <div class="faq-category" data-category="acara">
                        <i class="fas fa-calendar me-2"></i>Tentang Acara
                    </div>
                    <div class="faq-category" data-category="produk">
                        <i class="fas fa-shopping-bag me-2"></i>Produk & Pembelian
                    </div>
                    <div class="faq-category" data-category="jurusan">
                        <i class="fas fa-graduation-cap me-2"></i>Jurusan
                    </div>
                    <div class="faq-category" data-category="teknis">
                        <i class="fas fa-cog me-2"></i>Teknis
                    </div>
                </div>
            </div>
            
            <!-- FAQ Content -->
            <div class="col-lg-9">
                <div id="faq-content">
                    <!-- Acara -->
                    <div class="faq-item" data-category="acara">
                        <div class="faq-question">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Kapan acara Baknus Livestream dilaksanakan?</h6>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p class="mb-0 text-muted">Acara Baknus Livestream dilaksanakan sesuai jadwal yang telah ditentukan. Silakan cek jadwal lengkap di bagian Timeline & Jadwal di atas.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item" data-category="acara">
                        <div class="faq-question">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Apakah acara ini gratis untuk ditonton?</h6>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p class="mb-0 text-muted">Ya, acara Baknus Livestream dapat ditonton secara gratis. Namun untuk pembelian produk akan dikenakan biaya sesuai harga yang telah ditetapkan.</p>
                        </div>
                    </div>
                    
                    <!-- Produk -->
                    <div class="faq-item" data-category="produk">
                        <div class="faq-question">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Bagaimana cara membeli produk yang dipamerkan?</h6>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p class="mb-0 text-muted">Anda dapat membeli produk melalui halaman produk di website ini atau langsung menghubungi kontak yang tersedia untuk setiap produk.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item" data-category="produk">
                        <div class="faq-question">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Apakah ada garansi untuk produk yang dibeli?</h6>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p class="mb-0 text-muted">Garansi produk tergantung pada jenis produk dan kebijakan masing-masing jurusan. Silakan tanyakan langsung kepada penjual untuk informasi garansi.</p>
                        </div>
                    </div>
                    
                    <!-- Jurusan -->
                    <div class="faq-item" data-category="jurusan">
                        <div class="faq-question">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Jurusan apa saja yang berpartisipasi dalam acara ini?</h6>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p class="mb-0 text-muted">Ada 5 jurusan yang berpartisipasi: PPLG (Pengembangan Perangkat Lunak dan Gim), DKV (Desain Komunikasi Visual), Animasi, Pemasaran, dan Akuntansi.</p>
                        </div>
                    </div>
                    
                    <!-- Teknis -->
                    <div class="faq-item" data-category="teknis">
                        <div class="faq-question">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Bagaimana jika mengalami masalah teknis saat livestream?</h6>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p class="mb-0 text-muted">Jika mengalami masalah teknis, silakan hubungi tim support melalui kontak yang tersedia atau refresh halaman browser Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// FAQ Functionality
document.addEventListener('DOMContentLoaded', function() {
    // Category filter
    const categories = document.querySelectorAll('.faq-category');
    const faqItems = document.querySelectorAll('.faq-item');
    
    categories.forEach(category => {
        category.addEventListener('click', function() {
            categories.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            
            const selectedCategory = this.dataset.category;
            
            faqItems.forEach(item => {
                if (selectedCategory === 'all' || item.dataset.category === selectedCategory) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
    
    // FAQ toggle
    const faqQuestions = document.querySelectorAll('.faq-question');
    
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const answer = this.nextElementSibling;
            const icon = this.querySelector('i');
            
            if (answer.style.display === 'block') {
                answer.style.display = 'none';
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            } else {
                answer.style.display = 'block';
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            }
        });
    });
});
</script>

@endsection