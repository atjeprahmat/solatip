<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f766e">
    <title>{{ \App\Support\StoreSettings::name() }} - Solusi POS Terpadu</title>
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="landing-body">
<nav class="landing-nav navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('landing') }}">SOLATIP</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="landingNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                <li class="nav-item"><a class="nav-link" href="#bisnis">Solusi Bisnis</a></li>
                <li class="nav-item"><a class="nav-link" href="#hardware">Hardware</a></li>
                <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
            </ul>
            <div class="d-flex gap-2">
                <a class="btn btn-outline-teal" href="{{ route('login') }}">Login</a>
                <a class="btn btn-teal" href="{{ route('login') }}">Coba Demo</a>
            </div>
        </div>
    </div>
</nav>

<header class="landing-hero">
    <div class="hero-media" aria-hidden="true">
        <div class="hero-backoffice">
            <div class="hero-topbar">
                <span></span><span></span><span></span>
            </div>
            <div class="hero-screen">
                <div class="hero-sidebar"></div>
                <div class="hero-dashboard">
                    <div class="hero-stat hero-stat-wide">
                        <small>Penjualan Hari Ini</small>
                        <strong>Rp 8.450.000</strong>
                    </div>
                    <div class="hero-stat">
                        <small>Transaksi</small>
                        <strong>128</strong>
                    </div>
                    <div class="hero-chart">
                        <span style="height: 44%"></span>
                        <span style="height: 66%"></span>
                        <span style="height: 52%"></span>
                        <span style="height: 78%"></span>
                        <span style="height: 60%"></span>
                        <span style="height: 88%"></span>
                    </div>
                    <div class="hero-list">
                        <div><span>Air Mineral 600ml</span><b>42</b></div>
                        <div><span>Roti Cokelat</span><b>31</b></div>
                        <div><span>Teh Botol</span><b>24</b></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container hero-copy">
        <div class="hero-copy-inner">
            <p class="landing-eyebrow">Solusi POS Terpadu untuk UMKM Indonesia</p>
            <h1>SOLATIP</h1>
            <p>Kelola kasir, stok, barcode, laporan penjualan, dan cetak struk termal dari satu sistem yang sederhana untuk toko, cafe, restoran, dan retail.</p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-teal btn-lg" href="{{ route('login') }}">Masuk ke Demo</a>
                <a class="btn btn-light btn-lg" href="#fitur">Lihat Fitur</a>
            </div>
        </div>
    </div>
</header>

<main>
    <section class="landing-section" id="fitur">
        <div class="container">
            <div class="section-heading">
                <span>Operasional Lebih Rapi</span>
                <h2>Satu aplikasi untuk kebutuhan kasir harian</h2>
            </div>
            <div class="feature-grid">
                <article class="feature-card">
                    <strong>Point of Sale</strong>
                    <p>Input transaksi cepat, hitung kembalian otomatis, dan simpan riwayat penjualan.</p>
                </article>
                <article class="feature-card">
                    <strong>Barcode</strong>
                    <p>Dukung scanner barcode keyboard-wedge dan cetak label barcode produk.</p>
                </article>
                <article class="feature-card">
                    <strong>Stok Barang</strong>
                    <p>Stok berkurang otomatis setelah checkout dan produk menipis mudah dipantau.</p>
                </article>
                <article class="feature-card">
                    <strong>Thermal Print</strong>
                    <p>Struk 72mm siap cetak melalui browser untuk printer termal kasir.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="landing-band" id="bisnis">
        <div class="container">
            <div class="section-heading">
                <span>Fleksibel untuk banyak usaha</span>
                <h2>Cocok untuk toko yang butuh sistem praktis</h2>
            </div>
            <div class="business-row">
                <div>Retail</div>
                <div>Kedai Kopi</div>
                <div>Restoran</div>
                <div>Minimarket</div>
                <div>Barbershop</div>
            </div>
        </div>
    </section>

    <section class="landing-section" id="hardware">
        <div class="container hardware-grid">
            <div>
                <span class="landing-eyebrow">Siap untuk perangkat kasir</span>
                <h2>Barcode scanner dan printer termal bisa langsung masuk alur kerja</h2>
                <p>Scanner mengisi kolom barcode seperti keyboard biasa, sementara struk transaksi dicetak dari halaman receipt. Sederhana, stabil, dan cocok untuk setup Laragon lokal.</p>
            </div>
            <div class="hardware-list">
                <div><strong>Scanner Barcode</strong><span>Scan produk saat transaksi</span></div>
                <div><strong>Printer Termal</strong><span>Cetak struk 72mm</span></div>
                <div><strong>Browser PWA</strong><span>Bisa dipasang ke desktop</span></div>
            </div>
        </div>
    </section>

    <section class="landing-metrics">
        <div class="container metric-row">
            <div><strong>2</strong><span>Role sederhana</span></div>
            <div><strong>72mm</strong><span>Format struk</span></div>
            <div><strong>PWA</strong><span>Siap install</span></div>
            <div><strong>MySQL</strong><span>Data lokal stabil</span></div>
        </div>
    </section>

    <section class="landing-section" id="faq">
        <div class="container">
            <div class="section-heading">
                <span>Pertanyaan umum</span>
                <h2>Mulai dari demo yang sudah tersedia</h2>
            </div>
            <div class="faq-list">
                <details open>
                    <summary>Apa akun demo yang bisa dipakai?</summary>
                    <p>Admin: admin@solatip.test / password. Kasir: kasir@solatip.test / password.</p>
                </details>
                <details>
                    <summary>Apakah kasir bisa akses menu admin?</summary>
                    <p>Tidak. Route admin dilindungi middleware role dan hanya role admin yang boleh masuk.</p>
                </details>
                <details>
                    <summary>Apakah sudah cocok untuk Laragon?</summary>
                    <p>Ya. Project memakai Laravel 12, PHP 8.3, MySQL, Blade, Bootstrap 5, dan Vite.</p>
                </details>
            </div>
        </div>
    </section>
</main>

<footer class="landing-footer">
    <div class="container">
        <strong>SOLATIP</strong>
        <span>Solusi POS Terpadu untuk operasional toko yang lebih tertata.</span>
    </div>
</footer>
@include('partials.network-status')
</body>
</html>
