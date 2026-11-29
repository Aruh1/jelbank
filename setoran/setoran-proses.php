<?php
// setoran-proses.php
// Satu file untuk semua proses data setoran:
//   aksi "simpan" = CREATE (dari setoran-entry.php atau form Setor di dashboard)
//   aksi "edit"   = UPDATE (dari setoran-edit.php)
//   aksi "hapus"  = DELETE (dari setoran-hapus.php atau tombol Hapus di daftar)
// Setiap perubahan setoran juga menyesuaikan saldo nasabah (tb_nasabah).
// Keduanya dikerjakan dalam satu transaksi database: kalau salah satu gagal, semuanya dibatalkan.

include __DIR__ . '/../koneksi.php';
include __DIR__ . '/../helper.php';

wajibLogin('../login.php');

// Halaman ini hanya menerima kiriman form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: setoran.php');
    exit;
}

$idNasabah     = (int) $_SESSION['id_nasabah'];
$aksi          = $_POST['aksi'] ?? '';
$id            = (int) ($_POST['id'] ?? 0);
$idJenis       = (int) ($_POST['jenis'] ?? 0);
$volumeInput   = str_replace(',', '.', trim($_POST['volume'] ?? ''));
$dariDashboard = (($_POST['dari'] ?? '') === 'dashboard');

// Penanda untuk membatalkan transaksi kalau saldo tidak cukup
const SALDO_KURANG = 'saldo-kurang';

