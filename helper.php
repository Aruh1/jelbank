<?php
// helper.php
// Kumpulan fungsi kecil yang dipakai di banyak halaman JELBANK.
// Cara pakai: include __DIR__ . '/helper.php';

// Mulai session satu kali saja (aman dipanggil berulang kali)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Amankan teks sebelum dicetak ke HTML supaya tidak bisa disisipi script (XSS)
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Halaman yang wajib login. Kalau belum login, pengguna dilempar ke halaman login.
function wajibLogin($halamanLogin = 'login.php')
{
    if (empty($_SESSION['id_nasabah'])) {
        header('Location: ' . $halamanLogin);
        exit;
    }
}

// ===== Pesan satu kali tampil (flash message) =====

// Simpan pesan di session sebelum redirect. $jenis: 'sukses' atau 'error'.
// $isi boleh berupa satu teks atau array berisi beberapa teks.
function setPesan($jenis, $isi)
{
    $_SESSION['pesan'] = ['jenis' => $jenis, 'isi' => (array) $isi];
}

// Cetak pesan (kalau ada) sebagai kotak peringatan, lalu hapus dari session.
function tampilPesan()
{
    if (empty($_SESSION['pesan'])) {
        return '';
    }

    $pesan = $_SESSION['pesan'];
    unset($_SESSION['pesan']);

    $kelas = ($pesan['jenis'] === 'sukses') ? 'auth-alert-success' : 'auth-alert-error';
    $html = '<div class="auth-alert ' . $kelas . '" data-flash="' . e($pesan['jenis']) . '">';

    if (count($pesan['isi']) === 1) {
        $html .= e($pesan['isi'][0]);
    } else {
        $html .= '<ul>';
        foreach ($pesan['isi'] as $baris) {
            $html .= '<li>' . e($baris) . '</li>';
        }
        $html .= '</ul>';
    }

    return $html . '</div>';
}

// Simpan isian form supaya tidak hilang waktu validasi gagal
function setLama(array $data)
{
    $_SESSION['lama'] = $data;
}

// Ambil isian form yang tadi disimpan, lalu hapus dari session
function ambilLama()
{
    $data = isset($_SESSION['lama']) ? $_SESSION['lama'] : [];
    unset($_SESSION['lama']);
    return $data;
}

// ===== Format tampilan =====

// 46000 -> "Rp 46.000"
function rupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

// "2026-09-26" -> "26 Sep 2026"
function tanggalIndo($tanggal)
{
    $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $waktu = strtotime($tanggal);
    return date('d', $waktu) . ' ' . $bulan[(int) date('n', $waktu) - 1] . ' ' . date('Y', $waktu);
}

// 3.00 -> "3" dan 2.50 -> "2,5"
function formatLiter($angka)
{
    $teks = rtrim(rtrim(number_format((float) $angka, 2, '.', ''), '0'), '.');
    return str_replace('.', ',', $teks);
}

// Samarkan nomor rekening atau HP: hanya 4 digit terakhir yang terlihat
function maskNomor($nomor)
{
    $nomor = (string) $nomor;
    $sisa = 4;          // jumlah digit di belakang yang tetap ditampilkan
    $hasil = '';

    for ($i = strlen($nomor) - 1; $i >= 0; $i--) {
        $karakter = $nomor[$i];
        if (ctype_digit($karakter)) {
            if ($sisa > 0) {
                $sisa--;
            } else {
                $karakter = '*';
            }
        }
        $hasil = $karakter . $hasil;
    }

    return $hasil;
}

// "Siti Aminah" -> "SA"
function buatInisial($nama)
{
    $kata = preg_split('/\s+/', trim((string) $nama), -1, PREG_SPLIT_NO_EMPTY);
    if (!$kata) {
        return '?';
    }
    if (count($kata) === 1) {
        return strtoupper(substr($kata[0], 0, 2));
    }
    return strtoupper(substr($kata[0], 0, 1) . substr($kata[1], 0, 1));
}

// ===== Data metode pencairan (dipakai form Tambah dan Ubah) =====

function daftarMetode()
{
    return [
        'Rekening bank' => ['Bank BCA', 'Bank BRI', 'Bank BNI', 'Bank Mandiri'],
        'E-wallet'      => ['GoPay', 'OVO', 'DANA', 'ShopeePay'],
    ];
}

// Cetak <option> untuk <select> metode. $terpilih = metode yang sedang dipilih.
function opsiMetode($terpilih = '')
{
    $html = '<option value="">Pilih metode</option>';
    foreach (daftarMetode() as $grup => $daftar) {
        $html .= '<optgroup label="' . e($grup) . '">';
        foreach ($daftar as $metode) {
            $dipilih = ($metode === $terpilih) ? ' selected' : '';
            $html .= '<option value="' . e($metode) . '"' . $dipilih . '>' . e($metode) . '</option>';
        }
        $html .= '</optgroup>';
    }
    return $html;
}

function metodeValid($metode)
{
    foreach (daftarMetode() as $daftar) {
        if (in_array($metode, $daftar, true)) {
            return true;
        }
    }
    return false;
}

// Nomor 6 sampai 30 karakter, diawali dan diakhiri angka. Tanda * dan x boleh ada
// supaya data contoh yang sudah disamarkan (**** **** 4417) tetap bisa diubah.
function nomorValid($nomor)
{
    return preg_match('/^[0-9*xX][0-9*xX \-]{4,28}[0-9]$/', $nomor) === 1;
}

// ===== Data setoran (dipakai dashboard, form Tambah, form Ubah) =====

// Ambil semua jenis minyak beserta harga per liter
function ambilJenisMinyak($koneksi)
{
    $hasil = mysqli_query($koneksi, 'SELECT id_jenis, nama_jenis, harga_per_liter FROM tb_jenis_minyak ORDER BY id_jenis');
    return mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

// Cetak <option> untuk <select> jenis minyak. $terpilih = id_jenis yang sedang dipilih.
function opsiJenis(array $daftarJenis, $terpilih = 0)
{
    $html = '';
    foreach ($daftarJenis as $jenis) {
        $dipilih = ((int) $jenis['id_jenis'] === (int) $terpilih) ? ' selected' : '';
        $html .= '<option value="' . (int) $jenis['id_jenis'] . '"' . $dipilih . '>'
               . e($jenis['nama_jenis']) . ' (' . e(rupiah($jenis['harga_per_liter'])) . ' per liter)</option>';
    }
    return $html;
}

// ===== Cetak PDF =====

// Memuat library dompdf. Dicari di dua tempat:
//   1. vendor/autoload.php         (dipasang dengan: composer require dompdf/dompdf)
//   2. dompdf/autoload.inc.php     (zip dompdf dari modul, diekstrak ke folder dompdf)
// Hasilnya true kalau class Dompdf siap dipakai.
function muatDompdf()
{
    $kandidat = [
        __DIR__ . '/vendor/autoload.php',
        __DIR__ . '/dompdf/autoload.inc.php',
    ];

    foreach ($kandidat as $berkas) {
        if (is_file($berkas)) {
            require_once $berkas;
            if (class_exists('Dompdf\\Dompdf')) {
                return true;
            }
        }
    }

    return false;
}
