<?php
session_start();

$errorServer = $_SESSION['error_server'] ?? '';
$old         = $_SESSION['old_input'] ?? [];

// Hapus pesan error sekali tampil agar tidak muncul terus saat refresh
unset($_SESSION['error_server'], $_SESSION['old_input']);

function oldVal(array $old, string $key): string {
    return htmlspecialchars($old[$key] ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran PPDB - SMK PGRI 2 Ponorogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-ppdb sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">SMK PGRI 2 PONOROGO</a>
            <div class="ms-auto">
                <a href="index.php" class="btn btn-outline-light btn-sm">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-md-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <!-- Alert Error dari Server (misal: NISN Duplikat) -->
                <?php if (!empty($errorServer)): ?>
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <strong>Pendaftaran Ditolak!</strong> <?= htmlspecialchars($errorServer) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Alert Error Validasi Client-Side JavaScript -->
                <div id="alertValidasi" class="alert alert-danger d-none shadow-sm" role="alert">
                    <strong>Periksa Kembali Isian Anda:</strong>
                    <ul id="daftarPesanError" class="mb-0 mt-1"></ul>
                </div>

                <!-- Card Formulir -->
                <div class="card form-card bg-white">
                    <div class="card-header bg-primary text-white py-3 rounded-top-4">
                        <h1 class="h5 fw-bold mb-0">Formulir Pendaftaran Peserta Didik Baru (PPDB)</h1>
                        <small class="text-white-50">Lengkapi seluruh data diri calon siswa di bawah ini dengan benar</small>
                    </div>

                    <div class="card-body p-4">
                        <form id="formPendaftaran" action="proses_daftar.php" method="POST"
                              onsubmit="return validasiDanTampilkanModal(event)" novalidate>

                            <div class="row g-3">
                                <!-- 1. Nama Lengkap (Event: oninput) -->
                                <div class="col-md-6">
                                    <label for="nama_lengkap" class="form-label">1. Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                                           maxlength="100" placeholder="Masukkan nama lengkap sesuai ijazah"
                                           value="<?= oldVal($old, 'nama_lengkap') ?>"
                                           oninput="responInputNama(this.value)" required>
                                    <div id="feedbackNama" class="form-text text-muted">
                                        Ketik nama lengkap calon siswa (minimal 3 karakter).
                                    </div>
                                </div>

                                <!-- 2. NISN (Event: onkeyup) -->
                                <div class="col-md-6">
                                    <label for="nisn" class="form-label">2. NISN (10 Digit) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nisn" name="nisn"
                                           maxlength="10" inputmode="numeric" placeholder="Contoh: 0081234567"
                                           value="<?= oldVal($old, 'nisn') ?>"
                                           onkeyup="responKeyupNisn(this)" required>
                                    <div id="feedbackNisn" class="form-text text-muted">
                                        Jumlah digit: <strong>0 / 10 digit</strong> (hanya angka).
                                    </div>
                                </div>

                                <!-- 3. Tempat Lahir -->
                                <div class="col-md-6">
                                    <label for="tempat_lahir" class="form-label">3. Tempat Lahir <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir"
                                           maxlength="50" placeholder="Contoh: Ponorogo"
                                           value="<?= oldVal($old, 'tempat_lahir') ?>" required>
                                </div>

                                <!-- 4. Tanggal Lahir -->
                                <div class="col-md-6">
                                    <label for="tanggal_lahir" class="form-label">4. Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                                           value="<?= oldVal($old, 'tanggal_lahir') ?>" required>
                                </div>

                                <!-- 5. Jenis Kelamin (Radio Button) -->
                                <div class="col-md-6">
                                    <label class="form-label d-block">5. Jenis Kelamin <span class="text-danger">*</span></label>
                                    <?php $jkOld = $old['jenis_kelamin'] ?? ''; ?>
                                    <div class="border rounded-3 px-3 py-2 bg-light">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                   id="jk_laki" value="Laki-laki" <?= $jkOld === 'Laki-laki' ? 'checked' : '' ?> required>
                                            <label class="form-check-label" for="jk_laki">Laki-laki</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                   id="jk_perempuan" value="Perempuan" <?= $jkOld === 'Perempuan' ? 'checked' : '' ?> required>
                                            <label class="form-check-label" for="jk_perempuan">Perempuan</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- 7. Asal Sekolah -->
                                <div class="col-md-6">
                                    <label for="asal_sekolah" class="form-label">6. Asal Sekolah <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah"
                                           maxlength="100" placeholder="Contoh: SMP Negeri 1 Ponorogo"
                                           value="<?= oldVal($old, 'asal_sekolah') ?>" required>
                                </div>

                                <!-- 8. Nomor HP (Event: onkeyup) -->
                                <div class="col-md-6">
                                    <label for="no_hp" class="form-label">7. Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" id="no_hp" name="no_hp"
                                           maxlength="15" inputmode="numeric" placeholder="Contoh: 081234567890"
                                           value="<?= oldVal($old, 'no_hp') ?>"
                                           onkeyup="responKeyupHp(this)" required>
                                    <div id="feedbackHp" class="form-text text-muted">
                                        Masukkan 10–15 digit angka nomor aktif.
                                    </div>
                                </div>

                                <!-- 9. Pilihan Jurusan (Event: onchange) -->
                                <div class="col-md-6">
                                    <label for="jurusan" class="form-label">8. Pilihan Jurusan <span class="text-danger">*</span></label>
                                    <?php $jurOld = $old['jurusan'] ?? ''; ?>
                                    <select class="form-select" id="jurusan" name="jurusan"
                                            onchange="responChangeJurusan(this.value)" required>
                                        <option value="">-- Pilih Kompetensi Keahlian --</option>
                                        <option value="RPL" <?= $jurOld === 'RPL' ? 'selected' : '' ?>>RPL - Rekayasa Perangkat Lunak</option>
                                        <option value="TKJ" <?= $jurOld === 'TKJ' ? 'selected' : '' ?>>TKJ - Teknik Komputer dan Jaringan</option>
                                    </select>
                                </div>

                                <!-- Kotak Informasi Jurusan Dinamis (hasil event onchange) -->
                                <div class="col-12">
                                    <div id="infoJurusanBox" class="info-jurusan-box p-3 d-none">
                                        <div class="fw-bold text-primary mb-1" id="judulInfoJurusan"></div>
                                        <div class="small text-dark" id="deskripsiInfoJurusan"></div>
                                    </div>
                                </div>

                                <!-- 6. Alamat Lengkap (Textarea) -->
                                <div class="col-12">
                                    <label for="alamat" class="form-label">9. Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="alamat" name="alamat" rows="3"
                                              placeholder="Masukkan alamat lengkap (Jalan, RT/RW, Desa/Kelurahan, Kecamatan, Kabupaten)"
                                              required><?= oldVal($old, 'alamat') ?></textarea>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex flex-column flex-sm-row justify-content-between gap-2">
                                <button type="reset" class="btn btn-outline-secondary px-4" onclick="resetUmpanBalik()">
                                    Reset Formulir
                                </button>
                                <button type="submit" id="btnKonfirmasi" class="btn btn-primary px-5 fw-semibold">
                                    Daftar &amp; Konfirmasi Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap Modal Konfirmasi Pendaftaran -->
    <div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-labelledby="modalKonfirmasiLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="modalKonfirmasiLabel">Konfirmasi Data Pendaftaran PPDB</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-info py-2 small mb-3">
                        Pastikan seluruh data di bawah ini sudah benar sebelum disimpan ke database.
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0 align-middle">
                            <tbody>
                                <tr>
                                    <th style="width: 35%;">Nama Lengkap</th>
                                    <td id="konf_nama" class="fw-semibold"></td>
                                </tr>
                                <tr>
                                    <th>NISN</th>
                                    <td id="konf_nisn" class="fw-semibold text-primary"></td>
                                </tr>
                                <tr>
                                    <th>Tempat, Tanggal Lahir</th>
                                    <td id="konf_ttl"></td>
                                </tr>
                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td id="konf_jk"></td>
                                </tr>
                                <tr>
                                    <th>Asal Sekolah</th>
                                    <td id="konf_sekolah"></td>
                                </tr>
                                <tr>
                                    <th>Nomor HP</th>
                                    <td id="konf_hp"></td>
                                </tr>
                                <tr>
                                    <th>Pilihan Jurusan</th>
                                    <td><span id="konf_jurusan" class="badge bg-primary fs-6"></span></td>
                                </tr>
                                <tr>
                                    <th>Alamat Lengkap</th>
                                    <td id="konf_alamat"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <!-- Cabang Flowchart: TIDAK (Perbaiki) -->
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal"
                            onclick="perbaikiData()">
                        Perbaiki Data
                    </button>
                    <!-- Cabang Flowchart: YA (Setuju Kirim) -->
                    <button type="button" id="btnKirimFinal" class="btn btn-success px-4 fw-semibold"
                            onclick="setujuDanKirim()">
                        Setuju &amp; Kirim Pendaftaran
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/validasi.js"></script>
</body>
</html>