try {
    // ===================== CREATE dan UPDATE =====================
    if ($aksi === 'simpan' || $aksi === 'edit') {
        if ($aksi === 'simpan') {
            $halamanForm = $dariDashboard ? '../dashboard.php#setor' : 'setoran-entry.php';
        } else {
            $halamanForm = 'setoran-edit.php?id=' . $id;
        }

        // Untuk edit: pastikan setoran memang milik nasabah yang sedang login
        if ($aksi === 'edit') {
            $stmt = mysqli_prepare($koneksi, 'SELECT id_setoran FROM tb_setoran WHERE id_setoran = ? AND id_nasabah = ?');
            mysqli_stmt_bind_param($stmt, 'ii', $id, $idNasabah);
            mysqli_stmt_execute($stmt);
            if (!mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
                setPesan('error', 'Data setoran tidak ditemukan.');
                header('Location: setoran.php');
                exit;
            }
        }

        // 1. Validasi isian
        $errors = [];
        if (!is_numeric($volumeInput) || (float) $volumeInput < 0.5 || (float) $volumeInput > 100) {
            $errors[] = 'Volume harus berupa angka antara 0,5 dan 100 liter.';
        }
        $volume = is_numeric($volumeInput) ? round((float) $volumeInput, 2) : 0;

        // Harga per liter diambil dari database, bukan dari form, supaya tidak bisa diubah-ubah
        $stmt = mysqli_prepare($koneksi, 'SELECT harga_per_liter FROM tb_jenis_minyak WHERE id_jenis = ?');
        mysqli_stmt_bind_param($stmt, 'i', $idJenis);
        mysqli_stmt_execute($stmt);
        $jenis = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if (!$jenis) {
            $errors[] = 'Pilih jenis minyak dari daftar.';
        }

        // Ada error: kembali ke form dengan isian yang tadi diketik
        if ($errors) {
            setPesan('error', $errors);
            setLama(['jenis' => $idJenis, 'volume' => $volumeInput]);
            header('Location: ' . $halamanForm);
            exit;
        }

        // 2. Hitung nilai tukar otomatis: volume x harga per liter
        $saldoMasuk = (int) round($volume * (int) $jenis['harga_per_liter']);

        mysqli_begin_transaction($koneksi);

        if ($aksi === 'simpan') {
            // 3a. Simpan setoran baru. Nomor transaksi dibuat otomatis dan dicoba ulang kalau kembar.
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

            $selisih = $saldoMasuk;
            $pesanSukses = 'Setoran berhasil. Saldo masuk ' . rupiah($saldoMasuk) . ' (No. ' . $noTransaksi . ').';
            $tujuan = $dariDashboard ? '../dashboard.php#struk' : 'setoran.php';
        } else {
            // 3b. Ubah setoran. Baris dikunci (FOR UPDATE) supaya tidak berubah di tengah proses.
            $sql = 'SELECT no_transaksi, saldo_masuk FROM tb_setoran WHERE id_setoran = ? AND id_nasabah = ? FOR UPDATE';
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, 'ii', $id, $idNasabah);
            mysqli_stmt_execute($stmt);
            $lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

            if (!$lama) {
                mysqli_rollback($koneksi);
                setPesan('error', 'Data setoran tidak ditemukan.');
                header('Location: setoran.php');
                exit;
            }

            $sql = 'UPDATE tb_setoran SET id_jenis = ?, volume = ?, saldo_masuk = ?
                    WHERE id_setoran = ? AND id_nasabah = ?';
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, 'idiii', $idJenis, $volume, $saldoMasuk, $id, $idNasabah);
            mysqli_stmt_execute($stmt);

            // Saldo nasabah berubah sebesar selisih nilai tukar yang baru dan yang lama
            $selisih = $saldoMasuk - (int) $lama['saldo_masuk'];
            $pesanSukses = 'Setoran ' . $lama['no_transaksi'] . ' berhasil diubah. Saldo masuk sekarang ' . rupiah($saldoMasuk) . '.';
            $tujuan = 'setoran.php';
        }

        // 4. Sesuaikan saldo nasabah. Syarat saldo + selisih >= 0 menjaga saldo tidak pernah minus.
        if ($selisih !== 0) {
            $sql = 'UPDATE tb_nasabah SET saldo = saldo + ? WHERE id_nasabah = ? AND saldo + ? >= 0';
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, 'iii', $selisih, $idNasabah, $selisih);
            mysqli_stmt_execute($stmt);
            if (mysqli_stmt_affected_rows($stmt) !== 1) {
                throw new Exception(SALDO_KURANG);
            }
        }

        mysqli_commit($koneksi);

        setPesan('sukses', $pesanSukses);
        header('Location: ' . $tujuan);
        exit;
    }

    // ===================== DELETE =====================
    if ($aksi === 'hapus') {
        mysqli_begin_transaction($koneksi);

        // Syarat id_nasabah mencegah nasabah menghapus setoran milik orang lain
        $sql = 'SELECT no_transaksi, saldo_masuk FROM tb_setoran WHERE id_setoran = ? AND id_nasabah = ? FOR UPDATE';
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, 'ii', $id, $idNasabah);
        mysqli_stmt_execute($stmt);
        $lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$lama) {
            mysqli_rollback($koneksi);
            setPesan('error', 'Data setoran tidak ditemukan.');
            header('Location: setoran.php');
            exit;
        }

        $stmt = mysqli_prepare($koneksi, 'DELETE FROM tb_setoran WHERE id_setoran = ? AND id_nasabah = ?');
        mysqli_stmt_bind_param($stmt, 'ii', $id, $idNasabah);
        mysqli_stmt_execute($stmt);

        // Saldo yang tadinya masuk dari setoran ini dikurangkan lagi
        $saldoMasuk = (int) $lama['saldo_masuk'];
        if ($saldoMasuk !== 0) {
            $stmt = mysqli_prepare($koneksi, 'UPDATE tb_nasabah SET saldo = saldo - ? WHERE id_nasabah = ? AND saldo >= ?');
            mysqli_stmt_bind_param($stmt, 'iii', $saldoMasuk, $idNasabah, $saldoMasuk);
            mysqli_stmt_execute($stmt);
            if (mysqli_stmt_affected_rows($stmt) !== 1) {
                throw new Exception(SALDO_KURANG);
            }
        }

        mysqli_commit($koneksi);

        setPesan('sukses', 'Setoran ' . $lama['no_transaksi'] . ' berhasil dihapus. Saldo berkurang ' . rupiah($saldoMasuk) . '.');
        header('Location: setoran.php');
        exit;
    }

    // Aksi "batal" atau aksi lain yang tidak dikenal: kembali ke daftar
    header('Location: setoran.php');
    exit;
} catch (Exception $e) {
    mysqli_rollback($koneksi);

    if ($e->getMessage() === SALDO_KURANG) {
        setPesan('error', 'Saldo tidak cukup untuk perubahan ini, jadi data tidak diubah.');
    } else {
        setPesan('error', 'Terjadi kesalahan pada server. Silakan coba lagi.');
    }
    header('Location: ' . ($dariDashboard ? '../dashboard.php#setor' : 'setoran.php'));
    exit;
}
