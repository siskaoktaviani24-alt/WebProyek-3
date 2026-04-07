<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GrosPoint - Kasir & Manajemen Stok AI | Prediksi Stok Habis</title>
    
    <!-- Bootstrap 5 + Icons + Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f0f4f8;
        }

        /* Navbar */
        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            background: linear-gradient(135deg, #1a4a7a, #2c6e9e);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Tombol Download */
        .btn-download {
            background: #1a4a7a;
            color: white;
            border-radius: 40px;
            padding: 10px 28px;
            font-weight: 700;
            transition: all 0.2s;
            border: none;
        }

        .btn-download:hover {
            background: #0e3a5e;
            transform: translateY(-2px);
            color: white;
        }

        /* Badge AI */
        .badge-ai {
            background: #e3f0fa;
            color: #1a6a9e;
            border-radius: 50px;
            padding: 6px 16px;
            font-weight: 700;
            font-size: 0.85rem;
            display: inline-block;
        }

        /* Card Fitur */
        .feature-card {
            background: white;
            border-radius: 24px;
            padding: 28px 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: 0.2s;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(26,74,122,0.1);
        }

        .icon-circle {
            width: 56px;
            height: 56px;
            background: #e3f0fa;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #1a6a9e;
            margin-bottom: 20px;
        }

        /* Banner AI */
        .ai-prediction-banner {
            background: linear-gradient(120deg, #1a4a7a 0%, #2c6e9e 100%);
            border-radius: 28px;
            color: white;
            padding: 35px 30px;
        }

        /* Preview Screenshot */
        .screenshot-mini {
            background: white;
            border-radius: 20px;
            padding: 16px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: 0.2s;
            height: 100%;
        }

        .screenshot-mini:hover {
            transform: translateY(-3px);
        }

        /* Footer */
        .footer {
            background: #0a2a44;
            color: #cbd5e6;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: #1a4a7a;
        }

        /* Rating Stars */
        .rating-stars i {
            color: #ffc107;
            font-size: 1rem;
        }

        .rating-large i {
            font-size: 1.5rem;
        }

        /* Testimonial Card */
        .testimonial-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            height: 100%;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: #e3f0fa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1a4a7a;
            font-weight: bold;
        }

        /* Rating Bar */
        .rating-bar {
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
        }
        .rating-fill {
            height: 100%;
            background: #ffc107;
            border-radius: 3px;
        }

        /* Tombol Outline */
        .btn-outline-primary-custom {
            border: 2px solid #1a4a7a;
            background: transparent;
            color: #1a4a7a;
            border-radius: 40px;
            padding: 8px 24px;
            font-weight: 600;
            transition: 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-outline-primary-custom:hover {
            background: #1a4a7a;
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .stat-number {
                font-size: 1.5rem;
            }
            .hero-section {
                text-align: center;
            }
            .ai-prediction-banner {
                text-align: center;
            }
        }
    </style>
</head>
<body>

<!-- ==================== NAVBAR ==================== -->
<nav class="navbar navbar-expand-lg bg-white sticky-top py-2 shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#">GrosPoint</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto gap-2">
                <li class="nav-item"><a class="nav-link fw-semibold" href="#home">Beranda</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="#fitur">Fitur</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="#rating">Rating</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="#demo">Preview</a></li>
            </ul>
            <a href="#download" class="btn btn-download"><i class="fas fa-download me-2"></i> Download</a>
        </div>
    </div>
</nav>

<!-- ==================== HERO SECTION ==================== -->
<section id="home" class="py-3">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <span class="badge-ai mb-3"><i class="fas fa-microchip me-1"></i> AI-Powered Prediction</span>
                <h1 class="display-4 fw-bold mb-3" style="color: #1a3a5a;">Kasir Cerdas + <br>Prediksi Stok Habis <span style="color: #2c6e9e;">Berbasis AI</span></h1>
                <p class="lead text-secondary mb-4">GrosPoint adalah aplikasi mobile untuk sistem kasir, manajemen stok, dan prediksi kapan stok akan habis menggunakan teknologi AI.</p>
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="#download" class="btn btn-download px-4"><i class="fab fa-android me-2"></i> Download APK</a>
                    <a href="#fitur" class="btn btn-outline-primary-custom"><i class="fas fa-chart-line me-2"></i> Lihat Fitur</a>
                </div>
                <div class="row mt-4">
                    <div class="col-4"><div class="stat-number">98%</div><small class="text-muted">Akurasi</small></div>
                    <div class="col-4"><div class="stat-number">10rb+</div><small class="text-muted">Pengguna</small></div>
                    <div class="col-4"><div class="stat-number">24/7</div><small class="text-muted">Monitoring</small></div>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <img src="{{ asset('images/logo2.png') }}" alt=" Logo GrosPoint">
            </div>
        </div>
    </div>
</section>

<!-- ==================== FITUR SECTION ==================== -->
<section id="fitur" class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-ai"><i class="fas fa-brain me-1"></i> Fitur Unggulan</span>
            <h2 class="fw-bold mt-3" style="color: #1a4a7a;">Manajemen Toko Masa Depan</h2>
            <p class="text-secondary mx-auto" style="max-width: 600px;">Prediksi stok habis, kasir mobile, dan laporan realtime dalam satu aplikasi.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-circle"><i class="fas fa-chart-line"></i></div>
                    <h5 class="fw-bold">Prediksi Stok Habis (AI)</h5>
                    <p class="text-secondary">Algoritma AI menganalisis pola penjualan dan memberi notifikasi sebelum stok habis.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-circle"><i class="fas fa-cash-register"></i></div>
                    <h5 class="fw-bold">Sistem Kasir Mobile</h5>
                    <p class="text-secondary">Transaksi cepat, dukung tunai & QRIS, struk digital, histori lengkap.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-circle"><i class="fas fa-boxes"></i></div>
                    <h5 class="fw-bold">Manajemen Stok Real-Time</h5>
                    <p class="text-secondary">Kontrol stok barang, update otomatis saat transaksi, notifikasi stok menipis.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-circle"><i class="fas fa-file-alt"></i></div>
                    <h5 class="fw-bold">Laporan Penjualan</h5>
                    <p class="text-secondary">Lihat laporan harian, mingguan, bulanan. Grafik performa toko.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-circle"><i class="fas fa-chart-simple"></i></div>
                    <h5 class="fw-bold">Dashboard Prediktif</h5>
                    <p class="text-secondary">Tampilan stok menipis dan prediksi tanggal habis untuk restock.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-circle"><i class="fas fa-users"></i></div>
                    <h5 class="fw-bold">Multi Peran & Profil</h5>
                    <p class="text-secondary">Kelola profil toko, cocok untuk pemilik dan kasir.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== RATING & TESTIMONIAL SECTION ==================== -->
<section id="rating" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-ai"><i class="fas fa-star me-1"></i> Rating & Ulasan</span>
            <h2 class="fw-bold mt-3" style="color: #1a4a7a;">Apa Kata Pengguna?</h2>
            <p class="text-secondary">Lebih dari 10.000 pengguna mempercayai GrosPoint</p>
        </div>

        <div class="row g-4">
            <!-- Ringkasan Rating -->
            <div class="col-md-5">
                <div class="testimonial-card text-center">
                    <div class="rating-large mb-2">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                    </div>
                    <h1 class="display-2 fw-bold" style="color: #1a4a7a;">4.8</h1>
                    <p class="text-muted">Dari 12.847 ulasan</p>
                    <hr>
                    <div class="text-start">
                        <div class="d-flex align-items-center mb-2"><span class="me-2" style="width: 35px;">5 ★</span><div class="rating-bar flex-grow-1"><div class="rating-fill" style="width: 78%;"></div></div><span class="ms-2 small">78%</span></div>
                        <div class="d-flex align-items-center mb-2"><span class="me-2" style="width: 35px;">4 ★</span><div class="rating-bar flex-grow-1"><div class="rating-fill" style="width: 15%;"></div></div><span class="ms-2 small">15%</span></div>
                        <div class="d-flex align-items-center mb-2"><span class="me-2" style="width: 35px;">3 ★</span><div class="rating-bar flex-grow-1"><div class="rating-fill" style="width: 4%;"></div></div><span class="ms-2 small">4%</span></div>
                        <div class="d-flex align-items-center mb-2"><span class="me-2" style="width: 35px;">2 ★</span><div class="rating-bar flex-grow-1"><div class="rating-fill" style="width: 2%;"></div></div><span class="ms-2 small">2%</span></div>
                        <div class="d-flex align-items-center"><span class="me-2" style="width: 35px;">1 ★</span><div class="rating-bar flex-grow-1"><div class="rating-fill" style="width: 1%;"></div></div><span class="ms-2 small">1%</span></div>
                    </div>
                </div>
            </div>

            <!-- Testimonial -->
            <div class="col-md-7">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="testimonial-card">
                            <div class="d-flex gap-3 mb-3">
                                <div class="user-avatar"><i class="fas fa-user"></i></div>
                                <div><h6 class="fw-bold mb-0">Andi Wijaya</h6><div class="rating-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div></div>
                            </div>
                            <p class="text-secondary small">"Fitur prediksi stok habis sangat membantu. Sekarang tidak pernah kehabisan barang dagangan!"</p>
                            <small class="text-muted">Pemilik Toko Sembako</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="testimonial-card">
                            <div class="d-flex gap-3 mb-3">
                                <div class="user-avatar"><i class="fas fa-user"></i></div>
                                <div><h6 class="fw-bold mb-0">Siti Nurhaliza</h6><div class="rating-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div></div>
                            </div>
                            <p class="text-secondary small">"Kasir mobile mudah digunakan, transaksi jadi lebih cepat. Laporan realtime sangat membantu!"</p>
                            <small class="text-muted">Owner Grosir Bahagia</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="testimonial-card">
                            <div class="d-flex gap-3 mb-3">
                                <div class="user-avatar"><i class="fas fa-user"></i></div>
                                <div><h6 class="fw-bold mb-0">Budi Santoso</h6><div class="rating-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div></div>
                            </div>
                            <p class="text-secondary small">"AI prediksi stok akurat! Saya bisa restock sebelum barang habis. Sangat efisien."</p>
                            <small class="text-muted">Manajer Toko Berkah</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="testimonial-card">
                            <div class="d-flex gap-3 mb-3">
                                <div class="user-avatar"><i class="fas fa-user"></i></div>
                                <div><h6 class="fw-bold mb-0">Rina Febriani</h6><div class="rating-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div></div>
                            </div>
                            <p class="text-secondary small">"Desain sederhana, fitur lengkap. Laporan transaksi harian membantu rekap penjualan."</p>
                            <small class="text-muted">Pemilik Warung Makan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== AI BANNER ==================== -->
<section class="container my-5">
    <div class="ai-prediction-banner">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <i class="fas fa-robot fa-2x mb-2"></i>
                <h3 class="fw-bold">Fitur Prediksi Stok Habis (AI)</h3>
                <p class="mb-0 opacity-90">Sistem akan memberi tahu <strong>"Beras Premium diprediksi habis dalam 3 hari"</strong> sehingga Anda bisa restock tepat waktu.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="#download" class="btn btn-outline-light rounded-pill px-4"><i class="fab fa-google-play me-2"></i>Coba Sekarang</a>
            </div>
        </div>
    </div>
</section>

<!-- ==================== PREVIEW APLIKASI ==================== -->
<section id="demo" class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-ai"><i class="fas fa-mobile-alt"></i> Preview</span>
            <h2 class="fw-bold mt-3" style="color: #1a4a7a;">Tampilan Aplikasi</h2>
            <p class="text-secondary">Kasir, Manajemen Stok, dan Prediksi AI dalam genggaman</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="screenshot-mini text-center">
                    <i class="fas fa-cart-shopping fa-2x" style="color: #2c6e9e; margin-bottom: 12px;"></i>
                    <h5 class="fw-bold">Halaman Kasir</h5>
                    <img src="https://placehold.co/350x250/eef3f8/2c6e9e?text=Kasir" class="img-fluid rounded-3 mt-2" alt="Kasir">
                </div>
            </div>
            <div class="col-md-4">
                <div class="screenshot-mini text-center">
                    <i class="fas fa-chart-pie fa-2x" style="color: #2c6e9e; margin-bottom: 12px;"></i>
                    <h5 class="fw-bold">Laporan & Prediksi</h5>
                    <img src="https://placehold.co/350x250/eef3f8/2c6e9e?text=Laporan" class="img-fluid rounded-3 mt-2" alt="Laporan">
                </div>
            </div>
            <div class="col-md-4">
                <div class="screenshot-mini text-center">
                    <i class="fas fa-box-open fa-2x" style="color: #2c6e9e; margin-bottom: 12px;"></i>
                    <h5 class="fw-bold">Manajemen Stok</h5>
                    <img src="https://placehold.co/350x250/eef3f8/2c6e9e?text=Manajemen+Stok" class="img-fluid rounded-3 mt-2" alt="Stok">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- <!-- ==================== DOWNLOAD SECTION ==================== -->
<section id="download" class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-4">
                        <h3 class="fw-bold" style="color: #1a4a7a;">📱 Download GrosPoint</h3>
                        <p>Mulai kelola toko dengan sistem kasir + prediksi AI.</p>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="rating-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
                            <span class="fw-bold">4.8</span><span class="text-muted">(12.847 ulasan)</span>
                        </div>
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <form action="{{ route('download.request') }}" method="POST">
                            @csrf
                            <div class="mb-3"><input type="email" class="form-control rounded-pill" placeholder="Email Anda" name="email" required></div>
                            <div class="mb-3"><input type="text" class="form-control rounded-pill" placeholder="No WhatsApp (opsional)" name="phone"></div>
                            <button type="submit" class="btn btn-download w-100"><i class="fab fa-android me-2"></i> Kirim Link Download</button>
                        </form>
                        <div class="mt-3 text-center">
                            <a href="#" class="btn btn-outline-primary-custom" id="directDownloadBtn"><i class="fas fa-download me-2"></i> Download APK Langsung</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold" style="color: #1a4a7a;">🧾 Profil Usaha (Demo)</h5>
                        <form>
                            <div class="mb-3"><label class="form-label fw-semibold">Nama Toko</label><input type="text" class="form-control rounded-3" value="Toko Sembako Makmur"></div>
                            <div class="mb-3"><label class="form-label fw-semibold">Nama Pemilik</label><input type="text" class="form-control rounded-3" value="Budi Santoso"></div>
                            <div class="mb-3"><label class="form-label fw-semibold">Jenis Usaha</label><select class="form-select rounded-3"><option>Grosir Sembako</option><option>Toko Kelontong</option></select></div>
                            <div class="mb-3"><label class="form-label fw-semibold">No HP</label><input type="tel" class="form-control rounded-3" value="08123456789"></div>
                            <button class="btn w-100 rounded-pill py-2" style="background: #1a4a7a; color: white;" type="button"><i class="fas fa-save me-2"></i> Simpan Profil</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> --}}

