<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RS Harapan Sehat - Pelayanan Kesehatan Terpercaya</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #0066cc;
            --secondary-blue: #004d99;
            --light-blue: #e6f3ff;
            --success-green: #28a745;
            --warning-orange: #fd7e14;
            --text-dark: #2c3e50;
            --text-light: #6c757d;
            --white: #ffffff;
            --light-gray: #f8f9fa;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
        }
        
        .navbar {
            background: var(--white) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-blue) !important;
        }
        
        .nav-link {
            font-weight: 500;
            color: var(--text-dark) !important;
            margin: 0 0.5rem;
            transition: color 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--primary-blue) !important;
        }
        
        .btn-appointment {
            background: var(--primary-blue);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            color: var(--white);
            transition: all 0.3s ease;
        }
        
        .btn-appointment:hover {
            background: var(--secondary-blue);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,102,204,0.3);
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--white);
            padding: 120px 0 80px 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="10" cy="10" r="1" fill="white" opacity="0.1"/><circle cx="30" cy="30" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="50" r="1" fill="white" opacity="0.1"/><circle cx="70" cy="70" r="1" fill="white" opacity="0.1"/><circle cx="90" cy="90" r="1" fill="white" opacity="0.1"/></svg>') repeat;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            font-weight: 400;
            margin-bottom: 2rem;
            opacity: 0.95;
            line-height: 1.6;
        }
        
        .emergency-banner {
            background: var(--warning-orange);
            color: var(--white);
            padding: 0.75rem 0;
            text-align: center;
            font-weight: 600;
            position: sticky;
            top: 76px;
            z-index: 1000;
        }
        
        .services-section {
            padding: 80px 0;
            background: var(--white);
        }
        
        .service-card {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            height: 100%;
            border-top: 4px solid var(--primary-blue);
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .service-icon {
            width: 80px;
            height: 80px;
            background: var(--light-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--primary-blue);
        }
        
        .service-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }
        
        .why-choose-section {
            background: var(--light-gray);
            padding: 80px 0;
        }
        
        .feature-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 2rem;
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-blue);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.5rem;
            margin-right: 1.5rem;
            flex-shrink: 0;
        }
        
        .feature-content h4 {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }
        
        .stats-section {
            background: var(--primary-blue);
            color: var(--white);
            padding: 60px 0;
        }
        
        .stat-card {
            text-align: center;
            padding: 1rem;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            color: var(--white);
        }
        
        .stat-label {
            font-size: 1.1rem;
            font-weight: 500;
            opacity: 0.9;
        }
        
        .doctors-section {
            padding: 80px 0;
            background: var(--white);
        }
        
        .doctor-card {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .doctor-card:hover {
            transform: translateY(-5px);
        }
        
        .doctor-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: var(--light-blue);
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--primary-blue);
        }
        
        .cta-section {
            background: linear-gradient(135deg, var(--success-green) 0%, #20c997 100%);
            color: var(--white);
            padding: 80px 0;
            text-align: center;
        }
        
        .footer {
            background: var(--text-dark);
            color: var(--white);
            padding: 50px 0 30px 0;
        }
        
        .footer h5 {
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--white);
        }
        
        .footer ul {
            list-style: none;
            padding: 0;
        }
        
        .footer ul li {
            margin-bottom: 0.5rem;
        }
        
        .footer ul li a {
            color: #adb5bd;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer ul li a:hover {
            color: var(--white);
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }
        
        .section-subtitle {
            font-size: 1.2rem;
            color: var(--text-light);
            margin-bottom: 3rem;
        }
        
        .btn-primary-custom {
            background: var(--primary-blue);
            border: none;
            padding: 1rem 2rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-primary-custom:hover {
            background: var(--secondary-blue);
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#home">
                <i class="fas fa-heartbeat me-2"></i>RS Harapan Sehat
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#doctors">Dokter</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Kontak</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <a href="tel:+622187654321" class="btn btn-appointment me-2">
                        <i class="fas fa-phone me-2"></i>Darurat: (021) 876-54321
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">
                        <i class="fas fa-sign-in-alt me-2"></i>Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i>Daftar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Emergency Banner -->
    <div class="emergency-banner">
        <div class="container">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>LAYANAN DARURAT 24/7</strong> - Hubungi (021) 876-54321 untuk kondisi darurat
        </div>
    </div>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="hero-title">Kesehatan Terbaik untuk Keluarga Anda</h1>
                    <p class="hero-subtitle">RS Harapan Sehat menghadirkan pelayanan kesehatan berkualitas dengan teknologi terdepan dan tenaga medis berpengalaman untuk memberikan perawatan terbaik bagi pasien.</p>
                    <div class="hero-buttons">
                        <a href="#appointment" class="btn btn-light btn-lg me-3">
                            <i class="fas fa-calendar-plus me-2"></i>Buat Janji Temu
                        </a>
                        <a href="#services" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-info-circle me-2"></i>Lihat Layanan
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div style="background: rgba(255,255,255,0.1); border-radius: 20px; padding: 2rem;">
                        <i class="fas fa-hospital" style="font-size: 8rem; opacity: 0.8;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="section-title">Layanan Unggulan Kami</h2>
                    <p class="section-subtitle">Berbagai layanan kesehatan komprehensif dengan standar internasional</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-ambulance"></i>
                        </div>
                        <h3 class="service-title">Unit Gawat Darurat</h3>
                        <p>Pelayanan darurat 24/7 dengan tim medis siaga dan peralatan lengkap untuk menangani kondisi kritis.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3 class="service-title">Kardiologi</h3>
                        <p>Pusat jantung dengan teknologi kateterisasi terkini, operasi jantung, dan rehabilitasi kardiak.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-baby"></i>
                        </div>
                        <h3 class="service-title">Kesehatan Ibu & Anak</h3>
                        <p>Layanan obstetri, ginekologi, dan pediatri dengan fasilitas NICU dan ruang persalinan modern.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-x-ray"></i>
                        </div>
                        <h3 class="service-title">Radiologi</h3>
                        <p>Pencitraan medis lengkap: CT-Scan, MRI, USG 4D, Mammografi dengan teknologi terdepan.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-pills"></i>
                        </div>
                        <h3 class="service-title">Farmasi 24 Jam</h3>
                        <p>Apotek dengan persediaan obat lengkap dan pelayanan konsultasi farmasis berpengalaman.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-microscope"></i>
                        </div>
                        <h3 class="service-title">Laboratorium</h3>
                        <p>Pemeriksaan laboratorium lengkap dengan hasil akurat dan waktu tunggu minimal.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h2 class="section-title">Mengapa Memilih RS Harapan Sehat?</h2>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div class="feature-content">
                            <h4>Akreditasi KARS Paripurna</h4>
                            <p>Rumah sakit kami telah mendapat akreditasi paripurna dari Komisi Akreditasi Rumah Sakit, menjamin standar pelayanan terbaik.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="feature-content">
                            <h4>Tim Medis Berpengalaman</h4>
                            <p>Lebih dari 200 dokter spesialis dan subspesialis dengan pengalaman internasional siap melayani Anda.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <div class="feature-content">
                            <h4>Teknologi Medis Terkini</h4>
                            <p>Peralatan medis berteknologi tinggi dan sistem informasi terintegrasi untuk diagnosis dan perawatan optimal.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div style="background: var(--primary-blue); color: white; padding: 3rem; border-radius: 20px;">
                        <i class="fas fa-hospital-alt" style="font-size: 6rem; margin-bottom: 2rem; opacity: 0.8;"></i>
                        <h3>Melayani Dengan Sepenuh Hati</h3>
                        <p>Komitmen kami adalah memberikan pelayanan kesehatan terbaik dengan pendekatan yang humanis dan profesional.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-number">200+</div>
                        <div class="stat-label">Dokter Spesialis</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-number">15,000+</div>
                        <div class="stat-label">Pasien per Bulan</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-number">400</div>
                        <div class="stat-label">Tempat Tidur</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-number">25</div>
                        <div class="stat-label">Tahun Pengalaman</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Doctors Section -->
    <section id="doctors" class="doctors-section">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="section-title">Tim Dokter Terbaik</h2>
                    <p class="section-subtitle">Dokter spesialis berpengalaman dengan dedikasi tinggi untuk kesehatan Anda</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="doctor-card">
                        <div class="doctor-image">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <h4>dr. Ahmad Sutrisno, Sp.JP</h4>
                        <p class="text-primary fw-bold">Dokter Spesialis Jantung</p>
                        <p>Pengalaman 15+ tahun dalam bidang kardiologi dan intervensi. Lulusan terbaik FK UI.</p>
                        <div class="mt-3">
                            <span class="badge bg-light text-dark me-2">Kardiologi</span>
                            <span class="badge bg-light text-dark">Intervensi</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="doctor-card">
                        <div class="doctor-image">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <h4>dr. Sari Indrawati, Sp.OG</h4>
                        <p class="text-primary fw-bold">Dokter Spesialis Kandungan</p>
                        <p>Ahli dalam persalinan normal dan operasi caesar, dengan pengalaman menangani kehamilan risiko tinggi.</p>
                        <div class="mt-3">
                            <span class="badge bg-light text-dark me-2">Obstetri</span>
                            <span class="badge bg-light text-dark">Ginekologi</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="doctor-card">
                        <div class="doctor-image">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <h4>dr. Budi Santoso, Sp.A</h4>
                        <p class="text-primary fw-bold">Dokter Spesialis Anak</p>
                        <p>Berpengalaman 12+ tahun menangani kesehatan anak dan bayi dengan pendekatan yang ramah.</p>
                        <div class="mt-3">
                            <span class="badge bg-light text-dark me-2">Pediatri</span>
                            <span class="badge bg-light text-dark">NICU</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" id="appointment">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-4 mb-4">Butuh Pelayanan Kesehatan?</h2>
                    <p class="lead mb-4">Jangan tunda kesehatan Anda. Buat janji temu dengan dokter spesialis kami sekarang juga.</p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="tel:+622187654321" class="btn btn-light btn-lg">
                            <i class="fas fa-phone me-2"></i>Hubungi Sekarang
                        </a>
                        <a href="#" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-calendar me-2"></i>Jadwal Online
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5><i class="fas fa-heartbeat me-2"></i>RS Harapan Sehat</h5>
                    <p>Rumah sakit terpercaya dengan pelayanan kesehatan komprehensif dan teknologi medis terdepan untuk keluarga Indonesia.</p>
                    <div class="d-flex">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-youtube fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 mb-4">
                    <h5>Layanan</h5>
                    <ul>
                        <li><a href="#">Rawat Jalan</a></li>
                        <li><a href="#">Rawat Inap</a></li>
                        <li><a href="#">IGD 24 Jam</a></li>
                        <li><a href="#">Medical Check Up</a></li>
                        <li><a href="#">Laboratorium</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5>Kontak</h5>
                    <ul>
                        <li><i class="fas fa-map-marker-alt me-2"></i>Jl. Kesehatan No. 123, Jakarta Selatan</li>
                        <li><i class="fas fa-phone me-2"></i>(021) 876-54321</li>
                        <li><i class="fas fa-envelope me-2"></i>info@rsharapansehat.co.id</li>
                        <li><i class="fas fa-clock me-2"></i>24/7 untuk layanan darurat</li>
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5>Jam Operasional</h5>
                    <ul>
                        <li><strong>Rawat Jalan:</strong><br>Senin-Sabtu: 08:00-20:00</li>
                        <li><strong>IGD:</strong><br>24 Jam Setiap Hari</li>
                        <li><strong>Apotek:</strong><br>24 Jam Setiap Hari</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <p>&copy; 2024 RS Harapan Sehat. Semua hak dilindungi undang-undang.</p>
                    <p class="mb-0">
                        <small>
                            <a href="#" class="text-light me-3">Kebijakan Privasi</a>
                            <a href="#" class="text-light me-3">Syarat & Ketentuan</a>
                            <a href="#" class="text-light">Sitemap</a>
                        </small>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(255, 255, 255, 0.98)';
                navbar.style.backdropFilter = 'blur(10px)';
            } else {
                navbar.style.background = 'rgba(255, 255, 255, 0.95)';
            }
        });

        // Counter animation for stats
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number');
            const speed = 200;

            counters.forEach(counter => {
                const animate = () => {
                    const value = +counter.getAttribute('data-target') || +counter.innerText.replace(/[^0-9]/g, '');
                    const data = +counter.innerText.replace(/[^0-9]/g, '');

                    const time = value / speed;
                    if (data < value) {
                        counter.innerText = Math.ceil(data + time) + (counter.getAttribute('data-suffix') || '+');
                        setTimeout(animate, 1);
                    } else {
                        counter.innerText = value + (counter.getAttribute('data-suffix') || '+');
                    }
                };
                animate();
            });
        }

        // Trigger counter animation when stats section is visible
        const observerOptions = {
            threshold: 0.7
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            observer.observe(statsSection);
        }

        // Emergency banner close functionality
        const emergencyBanner = document.querySelector('.emergency-banner');
        if (emergencyBanner) {
            const closeBtn = document.createElement('button');
            closeBtn.innerHTML = '&times;';
            closeBtn.className = 'btn-close btn-close-white';
            closeBtn.style.cssText = 'position: absolute; right: 20px; top: 50%; transform: translateY(-50%);';
            emergencyBanner.style.position = 'relative';
            emergencyBanner.appendChild(closeBtn);
            
            closeBtn.addEventListener('click', () => {
                emergencyBanner.style.display = 'none';
                document.body.style.paddingTop = '76px';
            });
        }

        // Set initial padding for fixed navbar
        document.body.style.paddingTop = emergencyBanner ? '152px' : '76px';
    </script>
</body>
</html>