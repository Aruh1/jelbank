<?php
// pencairan-proses.php
// Satu file untuk semua proses data metode pencairan:
//   aksi "simpan" = CREATE (dari pencairan-entry.php)
//   aksi "edit"   = UPDATE (dari pencairan-edit.php)
//   aksi "hapus"  = DELETE (dari pencairan-hapus.php atau tombol Hapus di daftar)

include __DIR__ . '/../koneksi.php';
include __DIR__ . '/../helper.php';

wajibLogin('../login.php');

// Halaman ini hanya menerima kiriman form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pencairan.php');
    exit;
}

$idNasabah = (int) $_SESSION['id_nasabah'];
$aksi      = $_POST['aksi'] ?? '';
$id        = (int) ($_POST['id'] ?? 0);
$metode    = trim($_POST['metode'] ?? '');
$nomor     = trim($_POST['nomor'] ?? '');
$status    = $_POST['status'] ?? 'Aktif';

try {
    // ===================== CREATE dan UPDATE =====================
    if ($aksi === 'simpan' || $aksi === 'edit') {
        $halamanForm = ($aksi === 'simpan') ? 'pencairan-entry.php' : 'pencairan-edit.php?id=' . $id;

        // Untuk edit: pastikan datanya memang milik nasabah yang sedang login
        if ($aksi === 'edit') {
            $stmt = mysqli_prepare($koneksi, 'SELECT id_pencairan FROM tb_pencairan WHERE id_pencairan = ? AND id_nasabah = ?');
            mysqli_stmt_bind_param($stmt, 'ii', $id, $idNasabah);
            mysqli_stmt_execute($stmt);
            if (!mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
                setPesan('error', 'Data metode pencairan tidak ditemukan.');
                header('Location: pencairan.php');
                exit;
            }
        }

        // 1. Validasi isian
        $errors = [];
        if (!metodeValid($metode)) {
            $errors[] = 'Pilih metode pencairan dari daftar.';
        }
        if (!nomorValid($nomor)) {
            $errors[] = 'Nomor rekening atau HP tidak valid. Isi 6 sampai 30 karakter dan akhiri dengan angka.';
        }
        if (!in_array($status, ['Utama', 'Aktif'], true)) {
            $errors[] = 'Status harus Utama atau Aktif.';
        }

        // 2. Cek data kembar: metode dan nomor yang sama pada nasabah yang sama
        if (!$errors) {
            $sql = 'SELECT id_pencairan FROM tb_pencairan
                    WHERE id_nasabah = ? AND metode = ? AND nomor = ? AND id_pencairan <> ?';
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, 'issi', $idNasabah, $metode, $nomor, $id);
            mysqli_stmt_execute($stmt);
            if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
                $errors[] = 'Metode dengan nomor yang sama sudah tersimpan.';
            }
        }

        // Ada error: kembali ke form dengan isian yang tadi diketik
        if ($errors) {
            setPesan('error', $errors);
            setLama(['metode' => $metode, 'nomor' => $nomor, 'status' => $status]);
            header('Location: ' . $halamanForm);
            exit;
        }

        // 3. Simpan ke database. Transaksi dipakai karena ada dua perintah yang harus berhasil bersama.
        mysqli_begin_transaction($koneksi);

        // Hanya boleh ada satu metode Utama: kalau ini jadi Utama, yang lain diturunkan jadi Aktif
        if ($status === 'Utama') {
            $sql = "UPDATE tb_pencairan SET status = 'Aktif'
                    WHERE id_nasabah = ? AND status = 'Utama' AND id_pencairan <> ?";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, 'ii', $idNasabah, $id);
            mysqli_stmt_execute($stmt);
        }

        if ($aksi === 'simpan') {
            $sql = 'INSERT INTO tb_pencairan (id_nasabah, metode, nomor, status) VALUES (?, ?, ?, ?)';
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, 'isss', $idNasabah, $metode, $nomor, $status);
            $pesanSukses = 'Metode pencairan berhasil ditambahkan.';
        } else {
            $sql = 'UPDATE tb_pencairan SET metode = ?, nomor = ?, status = ?
                    WHERE id_pencairan = ? AND id_nasabah = ?';
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, 'sssii', $metode, $nomor, $status, $id, $idNasabah);
            $pesanSukses = 'Metode pencairan berhasil diubah.';
        }
        mysqli_stmt_execute($stmt);

        mysqli_commit($koneksi);

        setPesan('sukses', $pesanSukses);
        header('Location: pencairan.php');
        exit;
    }

    // ===================== DELETE =====================
    if ($aksi === 'hapus') {
        // Syarat id_nasabah mencegah nasabah menghapus data milik orang lain
        $stmt = mysqli_prepare($koneksi, 'DELETE FROM tb_pencairan WHERE id_pencairan = ? AND id_nasabah = ?');
        mysqli_stmt_bind_param($stmt, 'ii', $id, $idNasabah);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            setPesan('sukses', 'Metode pencairan berhasil dihapus.');
        } else {
            setPesan('error', 'Data metode pencairan tidak ditemukan.');
        }
        header('Location: pencairan.php');
        exit;
    }

    // Aksi "batal" atau aksi lain yang tidak dikenal: kembali ke daftar
    header('Location: pencairan.php');
    exit;
} catch (mysqli_sql_exception $e) {
    mysqli_rollback($koneksi);
    setPesan('error', 'Terjadi kesalahan pada server. Silakan coba lagi.');
    header('Location: pencairan.php');
    exit;
}
