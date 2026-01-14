<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RastekPresence - Sistem Presensi PT Rastek Inovasi Digital</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4F46E5;
            --secondary: #7C3AED;
            --accent: #EC4899;
            --dark: #1E293B;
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
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 1.25rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .navbar-custom.scrolled {
            padding: 0.75rem 0;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }
        
        .navbar-brand:hover {
            opacity: 0.8;
        }
        
        .company-logo {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            object-fit: contain;
            padding: 4px;
            background: white;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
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
            border: none;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
        }
        
        .btn-navbar:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
            color: white;
        }
        
        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            padding-top: 120px;
            padding-bottom: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            animation: pulse 8s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            animation: fadeInUp 1s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            color: white;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
        
        .hero-subtitle {
            font-size: clamp(1rem, 2vw, 1.25rem);
            color: rgba(255, 255, 255, 0.95);
            margin-bottom: 2rem;
            font-weight: 300;
            line-height: 1.6;
        }
        
        .hero-illustration {
            position: relative;
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .floating-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            margin-bottom: 1rem;
            animation: fadeInRight 1s ease-out;
        }
        
        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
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
            background: white;
            color: var(--primary);
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.3);
        }
        
        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255, 255, 255, 0.4);
            color: var(--primary);
        }
        
        .btn-hero-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .btn-hero-outline:hover {
            background: white;
            color: var(--primary);
            transform: translateY(-3px);
        }
        
        /* Features Section */
        .features-section {
            padding: 6rem 0;
            background: var(--light);
        }
        
        .section-badge {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 50px;
            font-weight: 600;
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
            border: 2px solid transparent;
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
            box-shadow: 0 20px 50px rgba(79, 70, 229, 0.15);
            border-color: var(--primary);
        }
        
        .feature-card:hover::before {
            transform: scaleX(1);
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 2rem;
            color: white;
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.3);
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
        
        /* How It Works Section */
        .how-it-works {
            padding: 6rem 0;
            background: white;
            position: relative;
        }
        
        .step-card {
            text-align: center;
            position: relative;
            padding: 2rem;
        }
        
        .step-number {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            font-size: 2rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.3);
            position: relative;
        }
        
        .step-number::after {
            content: '';
            position: absolute;
            width: 120%;
            height: 120%;
            border-radius: 50%;
            border: 2px dashed var(--primary);
            opacity: 0.3;
            animation: rotate 10s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .step-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 1rem;
        }
        
        .step-description {
            color: #64748B;
            line-height: 1.7;
        }
        
        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, var(--dark), #334155);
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
            background: linear-gradient(135deg, #60A5FA, #A78BFA);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
        }
        
        /* CTA Section */
        .cta-section {
            padding: 6rem 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveBackground 20s linear infinite;
        }
        
        @keyframes moveBackground {
            from { transform: translate(0, 0); }
            to { transform: translate(50px, 50px); }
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
        
        /* Footer */
        .footer {
            background: var(--dark);
            color: white;
            padding: 3rem 0 1.5rem;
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
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }
        
        .footer-link {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-link:hover {
            color: white;
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 2rem;
            padding-top: 1.5rem;
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar-custom {
                padding: 1rem 0;
            }
            
            .navbar-custom.scrolled {
                padding: 0.75rem 0;
            }
            
            .company-logo {
                width: 40px;
                height: 40px;
            }
            
            .navbar-brand {
                font-size: 1.25rem;
            }
            
            .btn-navbar {
                padding: 0.5rem 1.25rem;
                font-size: 0.875rem;
            }
            
            .hero-section {
                padding-top: 100px;
                min-height: auto;
                padding-bottom: 4rem;
            }
            
            .hero-title {
                font-size: 2rem;
                margin-top: 1rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }
            
            .floating-card {
                display: none;
            }
            
            .features-section,
            .how-it-works,
            .cta-section {
                padding: 3rem 0;
            }
            
            .feature-card {
                padding: 2rem;
            }
            
            .btn-hero {
                width: 100%;
                justify-content: center;
            }
            
            .stats-section {
                padding: 2rem 0;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .section-title {
                font-size: 1.75rem;
            }
            
            .section-subtitle {
                font-size: 1rem;
            }
        }
        
        /* Extra Small Devices */
        @media (max-width: 576px) {
            .navbar-custom {
                padding: 0.875rem 0;
            }
            
            .container {
                padding-left: 1rem;
                padding-right: 1rem;
            }
            
            .hero-title {
                font-size: 1.75rem;
            }
            
            .btn-hero {
                padding: 0.875rem 2rem;
                font-size: 1rem;
            }
            
            .feature-icon {
                width: 60px;
                height: 60px;
                font-size: 1.75rem;
            }
            
            .feature-title {
                font-size: 1.25rem;
            }
            
            .step-number {
                width: 70px;
                height: 70px;
                font-size: 1.75rem;
            }
            
            .step-title {
                font-size: 1.25rem;
            }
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
    <!-- Navbar -->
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
                    <span class="d-none d-sm-inline">Login</span>
                </a>
                @endauth
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="hero-title">
                        Sistem Presensi <br>
                        <span style="background: linear-gradient(135deg, #FCD34D, #F59E0B); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Modern & Akurat</span>
                    </h1>
                    <p class="hero-subtitle">
                        Kelola kehadiran pegawai dan peserta magang PT Rastek Inovasi Digital dengan teknologi GPS real-time. 
                        <strong>Mudah, cepat, dan terpercaya.</strong>
                    </p>
                    <div class="d-flex flex-column flex-md-row gap-3 mb-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-hero btn-hero-primary">
                                <i class="bi bi-speedometer2"></i> Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-hero btn-hero-primary">
                                <i class="bi bi-box-arrow-in-right"></i> Login Sekarang
                            </a>
                        @endauth
                    </div>
                    
                    @guest
                    <div class="alert" style="background: rgba(255, 255, 255, 0.2); border: none; color: white;">
                        <i class="bi bi-info-circle me-2"></i>
                        <small>Akun dibuat oleh Administrator untuk pegawai dan peserta magang terdaftar</small>
                    </div>
                    @endguest
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="hero-illustration">
                        <div class="floating-card" style="animation-delay: 0.2s;">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 60px; height: 60px; border-radius: 12px; background: linear-gradient(135deg, var(--success), #059669); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: var(--dark); font-size: 1.1rem;">Presensi Masuk</div>
                                    <div style="color: #64748B; font-size: 0.9rem;">08:00 WIB - Tepat Waktu</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="floating-card" style="animation-delay: 0.4s;">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 60px; height: 60px; border-radius: 12px; background: linear-gradient(135deg, var(--primary), var(--secondary)); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: var(--dark); font-size: 1.1rem;">Lokasi Terverifikasi</div>
                                    <div style="color: #64748B; font-size: 0.9rem;">Radius 100m dari kantor</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="floating-card" style="animation-delay: 0.6s;">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 60px; height: 60px; border-radius: 12px; background: linear-gradient(135deg, var(--accent), #DB2777); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                                    <i class="bi bi-graph-up"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: var(--dark); font-size: 1.1rem;">Rekap Otomatis</div>
                                    <div style="color: #64748B; font-size: 0.9rem;">Export Excel dalam 1 klik</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Stats Section -->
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
                        <div class="stat-label">Tersedia</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card fade-in">
                        <div class="stat-number">GPS</div>
                        <div class="stat-label">Real-time</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card fade-in">
                        <div class="stat-number">∞</div>
                        <div class="stat-label">Data Tersimpan</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-badge fade-in">Fitur Unggulan</div>
                <h2 class="section-title fade-in">Solusi Lengkap untuk Presensi Modern</h2>
                <p class="section-subtitle fade-in">Teknologi terkini untuk efisiensi maksimal</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h3 class="feature-title">Presensi Berbasis GPS</h3>
                        <p class="feature-description">
                            Validasi lokasi real-time dengan radius yang dapat disesuaikan. 
                            Pastikan pegawai berada di lokasi kantor saat melakukan presensi.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h3 class="feature-title">Real-time Monitoring</h3>
                        <p class="feature-description">
                            Pantau kehadiran tim secara langsung dengan dashboard interaktif. 
                            Lihat siapa yang hadir, terlambat, atau sedang izin.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <h3 class="feature-title">Manajemen Izin</h3>
                        <p class="feature-description">
                            Pengajuan izin lengkap dengan foto bukti. 
                            Admin dapat menyetujui atau menolak dengan mudah dan cepat.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-list-check"></i>
                        </div>
                        <h3 class="feature-title">Log Aktivitas Lengkap</h3>
                        <p class="feature-description">
                            Catat semua aktivitas: masuk, keluar, izin keluar sebentar, 
                            hingga kembali masuk dengan timestamp akurat.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-file-earmark-excel"></i>
                        </div>
                        <h3 class="feature-title">Export ke Excel</h3>
                        <p class="feature-description">
                            Download rekap presensi dalam format Excel untuk keperluan 
                            laporan dan dokumentasi perusahaan.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-phone"></i>
                        </div>
                        <h3 class="feature-title">Responsive Design</h3>
                        <p class="feature-description">
                            Akses dari desktop, tablet, atau smartphone. 
                            Tampilan otomatis menyesuaikan dengan perangkat Anda.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-badge fade-in">Cara Kerja</div>
                <h2 class="section-title fade-in">Mudah dan Praktis dalam 3 Langkah</h2>
                <p class="section-subtitle fade-in">Mulai presensi dalam hitungan detik</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-card fade-in">
                        <div class="step-number">1</div>
                        <h3 class="step-title">Login ke Sistem</h3>
                        <p class="step-description">
                            Masuk menggunakan akun yang telah dibuat oleh Administrator. 
                            Pastikan GPS pada perangkat Anda aktif dan izinkan akses lokasi.
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="step-card fade-in">
                        <div class="step-number">2</div>
                        <h3 class="step-title">Lakukan Presensi</h3>
                        <p class="step-description">
                            Klik tombol presensi masuk saat tiba di kantor. 
                            Sistem akan otomatis memvalidasi lokasi Anda dengan radius yang telah ditentukan.
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="step-card fade-in">
                        <div class="step-number">3</div>
                        <h3 class="step-title">Monitor & Rekap</h3>
                        <p class="step-description">
                            Lihat riwayat presensi Anda, ajukan izin jika diperlukan, 
                            dan download rekap kehadiran untuk keperluan laporan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title fade-in">Siap Memulai Presensi Digital?</h2>
                <p class="cta-description fade-in">
                    Bergabunglah dengan sistem presensi modern PT Rastek Inovasi Digital
                </p>
                <div class="fade-in">
                    @guest
                    <a href="{{ route('login') }}" class="btn-hero btn-hero-primary">
                        <i class="bi bi-box-arrow-in-right"></i> Login Sekarang
                    </a>
                    @else
                    <a href="{{ route('dashboard') }}" class="btn-hero btn-hero-primary">
                        <i class="bi bi-speedometer2"></i> Buka Dashboard
                    </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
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
                    <div class="d-flex gap-3">
                        <a href="#" class="footer-link"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="footer-link"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="footer-link"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="footer-link"><i class="bi bi-envelope"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5 class="fw-bold mb-3">Tautan Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="footer-link">Tentang Kami</a></li>
                        <li class="mb-2"><a href="#" class="footer-link">Fitur</a></li>
                        <li class="mb-2"><a href="#" class="footer-link">Cara Kerja</a></li>
                        <li class="mb-2"><a href="#" class="footer-link">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="fw-bold mb-3">Kontak</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2 footer-link">
                            <i class="bi bi-geo-alt me-2"></i>
                            Bandung, Indonesia
                        </li>
                        <li class="mb-2 footer-link">
                            <i class="bi bi-envelope me-2"></i>
                            info@rastek.com
                        </li>
                        <li class="mb-2 footer-link">
                            <i class="bi bi-phone me-2"></i>
                            +62 858 8550 0132
                        </li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="mb-0">
                    &copy; {{ date('Y') }} PT Rastek Inovasi Digital. All rights reserved. 
                    <span class="mx-2">|</span>
                    Built with Laravel {{ app()->version() }}
                </p>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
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