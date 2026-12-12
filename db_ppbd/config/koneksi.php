<?php
// Konfigurasi koneksi database MySQL (XAMPP)
$host     = "localhost";
$username = "root";
$password = "";
$database = "db_ppdb";

// Aktifkan pelaporan error MySQLi sebagai exception agar mudah ditangani
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $koneksi = new mysqli($host, $username, $password, $database);
    $koneksi->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Koneksi ke database <strong>db_ppdb</strong> gagal: " . htmlspecialchars($e->getMessage()));
}
?>