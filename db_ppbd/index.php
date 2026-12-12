<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online - SMK PGRI 2 Ponorogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-ppdb sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                SMK PGRI 2 PONOROGO
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPPDB">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navPPDB">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="daftar.php">Formulir Pendaftaran</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="container py-5">
        <!-- Hero Banner -->
        <section class="hero-section p-4 p-md-5 mb-5 text-center">
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 mb-3">
                Tahun Ajaran 2026 / 2027
            </span>
            <h1 class="fw-bold text-dark mb-3">
                Penerimaan Peserta Didik Baru (PPDB)
            </h1>
            <p class="lead text-secondary mx-auto mb-4" style="max-width: 720px;">
                Selamat datang di portal pendaftaran digital <strong>SMK PGRI 2 Ponorogo</strong>.
                Daftarkan diri Anda secara daring dengan mudah, cepat, dan terintegrasi untuk
                meraih masa depan unggul bersama kompetensi keahlian berbasis teknologi industri.
            </p>
            <button type="button" id="btnDaftarSekarang" class="btn btn-primary btn-lg px-5 py-3 fw-semibold shadow-sm"
                    onclick="bukaHalamanDaftar()">
                DAFTAR SEKARANG &rarr;
            </button>
        </section>

        <!-- Pilihan Jurusan -->
        <section class="mb-5">
            <div class="text-center mb-4">
                <h2 class="h4 fw-bold text-dark">Pilihan Kompetensi Keahlian</h2>
                <p class="text-muted mb-0">Pilih jurusan yang sesuai dengan minat dan bakat teknologi Anda</p>
            </div>

            <div class="row g-4">
                <!-- Jurusan RPL -->
                <div class="col-md-6">
                    <div class="card card-jurusan h-100 bg-white p-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge bg-primary fs-6">RPL</span>
                                <span class="text-muted small">Kode Jurusan: RPL</span>
                            </div>
                            <h3 class="h5 fw-bold text-primary mb-2">Rekayasa Perangkat Lunak (RPL)</h3>
                            <p class="text-secondary mb-3">
                                Mempelajari perancangan, pengembangan, pengujian, dan pemeliharaan perangkat lunak
                                modern berbasis web, mobile, serta sistem basis data relasional.
                            </p>
                            <ul class="list-unstyled small text-dark mb-0">
                                <li class="mb-1">&#10003; Pemrograman Web Full-Stack (HTML, CSS, JS, PHP, MySQL)</li>
                                <li class="mb-1">&#10003; Pengembangan Aplikasi Mobile & Desktop</li>
                                <li>&#10003; Desain Antarmuka Pengguna (UI/UX) & Pemodelan Sistem</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Jurusan TKJ -->
                <div class="col-md-6">
                    <div class="card card-jurusan h-100 bg-white p-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge bg-info text-dark fs-6">TKJ</span>
                                <span class="text-muted small">Kode Jurusan: TKJ</span>
                            </div>
                            <h3 class="h5 fw-bold text-primary mb-2">Teknik Komputer dan Jaringan (TKJ)</h3>
                            <p class="text-secondary mb-3">
                                Mempelajari perakitan perangkat keras komputer, instalasi jaringan lokal maupun luas (WAN),
                                administrasi server, serta keamanan infrastruktur jaringan.
                            </p>
                            <ul class="list-unstyled small text-dark mb-0">
                                <li class="mb-1">&#10003; Administrasi Infrastruktur & Sistem Server Linux/Windows</li>
                                <li class="mb-1">&#10003; Instalasi Fiber Optik, Routing & Switching</li>
                                <li>&#10003; Keamanan Jaringan & Cloud Computing</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Alur Pendaftaran Singkat -->
        <section class="bg-white border rounded-4 p-4">
            <h3 class="h6 fw-bold text-uppercase text-primary mb-3">Alur Pendaftaran Online</h3>
            <div class="row g-3 text-center">
                <div class="col-6 col-md-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="fw-bold text-primary mb-1">1. Isi Formulir</div>
                        <div class="small text-muted">Lengkapi 9 data identitas calon siswa</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="fw-bold text-primary mb-1">2. Validasi Data</div>
                        <div class="small text-muted">Pemeriksaan kelengkapan & format NISN</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="fw-bold text-primary mb-1">3. Konfirmasi</div>
                        <div class="small text-muted">Periksa ulang ringkasan data pada modal</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="fw-bold text-primary mb-1">4. Bukti Daftar</div>
                        <div class="small text-muted">Data tersimpan & bukti siap dicetak</div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-top py-3 mt-auto">
        <div class="container text-center text-muted small">
            &copy; 2026 PPDB SMK PGRI 2 Ponorogo &bull; Aplikasi Web Pendaftaran Peserta Didik Baru
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Implementasi event onclick pada halaman utama
        function bukaHalamanDaftar() {
            window.location.href = 'daftar.php';
        }
    </script>
</body>
</html>