<!-- ==================== FOOTER ==================== -->
<footer class="footer pt-5 pb-4 ">
    <div class="container">
        <div class="row">
            <div class="col-md-5 mb-4">
                <h4 class="fw-bold text-white">GrosPoint</h4>
                <p class="text-white-50">Solusi kasir dan manajemen stok dengan AI untuk UMKM Indonesia.</p>
                <div class="d-flex gap-3"><a href="#" class="text-white-50"><i class="fab fa-instagram fa-lg"></i></a><a href="#" class="text-white-50"><i class="fab fa-facebook fa-lg"></i></a><a href="#" class="text-white-50"><i class="fab fa-whatsapp fa-lg"></i></a></div>
            </div>
            <div class="col-md-3 mb-4">
                <h6 class="fw-bold text-white">Fitur</h6>
                <ul class="list-unstyled"><li><a href="#" class="text-white-50 text-decoration-none">AI Prediksi Stok</a></li><li><a href="#" class="text-white-50 text-decoration-none">Sistem Kasir</a></li><li><a href="#" class="text-white-50 text-decoration-none">Manajemen Stok</a></li></ul>
            </div>
            <div class="col-md-4 mb-4">
                <h6 class="fw-bold text-white">Download</h6>
                <div class="d-flex gap-2 mt-2"><a href="#" class="btn btn-light text-dark rounded-pill px-3" id="footerDownloadBtn"><i class="fab fa-google-play me-1"></i> Google Play</a><a href="#" class="btn btn-outline-light rounded-pill px-3" id="footerApkBtn"><i class="fas fa-mobile-alt me-1"></i> APK</a></div>
            </div>
        </div>
        <hr class="opacity-25">
        <div class="text-center text-white-50 small">&copy; 2026 GrosPoint - All rights reserved.</div>
    </div>
</footer>

<script>
    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if(href === "#" || href === "") return;
            const target = document.querySelector(href);
            if(target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
    
    // Download handler
    const downloadHandler = () => alert("🚀 Demo Download: File APK GrosPoint akan segera tersedia.");
    document.getElementById('directDownloadBtn')?.addEventListener('click', downloadHandler);
    document.getElementById('footerDownloadBtn')?.addEventListener('click', downloadHandler);
    document.getElementById('footerApkBtn')?.addEventListener('click', downloadHandler);
</script>

</body>
</html>