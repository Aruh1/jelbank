<?php
// register-proses.php
// Menerima data dari form register.php lalu menyimpannya ke tabel tb_nasabah.

include __DIR__ . '/koneksi.php';
include __DIR__ . '/helper.php';

// Halaman ini hanya menerima kiriman form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$nama       = trim($_POST['nama'] ?? '');
$email      = trim($_POST['email'] ?? '');
$hp         = trim($_POST['hp'] ?? '');
$password   = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi'] ?? '';

// 1. Validasi isian
$errors = [];

if ($nama === '' || $email === '' || $hp === '' || $password === '') {
    $errors[] = 'Semua kolom wajib diisi.';
}
if (mb_strlen($nama) > 50 || mb_strlen($email) > 50) {
    $errors[] = 'Nama dan email maksimal 50 karakter.';
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Format email tidak valid.';
}
if ($hp !== '' && !preg_match('/^[0-9+\- ]{8,20}$/', $hp)) {
    $errors[] = 'Nomor HP hanya boleh berisi angka, 8 sampai 20 karakter.';
}
if ($password !== '' && strlen($password) < 8) {
    $errors[] = 'Kata sandi minimal 8 karakter.';
}
if ($password !== $konfirmasi) {
    $errors[] = 'Kata sandi dan konfirmasi kata sandi tidak sama.';
}

try {
    // 2. Cek email sudah dipakai atau belum
    if (!$errors) {
        $stmt = mysqli_prepare($koneksi, 'SELECT id_nasabah FROM tb_nasabah WHERE email = ?');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
            $errors[] = 'Email ini sudah terdaftar. Silakan masuk atau pakai email lain.';
        }
    }

    // 3. Kalau semua benar, simpan ke database (CREATE)
    if (!$errors) {
        // Kata sandi tidak boleh disimpan sebagai teks biasa, jadi di-hash dulu
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = 'INSERT INTO tb_nasabah (nama, email, password, no_hp, saldo, tgl_daftar)
                VALUES (?, ?, ?, ?, 0, CURDATE())';
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, 'ssss', $nama, $email, $hash, $hp);
        mysqli_stmt_execute($stmt);

        setPesan('sukses', 'Registrasi berhasil. Silakan masuk dengan akun barumu.');
        header('Location: login.php');
        exit;
    }
} catch (mysqli_sql_exception $e) {
    // Kode 1062 = data kembar (email sudah ada)
    if ($e->getCode() === 1062) {
        $errors[] = 'Email ini sudah terdaftar. Silakan masuk atau pakai email lain.';
    } else {
        $errors[] = 'Terjadi kesalahan pada server. Silakan coba lagi.';
    }
}

// Ada error: kembali ke form dengan isian yang tadi diketik (kecuali kata sandi)
setPesan('error', $errors);
setLama(['nama' => $nama, 'email' => $email, 'hp' => $hp]);
header('Location: register.php');
exit;
