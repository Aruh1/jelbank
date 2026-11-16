<?php
// login-proses.php
// Memeriksa email dan kata sandi dari form login.php dengan data di tb_nasabah.

include __DIR__ . '/koneksi.php';
include __DIR__ . '/helper.php';

// Halaman ini hanya menerima kiriman form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    setPesan('error', 'Email dan kata sandi wajib diisi.');
    setLama(['email' => $email]);
    header('Location: login.php');
    exit;
}

try {
    // READ: cari nasabah berdasarkan email
    $sql = 'SELECT id_nasabah, nama, email, password FROM tb_nasabah WHERE email = ?';
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // Cocokkan kata sandi yang diketik dengan hash di database
    if ($data && password_verify($password, $data['password'])) {
        // Ganti ID session setelah login supaya session lama tidak bisa dipakai orang lain
        session_regenerate_id(true);

        $_SESSION['id_nasabah'] = (int) $data['id_nasabah'];
        $_SESSION['nama']       = $data['nama'];
        $_SESSION['email']      = $data['email'];

        header('Location: dashboard.php');
        exit;
    }

    // Pesan sengaja dibuat sama, baik email tidak ada maupun kata sandi salah
    setPesan('error', 'Email atau kata sandi salah. Silakan coba lagi.');
} catch (mysqli_sql_exception $e) {
    setPesan('error', 'Terjadi kesalahan pada server. Silakan coba lagi.');
}

setLama(['email' => $email]);
header('Location: login.php');
exit;
