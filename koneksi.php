<?php
// koneksi.php
// Menghubungkan PHP dengan database MySQL db_jelbank (dibuat di BAB 6, lihat database/db_jelbank.sql).

// Jadikan error MySQL sebagai exception supaya mudah ditangkap dengan try/catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = 'localhost';
$username   = 'root';
$password   = '';   // Laragon: password root kosong. Isi di sini kalau MySQL kamu memakai password.
$database   = 'db_jelbank';   // Ganti kalau nama database kamu berbeda.

try {
    // membuat koneksi
    $koneksi = mysqli_connect($servername, $username, $password, $database);
    mysqli_set_charset($koneksi, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    // mengecek koneksi
    die('Connection Failed: ' . $e->getMessage());
}
