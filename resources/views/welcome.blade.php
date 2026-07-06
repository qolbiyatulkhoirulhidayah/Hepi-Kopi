@extends('layouts.app')

@section('title', 'HEPI KOPI - Sistem Kasir Drink & Go')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<style>
    /* Reset and base styles for landing page */
    .landing-wrapper {
        background-color: #FFFFFF;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    /* Navbar */
    .landing-nav {
        background-color: white;
        border-bottom: 1px solid #E5E7EB;
        padding: 16px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    .nav-logo img {
        height: 50px;
        max-width: 150px;
        object-fit: contain;
    }
    .nav-links {
        display: flex;
        gap: 24px;
        align-items: center;
    }
    .nav-links a {
        text-decoration: none;
        color: #1F2937;
        font-weight: 500;
        transition: color 0.2s;
    }
    .nav-links a:hover {
        color: #D10101;
    }
    .btn-login {
        background: #D10101;
        color: white;
        padding: 8px 24px;
        border-radius: 40px;
        font-weight: 600;
        transition: background 0.2s;
    }
    .btn-login:hover {
        background: #A80000;
        color: white;
    }

    /* Hero Section */
    .hero {
        background: linear-gradient(135deg, #FFF5F5 0%, #FFFFFF 100%);
        padding: 80px 24px;
        text-align: center;
    }
    .hero h1 {
        font-size: 48px;
        font-weight: 800;
        color: #1F2937;
        margin-bottom: 16px;
    }
    .hero h1 span {
        color: #D10101;
    }
    .hero p {
        font-size: 18px;
        color: #4B5563;
        max-width: 600px;
        margin: 0 auto 32px;
        line-height: 1.5;
    }
    .hero-buttons {
        display: flex;
        gap: 16px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .btn-primary {
        background: #D10101;
        color: white;
        padding: 12px 32px;
        border-radius: 40px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.2s;
    }
    .btn-primary:hover {
        background: #A80000;
        color: white;
    }
    .btn-outline {
        border: 1px solid #D10101;
        color: #D10101;
        padding: 12px 32px;
        border-radius: 40px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-outline:hover {
        background: #D10101;
        color: white;
    }

    /* Sections common */
    .section {
        padding: 60px 24px;
    }
    .container {
        max-width: 1200px;
        margin: 0 auto;
    }
    .section-title {
        text-align: center;
        font-size: 32px;
        font-weight: 700;
        color: #1F2937;
        margin-bottom: 48px;
    }
    .section-title span {
        color: #D10101;
    }

    /* Features grid */
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 32px;
    }
    .feature-card {
        background: white;
        border-radius: 24px;
        padding: 32px 24px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border: 1px solid #F3F4F6;
        transition: transform 0.2s;
    }
    .feature-card:hover {
        transform: translateY(-5px);
    }
    .feature-icon {
        font-size: 48px;
        margin-bottom: 20px;
    }
    .feature-card h3 {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 12px;
        color: #1F2937;
    }
    .feature-card p {
        color: #6B7280;
        line-height: 1.5;
    }

    /* About section */
    .about {
        background-color: #F9FAFB;
    }
    .about-content {
        display: flex;
        gap: 48px;
        align-items: center;
        flex-wrap: wrap;
    }
    .about-text {
        flex: 1;
    }
    .about-text h3 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 20px;
        color: #1F2937;
    }
    .about-text p {
        color: #4B5563;
        line-height: 1.6;
        margin-bottom: 16px;
    }
    .about-image {
        flex: 1;
        text-align: center;
    }
    .about-image img {
        max-width: 100%;
        border-radius: 24px;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
    }

    /* Team section */
    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 32px;
    }
    .team-card {
        text-align: center;
        background: white;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border: 1px solid #F3F4F6;
    }
    .team-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 20px;
        border: 3px solid #D10101;
    }
    .team-card h4 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    .team-card p {
        color: #6B7280;
        font-size: 14px;
    }

    /* CTA */
    .cta {
        background: linear-gradient(135deg, #D10101 0%, #A80000 100%);
        color: white;
        text-align: center;
        border-radius: 32px;
        margin: 40px auto;
        padding: 60px 24px;
    }
    .cta h2 {
        font-size: 32px;
        margin-bottom: 16px;
    }
    .cta p {
        margin-bottom: 32px;
        opacity: 0.9;
    }
    .btn-cta {
        background: white;
        color: #D10101;
        padding: 12px 32px;
        border-radius: 40px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: 0.2s;
    }
    .btn-cta:hover {
        background: #F3F4F6;
    }

    /* Footer */
    .landing-footer {
        background-color: #1F2937;
        color: #9CA3AF;
        padding: 48px 24px 24px;
        margin-top: auto;
    }
    .footer-content {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 32px;
    }
    .footer-col h4 {
        color: white;
        margin-bottom: 16px;
        font-size: 16px;
        font-weight: 600;
    }
    .footer-col p, .footer-col a {
        color: #9CA3AF;
        text-decoration: none;
        font-size: 14px;
        line-height: 1.6;
    }
    .footer-col a:hover {
        color: #D10101;
    }
    .copyright {
        text-align: center;
        padding-top: 32px;
        margin-top: 32px;
        border-top: 1px solid #374151;
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .hero h1 { font-size: 32px; }
        .section-title { font-size: 28px; }
        .about-content { flex-direction: column; }
        .nav-links { width: 100%; justify-content: space-between; }
    }
</style>
@endpush

@section('content')
<div class="landing-wrapper">
    <!-- Navbar -->
    <nav class="landing-nav">
        <div class="nav-logo">
            <img src="{{ asset('images/logo.png') }}" alt="HEPI KOPI">
        </div>
        <div class="nav-links">
            <a href="#features">Fitur</a>
            <a href="#about">Tentang</a>
            <a href="#team">Tim</a>
            <a href="{{ url('/login') }}" class="btn-login">Login</a>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <h1>HEPI KOPI<br><span>Drink & Go</span></h1>
        <p>Solusi kasir cepat untuk gerai minuman kekinian. Nikmati proses transaksi yang cepat, stok akurat, dan laporan otomatis.</p>
        <div class="hero-buttons">
            <a href="{{ url('/login') }}" class="btn-primary">Mulai Sekarang</a>
            <a href="#features" class="btn-outline">Pelajari Lebih Lanjut</a>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="section">
        <div class="container">
            <div class="section-title">Mengapa <span>HEPI KOPI</span>?</div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3>Transaksi Cepat</h3>
                    <p>Proses pembayaran dengan antarmuka yang intuitif dan cepat, mendukung konsep Drink & Go tanpa antrean panjang.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Manajemen Stok Real-time</h3>
                    <p>Stok otomatis berkurang saat transaksi. Pantau ketersediaan menu secara akurat dan hindari kehabisan stok.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3>Multi Payment</h3>
                    <p>Dukung pembayaran Tunai, QRIS, dan Transfer Bank. Mudah, aman, dan sesuai preferensi pelanggan.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📄</div>
                    <h3>Laporan Penjualan Otomatis</h3>
                    <p>Rekap penjualan harian, mingguan, atau bulanan dapat diunduh kapan saja. Membantu pemilik memantau bisnis.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3>Kelola Karyawan</h3>
                    <p>Atur akses karyawan (kasir) dan pantau kinerja mereka melalui sistem yang terintegrasi.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Data Reliable</h3>
                    <p>Sistem offline-first, data transaksi tidak hilang meskipun internet terputus. Backup dan restore data mudah.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section id="about" class="section about">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h3>Tentang HEPI KOPI</h3>
                    <p>HEPI KOPI adalah gerai minuman kekinian dengan konsep <strong>Drink & Go</strong> yang menyediakan berbagai pilihan kopi dan non‑kopi dalam kemasan botol atau cup siap saji. Kami memahami bahwa kecepatan layanan dan akurasi stok adalah kunci keberhasilan bisnis.</p>
                    <p>Aplikasi kasir ini dirancang khusus untuk menjawab tantangan tersebut: antrean di jam sibuk, ketidakcocokan stok (stock out), dan rekap penjualan yang memakan waktu. Dengan sistem ini, pemilik toko dapat memantau stok dan penjualan secara real‑time, sementara kasir dapat melayani transaksi dengan cepat dan akurat.</p>
                    <p><strong>Alamat Toko:</strong><br>
                    Jl. Parung Bingung No. 78, Kel. Rangkapan Jaya Baru, Kec. Pancoran Mas, Depok</p>
                </div>
                <div class="about-image">
                    <img src="{{ asset('images/default-product.png') }}" alt="HEPI KOPI">
                </div>
            </div>
        </div>
    </section>

    <!-- Team -->
    <section id="team" class="section">
        <div class="container">
            <div class="section-title">Tim <span>Pengembang</span></div>
            <div class="team-grid">
                <div class="team-card">
                    <img src="{{ asset('images/default-avatar.png') }}" alt="Qolbiyatul" class="team-avatar">
                    <h4>Qolbiyatul Khoirul Hidayah</h4>
                    <p>Frontend Developer</p><small>NIM: 2410501083</small>
                </div>
                <div class="team-card">
                    <img src="{{ asset('images/default-avatar.png') }}" alt="Ghaalii" class="team-avatar">
                    <h4>Ghaalii Putra Anandaa</h4>
                    <p>Backend Developer & Database Engineer</p>
                    <p><small>NIM: 2410501101</small></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <div class="container">
        <div class="cta">
            <h2>Siap Meningkatkan Efisiensi Toko?</h2>
            <p>Login sekarang dan rasakan kemudahan mengelola transaksi, stok, dan laporan dalam satu platform.</p>
            <a href="{{ url('/login') }}" class="btn-cta">Login ke Dashboard</a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="landing-footer">
        <div class="footer-content">
            <div class="footer-col">
                <h4>HEPI KOPI</h4>
                <p>Sistem Kasir Drink & Go</p>
                <p>Jl. Parung Bingung No. 78<br>Depok, Jawa Barat</p>
            </div>
            <div class="footer-col">
                <h4>Kontak</h4>
                <p>Email: hepikopi@example.com</p>
                <p>Telp: (021) 1234-5678</p>
                <p>WhatsApp: 0812-3456-7890</p>
            </div>
            <div class="footer-col">
                <h4>Jam Operasional</h4>
                <p>Senin - Minggu<br>08:00 - 21:00</p>
            </div>
            <div class="footer-col">
                <h4>Ikuti Kami</h4>
                <a href="#">Instagram</a><br>
                <a href="#">Facebook</a>
            </div>
        </div>
        <div class="copyright">
            © 2026 HEPI KOPI. Aplikasi Kasir untuk Tugas Ujian Tengah Semester<br>
            Analisis dan Perancangan Aplikasi Kasir Berbasis Web untuk HEPI KOPI (Drink & Go)
        </div>
    </footer>
</div>
@endsection