<?php
session_start();
require_once 'config/koneksi.php';

$idPendaftaran = $_SESSION['last_pendaftaran_id'] ?? 0;

if ($idPendaftaran <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $koneksi->prepare("SELECT * FROM pendaftaran WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $idPendaftaran);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    header("Location: index.php");
    exit;
}

$namaJurusanLengkap = $data['jurusan'] === 'RPL'
    ? 'RPL (Rekayasa Perangkat Lunak)'
    : 'TKJ (Teknik Komputer dan Jaringan)';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Hasil Pendaftaran PPDB - SMK PGRI 2 Ponorogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-ppdb no-print">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">SMK PGRI 2 PONOROGO</a>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card bukti-card bg-white p-4 p-md-5">

                    <!-- Alert Keberhasilan -->
                    <div class="alert alert-success border-success-subtle text-center py-3 mb-4" role="alert">
                        <h1 class="h4 fw-bold mb-1">&#10003; Pendaftaran Berhasil!</h1>
                        <p class="mb-0 small">
                            Data pendaftaran calon peserta didik baru telah <strong>berhasil tersimpan</strong> di database sistem PPDB SMK PGRI 2 Ponorogo.
                        </p>
                    </div>

                    <!-- Identitas Sekolah -->
                    <div class="text-center border-bottom pb-3 mb-4">
                        <h2 class="h5 fw-bold text-dark mb-1">BUKTI PENDAFTARAN PESERTA DIDIK BARU</h2>
                        <div class="text-muted small">SMK PGRI 2 PONOROGO &bull; Nomor Registrasi: <strong>#PPDB-<?= str_pad((string)$data['id'], 4, '0', STR_PAD_LEFT) ?></strong></div>
                    </div>

                    <!-- Ringkasan Data Wajib Jobsheet -->
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered align-middle mb-0">
                            <tbody>
                                <tr>
                                    <th class="bg-light" style="width: 38%;">Nama Lengkap Calon Siswa</th>
                                    <td class="fw-bold text-dark"><?= htmlspecialchars($data['nama_lengkap']) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light">NISN</th>
                                    <td class="fw-bold text-primary"><?= htmlspecialchars($data['nisn']) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Pilihan Jurusan</th>
                                    <td><span class="badge bg-primary fs-6"><?= htmlspecialchars($namaJurusanLengkap) ?></span></td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Asal Sekolah</th>
                                    <td><?= htmlspecialchars($data['asal_sekolah']) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Tempat, Tanggal Lahir</th>
                                    <td><?= htmlspecialchars($data['tempat_lahir']) ?>, <?= htmlspecialchars($data['tanggal_lahir']) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Jenis Kelamin</th>
                                    <td><?= htmlspecialchars($data['jenis_kelamin']) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Nomor HP</th>
                                    <td><?= htmlspecialchars($data['no_hp']) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Alamat</th>
                                    <td><?= nl2br(htmlspecialchars($data['alamat'])) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Status Penyimpanan</th>
                                    <td class="text-success fw-semibold">
                                        Tersimpan di MySQL (db_ppdb) pada <?= htmlspecialchars($data['tanggal_daftar']) ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 no-print">
                        <a href="index.php" class="btn btn-outline-primary px-4">
                            &larr; Kembali ke Halaman Utama
                        </a>
                        <button type="button" class="btn btn-success px-4 fw-semibold" onclick="window.print()">
                            Cetak Bukti Pendaftaran
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>