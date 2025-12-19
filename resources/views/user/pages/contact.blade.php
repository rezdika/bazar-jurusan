@extends('user.main')

@section('title', 'Kontak - Baknus Livestream')

@section('styles')
<style>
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
</style>
@endsection

@section('content')
<!-- Header Section -->
<section class="hero-section" style="background-image: url('{{ asset('assets/images/banner/banner all.jpg') }}');">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-4 fw-bold mb-3">Hubungi Kami</h1>
                <p class="lead fs-4">Punya pertanyaan tentang Baknus Livestream? Kami siap membantu Anda!</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-4">Kirim Pesan</h3>
                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Nomor Telepon</label>
                                    <input type="tel" class="form-control" id="phone">
                                </div>
                                <div class="col-md-6">
                                    <label for="subject" class="form-label">Subjek</label>
                                    <select class="form-select" id="subject" required>
                                        <option value="">Pilih Subjek</option>
                                        <option value="info">Informasi Umum</option>
                                        <option value="product">Pertanyaan Produk</option>
                                        <option value="collaboration">Kerjasama</option>
                                        <option value="other">Lainnya</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Pesan</label>
                                    <textarea class="form-control" id="message" rows="5" required placeholder="Tulis pesan Anda di sini..."></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Contact Info -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4">Informasi Kontak</h4>
                        
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-map-marker-alt fa-lg text-primary me-3"></i>
                                <div>
                                    <h6 class="mb-1">Alamat</h6>
                                    <p class="mb-0 text-muted">Jl. Raya Percobaan No.65, Cileunyi Kulon<br>Kec. Cileunyi, Kabupaten Bandung, Jawa Barat 40622</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-phone fa-lg text-primary me-3"></i>
                                <div>
                                    <h6 class="mb-1">Telepon</h6>
                                    <p class="mb-0 text-muted">+62 21 1234 5678</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-envelope fa-lg text-primary me-3"></i>
                                <div>
                                    <h6 class="mb-1">Email</h6>
                                    <p class="mb-0 text-muted">info@smkbaktinusantara.sch.id</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-clock fa-lg text-primary me-3"></i>
                                <div>
                                    <h6 class="mb-1">Jam Operasional</h6>
                                    <p class="mb-0 text-muted">Senin - Jumat: 07:00 - 16:00<br>Sabtu: 07:00 - 12:00</p>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <h6 class="fw-bold mb-3">Ikuti Kami</h6>
                        <div class="d-flex gap-3">
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="fw-bold">Lokasi Kami</h3>
            <p class="text-muted">Temukan SMK Bakti Nusantara di peta</p>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.5746337639016!2d107.73738817194885!3d-6.94133099305869!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68c3407e51c4a3%3A0x3e434e3f31a8c4b3!2sSMK%20Bakti%20Nusantara%20666!5e0!3m2!1sid!2sid!4v1766066054321!5m2!1sid!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="fw-bold">Pertanyaan yang Sering Diajukan</h3>
            <p class="text-muted">Temukan jawaban untuk pertanyaan umum tentang Baknus Livestream</p>
        </div>
        
        <div class="row">
            <!-- FAQ Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="faq-sidebar">
                    <h5 class="fw-bold mb-4" style="color: #4B9DA9;">Kategori FAQ</h5>
                    <div class="faq-category active" data-category="acara">
                        <i class="fas fa-calendar me-2"></i>Acara & Jadwal
                    </div>
                    <div class="faq-category" data-category="produk">
                        <i class="fas fa-shopping-bag me-2"></i>Produk & Pembelian
                    </div>
                    <div class="faq-category" data-category="kerjasama">
                        <i class="fas fa-handshake me-2"></i>Kerjasama
                    </div>
                    <div class="faq-category" data-category="livestream">
                        <i class="fas fa-video me-2"></i>Livestream
                    </div>
                </div>
            </div>
            
            <!-- FAQ Content -->
            <div class="col-lg-9">
                <div class="faq-content">
                    <!-- Acara & Jadwal FAQs -->
                    <div class="faq-group" id="acara">
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-semibold text-primary">Kapan acara Baknus Livestream dilaksanakan?</h6>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="faq-answer">
                                <p class="text-muted mb-0">Acara Baknus Livestream dilaksanakan setiap semester, biasanya pada bulan Juni dan Desember. Informasi jadwal lengkap akan diumumkan melalui website dan media sosial kami.</p>
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-semibold text-primary">Berapa lama durasi acara berlangsung?</h6>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="faq-answer">
                                <p class="text-muted mb-0">Acara Baknus Livestream berlangsung selama satu hari penuh, mulai dari pukul 08:00 hingga 16:00 WIB. Terdapat berbagai sesi mulai dari pembukaan, pameran produk, pentas seni, hingga penutupan.</p>
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-semibold text-primary">Apakah acara gratis untuk ditonton?</h6>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="faq-answer">
                                <p class="text-muted mb-0">Ya, acara Baknus Livestream dapat ditonton secara gratis melalui platform YouTube dan Instagram Live. Tidak ada biaya untuk menyaksikan pentas seni dan pameran produk.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Produk & Pembelian FAQs -->
                    <div class="faq-group" id="produk" style="display: none;">
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-semibold text-primary">Bagaimana cara membeli produk yang dipamerkan?</h6>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="faq-answer">
                                <p class="text-muted mb-0">Anda dapat menghubungi kami melalui form kontak di website ini atau langsung menghubungi nomor telepon yang tertera. Tim kami akan membantu proses pemesanan dan pembayaran.</p>
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-semibold text-primary">Metode pembayaran apa saja yang tersedia?</h6>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="faq-answer">
                                <p class="text-muted mb-0">Kami menerima pembayaran melalui transfer bank, e-wallet (OVO, DANA, GoPay), dan pembayaran tunai untuk pembelian langsung di lokasi sekolah.</p>
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-semibold text-primary">Apakah ada garansi untuk produk yang dibeli?</h6>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="faq-answer">
                                <p class="text-muted mb-0">Setiap produk memiliki kebijakan garansi yang berbeda tergantung jenis produk. Untuk produk digital seperti aplikasi, kami memberikan support teknis selama 3 bulan.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Kerjasama FAQs -->
                    <div class="faq-group" id="kerjasama" style="display: none;">
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-semibold text-primary">Apakah ada kesempatan untuk berkolaborasi?</h6>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="faq-answer">
                                <p class="text-muted mb-0">Tentu saja! Kami terbuka untuk berbagai bentuk kerjasama dengan industri, institusi pendidikan, atau organisasi lainnya. Silakan hubungi kami untuk membahas peluang kolaborasi.</p>
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-semibold text-primary">Bagaimana cara menjadi sponsor acara?</h6>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="faq-answer">
                                <p class="text-muted mb-0">Untuk menjadi sponsor, Anda dapat menghubungi tim humas sekolah melalui email atau telepon. Kami memiliki berbagai paket sponsorship yang dapat disesuaikan dengan kebutuhan perusahaan Anda.</p>
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-semibold text-primary">Apakah bisa mengundang siswa untuk magang?</h6>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="faq-answer">
                                <p class="text-muted mb-0">Ya, kami sangat mendukung program magang untuk siswa. Perusahaan yang tertarik dapat menghubungi bagian hubungan industri untuk membahas program magang dan kerjasama lainnya.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Livestream FAQs -->
                    <div class="faq-group" id="livestream" style="display: none;">
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-semibold text-primary">Bagaimana cara mengikuti livestream?</h6>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="faq-answer">
                                <p class="text-muted mb-0">Livestream akan disiarkan melalui platform YouTube dan Instagram Live. Link streaming akan dibagikan melalui website dan media sosial kami menjelang acara dimulai.</p>
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-semibold text-primary">Apakah bisa berinteraksi selama livestream?</h6>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="faq-answer">
                                <p class="text-muted mb-0">Ya! Penonton dapat berinteraksi melalui kolom komentar di YouTube dan Instagram Live. Tim moderator akan membantu menjawab pertanyaan dan menyampaikan pesan kepada presenter.</p>
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-semibold text-primary">Apakah ada rekaman acara yang bisa ditonton ulang?</h6>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="faq-answer">
                                <p class="text-muted mb-0">Ya, seluruh acara akan direkam dan tersedia di channel YouTube SMK Bakti Nusantara setelah acara selesai. Anda dapat menonton ulang kapan saja.</p>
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
// FAQ Category Toggle
document.querySelectorAll('.faq-category').forEach(category => {
    category.addEventListener('click', function() {
        // Remove active class from all categories
        document.querySelectorAll('.faq-category').forEach(cat => cat.classList.remove('active'));
        
        // Add active class to clicked category
        this.classList.add('active');
        
        // Hide all FAQ groups
        document.querySelectorAll('.faq-group').forEach(group => group.style.display = 'none');
        
        // Show selected FAQ group
        const targetGroup = this.getAttribute('data-category');
        document.getElementById(targetGroup).style.display = 'block';
    });
});

// FAQ Toggle Function
function toggleFaq(element) {
    const answer = element.nextElementSibling;
    const icon = element.querySelector('i');
    
    if (answer.style.display === 'block') {
        answer.style.display = 'none';
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
    } else {
        // Close all other answers
        document.querySelectorAll('.faq-answer').forEach(ans => ans.style.display = 'none');
        document.querySelectorAll('.faq-question i').forEach(ic => {
            ic.classList.remove('fa-chevron-up');
            ic.classList.add('fa-chevron-down');
        });
        
        // Open clicked answer
        answer.style.display = 'block';
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Form submission handler
    const contactForm = document.querySelector('form');
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Simple form validation
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const message = document.getElementById('message').value;
        
        if (name && email && message) {
            alert('Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.');
            contactForm.reset();
        } else {
            alert('Mohon lengkapi semua field yang wajib diisi.');
        }
    });
});
</script>
@endsection