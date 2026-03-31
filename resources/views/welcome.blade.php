<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RastekPresence - Sistem Presensi PT Rastek Inovasi Digital</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4F46E5;
            --secondary: #7C3AED;
            --accent: #EC4899;
            --dark: #0f172a;
            --light: #F8FAFC;
            --success: #10B981;
            --warning: #F59E0B;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            background: var(--light);
        }
        
        /* Navbar */
        .navbar-custom {
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 1.25rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .navbar-custom.scrolled {
            padding: 0.75rem 0;
            background: rgba(15, 23, 42, 0.9);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.15);
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }
        
        .company-logo {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            object-fit: contain;
            padding: 4px;
            background: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }
        
        .navbar-brand:hover .company-logo {
            transform: scale(1.05);
        }
        
        .btn-navbar {
            padding: 0.6rem 1.5rem;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            backdrop-filter: blur(5px);
        }
        
        .btn-navbar:hover {
            transform: translateY(-2px);
            background: white;
            color: var(--dark);
        }
        
        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            padding-top: 260px;
            padding-bottom: 60px;
            position: relative;
            background-image: url('{{ asset("images/image.png") }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, rgba(15, 23, 42, 0.85) 0%, rgba(15, 23, 42, 0.7) 100%);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            z-index: 1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            animation: fadeInUp 1s ease-out;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            color: white;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        }
        
        .hero-subtitle {
            font-size: clamp(1rem, 2vw, 1.25rem);
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 2rem;
            font-weight: 300;
            line-height: 1.6;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }
        
        .hero-illustration {
            position: relative;
            z-index: 2;
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .floating-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            margin-bottom: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: fadeInRight 1s ease-out;
        }
        
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .btn-hero {
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 12px;
            border: none;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-hero-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.4);
        }
        
        .btn-hero-primary:hover {
            transform: translateY(-3px);
            background: var(--secondary);
            box-shadow: 0 15px 40px rgba(124, 58, 237, 0.5);
            color: white;
        }
        
        .btn-hero-outline {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px);
        }
        
        .btn-hero-outline:hover {
            background: white;
            color: var(--dark);
            transform: translateY(-3px);
        }

        /* CTA Section */
        .cta-section {
            padding: 6rem 0;
            position: relative;
            overflow: hidden;
            background-image: url('{{ asset("images/image.png") }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(3px);
            z-index: 1;
        }
        
        .cta-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
        }
        
        .cta-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            margin-bottom: 1.5rem;
        }
        
        .cta-description {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }
        
        /* Features Section */
        .features-section {
            padding: 6rem 0;
            background: var(--light);
        }
        
        .section-badge {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.875rem;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .section-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 1rem;
        }
        
        .section-subtitle {
            font-size: 1.25rem;
            color: #64748B;
            margin-bottom: 3rem;
        }
        
        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            height: 100%;
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(79, 70, 229, 0.1);
            border-color: transparent;
        }
        
        .feature-card:hover::before {
            transform: scaleX(1);
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 16px;
            background: rgba(79, 70, 229, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 2rem;
            color: var(--primary);
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.3);
            transform: scale(1.1);
        }
        
        .feature-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 1rem;
        }
        
        .feature-description {
            color: #64748B;
            line-height: 1.7;
        }
        
        /* Stats Section */
        .stats-section {
            background: var(--primary);
            padding: 4rem 0;
            color: white;
        }
        
        .stat-card {
            text-align: center;
            padding: 2rem;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: white;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
        }
        
        /* Footer */
        .footer {
            background: var(--dark);
            color: white;
            padding: 4rem 0 1.5rem;
        }
        
        .footer-brand {
            font-weight: 800;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .footer-description {
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }
        
        .footer-link {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-link:hover {
            color: white;
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 3rem;
            padding-top: 1.5rem;
            text-align: center;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.9rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-section {
                padding-top: 150px;
                padding-bottom: 4rem;
                background-attachment: scroll;
            }
            .hero-title { font-size: 2.2rem; }
            .floating-card { display: none; }
            .btn-hero { width: 100%; justify-content: center; }
            .cta-section { background-attachment: scroll; }
        }
        
        /* Scroll Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease-out;
        }
        
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="{{ asset('images/logo.png') }}" alt="Rastek Logo" class="company-logo" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="company-logo" style="display: none; background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; font-weight: 800; font-size: 1.2rem; align-items: center; justify-content: center;">RT</div>
                <span class="">RastekPresence</span>
            </a>
            <div class="ms-auto">
                @auth
                <a href="{{ route('dashboard') }}" class="btn-navbar">
                    <i class="bi bi-speedometer2"></i>
                    <span class="d-none d-sm-inline">Dashboard</span>
                </a>
                @else
                <a href="{{ route('login') }}" class="btn-navbar">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span class="d-none d-sm-inline">Login Sistem</span>
                </a>
                @endauth
            </div>
        </div>
    </nav>
    
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="hero-title">
                        Sistem Presensi <br>
                        <span style="background: linear-gradient(135deg, #60A5FA, #A78BFA); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Modern & Akurat</span>
                    </h1>
                    <p class="hero-subtitle">
                        Kelola kehadiran pegawai dan peserta magang PT Rastek Inovasi Digital dengan teknologi GPS real-time. 
                        Mudah, cepat, dan terpercaya.
                    </p>
                    <div class="d-flex flex-column flex-md-row gap-3 mb-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-hero btn-hero-primary">
                                <i class="bi bi-speedometer2"></i> Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-hero btn-hero-primary">
                                <i class="bi bi-box-arrow-in-right"></i> Mulai Absen Masuk
                            </a>
                        @endauth
                    </div>
                    
                    @guest
                    <div class="alert" style="background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(255,255,255,0.1); color: rgba(255,255,255,0.8); backdrop-filter: blur(5px);">
                        <i class="bi bi-info-circle text-info me-2"></i>
                        <small>Akses terbatas. Gunakan email perusahaan yang terdaftar untuk masuk.</small>
                    </div>
                    @endguest
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="hero-illustration">
                        <div class="floating-card" style="animation-delay: 0.2s;">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 60px; height: 60px; border-radius: 12px; background: rgba(16, 185, 129, 0.1); display: flex; align-items: center; justify-content: center; color: var(--success); font-size: 1.5rem;">
                                    <i class="bi bi-fingerprint"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: var(--dark); font-size: 1.1rem;">Presensi Terkunci</div>
                                    <div style="color: #64748B; font-size: 0.9rem;">08:00 WIB - Hadir Tepat Waktu</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="floating-card" style="animation-delay: 0.4s;">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 60px; height: 60px; border-radius: 12px; background: rgba(79, 70, 229, 0.1); display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 1.5rem;">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: var(--dark); font-size: 1.1rem;">Verifikasi Geolocation</div>
                                    <div style="color: #64748B; font-size: 0.9rem;">Jarak 15m dari Koordinat Kantor</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-card fade-in">
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Akurat</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card fade-in">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Terpantau</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card fade-in">
                        <div class="stat-number">GPS</div>
                        <div class="stat-label">Real-time API</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card fade-in">
                        <div class="stat-number"><i class="bi bi-cloud-check"></i></div>
                        <div class="stat-label">Cloud Storage</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="features-section">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-badge fade-in">Fitur Unggulan</div>
                <h2 class="section-title fade-in">Sistem Cerdas, Kerja Tuntas</h2>
                <p class="section-subtitle fade-in">Modul dirancang khusus untuk memenuhi standar disiplin perusahaan</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h3 class="feature-title">Geofencing Radius</h3>
                        <p class="feature-description">
                            Validasi lokasi presensi sangat ketat. Mesin absen akan terkunci jika titik GPS perangkat pegawai berada di luar radius kantor yang telah ditetapkan admin.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h3 class="feature-title">Kalkulasi Keterlambatan</h3>
                        <p class="feature-description">
                            Sistem secara otomatis menghitung selisih jam masuk pegawai dengan batas toleransi perusahaan, merangkumnya dalam satuan menit dan jam secara akurat.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-envelope-paper"></i>
                        </div>
                        <h3 class="feature-title">Modul Cuti & Izin</h3>
                        <p class="feature-description">
                            Pegawai dapat mengajukan izin sakit atau keperluan lain dengan menyertakan bukti foto. Admin cukup melakukan validasi (Setuju/Tolak) via Dashboard.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-cup-hot"></i>
                        </div>
                        <h3 class="feature-title">Aktivitas Jeda (Istirahat)</h3>
                        <p class="feature-description">
                            Pantau pegawai yang keluar sebentar di jam kerja (ISOMA, ke bank, dll). Jam kerja akan dipotong/ditangguhkan hingga mereka menekan tombol "Lanjut Kerja".
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-file-earmark-excel"></i>
                        </div>
                        <h3 class="feature-title">Auto Rekapitulasi</h3>
                        <p class="feature-description">
                            Selamat tinggal rekap manual. Di akhir bulan, HRD/Admin hanya perlu 1 klik untuk mengekstrak seluruh data kehadiran, izin, dan alpa ke dalam format MS Excel.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-robot"></i>
                        </div>
                        <h3 class="feature-title">Auto Checkout</h3>
                        <p class="feature-description">
                            Lupa absen pulang? Sistem Cronjob/Scheduler akan secara otomatis menyapu bersih data yang menggantung di tengah malam untuk mencegah error perhitungan keesokan harinya.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title fade-in">Siap Memulai Presensi Digital?</h2>
                <p class="cta-description fade-in">
                    Lakukan absensi dengan cepat, amankan data kehadiran Anda.
                </p>
                <div class="fade-in">
                    @guest
                    <a href="{{ route('login') }}" class="btn-hero btn-hero-primary">
                        <i class="bi bi-box-arrow-in-right"></i> Login Sistem Presensi
                    </a>
                    @else
                    <a href="{{ route('dashboard') }}" class="btn-hero btn-hero-primary">
                        <i class="bi bi-speedometer2"></i> Kembali ke Dashboard
                    </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>
    
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="footer-brand">
                        <img src="{{ asset('images/logo.png') }}" alt="Rastek Logo" style="width: 40px; height: 40px; border-radius: 10px; object-fit: contain; background: white; padding: 4px;" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="company-logo" style="display: none; width: 40px; height: 40px; font-size: 1rem; background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; align-items: center; justify-content: center; border-radius: 10px;">RT</div>
                        <span>RastekPresence</span>
                    </div>
                    <p class="footer-description">
                        Sistem Monitoring Kehadiran Pegawai dan Peserta Magang<br>
                        PT Rastek Inovasi Digital - Solusi presensi berbasis GPS yang akurat dan modern.
                    </p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5 class="fw-bold mb-3 text-white">Akses Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('login') }}" class="footer-link">Login Pegawai</a></li>
                        <li class="mb-2"><a href="#" class="footer-link">Kebijakan Privasi</a></li>
                        <li class="mb-2"><a href="#" class="footer-link">Bantuan teknis</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="fw-bold mb-3 text-white">Kantor Pusat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2 footer-link d-flex">
                            <i class="bi bi-geo-alt me-2 mt-1"></i>
                            <span>Bandung, Jawa Barat, Indonesia</span>
                        </li>
                        <li class="mb-2 footer-link d-flex">
                            <i class="bi bi-envelope me-2 mt-1"></i>
                            <span>hrd@rastekinovasi.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="mb-0">
                    &copy; {{ date('Y') }} PT Rastek Inovasi Digital. All rights reserved. 
                    <span class="mx-2">|</span>
                    Powered by Laravel Framework
                </p>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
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
        
        // Intersection Observer for fade-in animations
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
        
        // Observe all fade-in elements
        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>