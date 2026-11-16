<?php
// setor-proses.php
// Menyimpan setoran minyak jelantah ke tb_setoran dan menambah saldo di tb_nasabah.

include __DIR__ . '/koneksi.php';
include __DIR__ . '/helper.php';

wajibLogin('login.php');

// Halaman ini hanya menerima kiriman form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$idNasabah   = (int) $_SESSION['id_nasabah'];
$idJenis     = (int) ($_POST['jenis'] ?? 0);
$volumeInput = str_replace(',', '.', trim($_POST['volume'] ?? ''));

// 1. Validasi volume: angka antara 0,5 dan 100 liter
if (!is_numeric($volumeInput) || (float) $volumeInput < 0.5 || (float) $volumeInput > 100) {
    setPesan('error', 'Volume harus berupa angka antara 0,5 dan 100 liter.');
    header('Location: dashboard.php#setor');
    exit;
}
$volume = round((float) $volumeInput, 2);

try {
    // 2. Harga per liter diambil dari database, bukan dari form, supaya tidak bisa diubah-ubah
    $stmt = mysqli_prepare($koneksi, 'SELECT harga_per_liter FROM tb_jenis_minyak WHERE id_jenis = ?');
    mysqli_stmt_bind_param($stmt, 'i', $idJenis);
    mysqli_stmt_execute($stmt);
    $jenis = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$jenis) {
        setPesan('error', 'Jenis minyak tidak ditemukan.');
        header('Location: dashboard.php#setor');
        exit;
    }

    // 3. Hitung nilai tukar otomatis: volume x harga per liter
    $saldoMasuk = (int) round($volume * (int) $jenis['harga_per_liter']);

    // 4. Simpan setoran dan tambah saldo sebagai satu kesatuan (transaksi database).
    //    Kalau salah satunya gagal, keduanya dibatalkan.
    mysqli_begin_transaction($koneksi);

    $tersimpan = false;
    for ($percobaan = 0; $percobaan < 5 && !$tersimpan; $percobaan++) {
        $noTransaksi = 'JB-' . date('ymd') . '-' . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        try {
            $sql = "INSERT INTO tb_setoran (id_nasabah, id_jenis, no_transaksi, volume, saldo_masuk, tanggal, status)
                    VALUES (?, ?, ?, ?, ?, CURDATE(), 'Berhasil')";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, 'iisdi', $idNasabah, $idJenis, $noTransaksi, $volume, $saldoMasuk);
            mysqli_stmt_execute($stmt);
            $tersimpan = true;
        } catch (mysqli_sql_exception $e) {
            // 1062 = nomor transaksi kembar, coba buat nomor lain
            if ($e->getCode() !== 1062) {
                throw $e;
            }
        }
    }

    if (!$tersimpan) {
        throw new Exception('Nomor transaksi gagal dibuat.');
    }

    $stmt = mysqli_prepare($koneksi, 'UPDATE tb_nasabah SET saldo = saldo + ? WHERE id_nasabah = ?');
    mysqli_stmt_bind_param($stmt, 'ii', $saldoMasuk, $idNasabah);
    mysqli_stmt_execute($stmt);

    mysqli_commit($koneksi);

    setPesan('sukses', 'Setoran berhasil. Saldo masuk ' . rupiah($saldoMasuk) . ' (No. ' . $noTransaksi . ').');
    header('Location: dashboard.php#struk');
    exit;
} catch (Exception $e) {
    mysqli_rollback($koneksi);
    setPesan('error', 'Setoran gagal disimpan. Silakan coba lagi.');
    header('Location: dashboard.php#setor');
    exit;
}
