<?php
session_start();
require_once 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: daftar.php");
    exit;
}

// Ambil dan bersihkan input dari form
$nama_lengkap  = trim($_POST['nama_lengkap'] ?? '');
$nisn          = trim($_POST['nisn'] ?? '');
$tempat_lahir  = trim($_POST['tempat_lahir'] ?? '');
$tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
$jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
$alamat        = trim($_POST['alamat'] ?? '');
$asal_sekolah  = trim($_POST['asal_sekolah'] ?? '');
$no_hp         = trim($_POST['no_hp'] ?? '');
$jurusan       = trim($_POST['jurusan'] ?? '');

// Simpan input lama untuk dikembalikan jika terjadi kesalahan validasi atau NISN duplikat
$_SESSION['old_input'] = [
    'nama_lengkap'  => $nama_lengkap,
    'nisn'          => $nisn,
    'tempat_lahir'  => $tempat_lahir,
    'tanggal_lahir' => $tanggal_lahir,
    'jenis_kelamin' => $jenis_kelamin,
    'alamat'        => $alamat,
    'asal_sekolah'  => $asal_sekolah,
    'no_hp'         => $no_hp,
    'jurusan'       => $jurusan,
];

// Validasi ulang di sisi server (Server-Side PHP)
if (
    $nama_lengkap === '' || $nisn === '' || $tempat_lahir === '' ||
    $tanggal_lahir === '' || $jenis_kelamin === '' || $alamat === '' ||
    $asal_sekolah === '' || $no_hp === '' || $jurusan === ''
) {
    $_SESSION['error_server'] = "Semua kolom formulir wajib diisi dan tidak boleh kosong.";
    header("Location: daftar.php");
    exit;
}

if (!preg_match('/^\d{10}$/', $nisn)) {
    $_SESSION['error_server'] = "NISN harus terdiri dari tepat 10 digit angka.";
    header("Location: daftar.php");
    exit;
}

if (!preg_match('/^\d{10,15}$/', $no_hp)) {
    $_SESSION['error_server'] = "Nomor HP hanya boleh berisi 10 hingga 15 digit angka.";
    header("Location: daftar.php");
    exit;
}

if (!in_array($jenis_kelamin, ['Laki-laki', 'Perempuan'], true)) {
    $_SESSION['error_server'] = "Pilihan jenis kelamin tidak valid.";
    header("Location: daftar.php");
    exit;
}

if (!in_array($jurusan, ['RPL', 'TKJ'], true)) {
    $_SESSION['error_server'] = "Pilihan jurusan harus RPL atau TKJ.";
    header("Location: daftar.php");
    exit;
}

try {
    // 1. Cek apakah NISN sudah terdaftar (Prepared Statement)
    $stmtCek = $koneksi->prepare("SELECT id FROM pendaftaran WHERE nisn = ? LIMIT 1");
    $stmtCek->bind_param("s", $nisn);
    $stmtCek->execute();
    $stmtCek->store_result();

    if ($stmtCek->num_rows > 0) {
        $stmtCek->close();
        // Cabang Flowchart: Berhasil? -> TIDAK -> Tampilkan Error (Duplikat NISN)
        $_SESSION['error_server'] = "NISN ($nisn) sudah terdaftar di sistem! Silakan periksa kembali NISN Anda.";
        header("Location: daftar.php");
        exit;
    }
    $stmtCek->close();

    // 2. Simpan data pendaftaran ke tabel pendaftaran menggunakan Prepared Statement
    $sqlInsert = "INSERT INTO pendaftaran
                  (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmtInsert = $koneksi->prepare($sqlInsert);
    $stmtInsert->bind_param(
        "sssssssss",
        $nama_lengkap,
        $nisn,
        $tempat_lahir,
        $tanggal_lahir,
        $jenis_kelamin,
        $alamat,
        $asal_sekolah,
        $no_hp,
        $jurusan
    );
    $stmtInsert->execute();

    $idBaru = $stmtInsert->insert_id;
    $stmtInsert->close();

    // Bersihkan input lama & simpan ID pendaftaran terakhir untuk ditampilkan di hasil.php
    unset($_SESSION['old_input']);
    $_SESSION['last_pendaftaran_id'] = $idBaru;

    // Cabang Flowchart: Berhasil? -> YA -> Tampilkan Hasil Pendaftaran
    header("Location: hasil.php");
    exit;

} catch (mysqli_sql_exception $e) {
    // Tangani kode error 1062 (Duplicate entry) dari constraint UNIQUE MySQL
    if ($e->getCode() === 1062) {
        $_SESSION['error_server'] = "NISN ($nisn) sudah terdaftar sebelumnya. Duplikasi data tidak diperbolehkan.";
    } else {
        $_SESSION['error_server'] = "Terjadi kesalahan saat menyimpan data ke database: " . $e->getMessage();
    }
    header("Location: daftar.php");
    exit;
}
?>