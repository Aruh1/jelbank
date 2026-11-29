<?php
// setoran-cetak.php
// REPORT: mencetak seluruh setoran milik nasabah yang sedang login menjadi file PDF
// memakai library dompdf (polanya sama dengan transaction-cetak.php di modul).

include __DIR__ . '/../koneksi.php';
include __DIR__ . '/../helper.php';

use Dompdf\Dompdf;
use Dompdf\Options;

wajibLogin('../login.php');

// Pastikan library dompdf sudah terpasang
if (!muatDompdf()) {
    setPesan('error', 'Library dompdf belum terpasang. Jalankan "composer require dompdf/dompdf" di folder project, '
        . 'atau ekstrak dompdf_2-0-3.zip ke folder dompdf.');
    header('Location: setoran.php');
    exit;
}

$idNasabah = (int) $_SESSION['id_nasabah'];

// Data nasabah untuk kepala laporan
$stmt = mysqli_prepare($koneksi, 'SELECT nama, email, saldo FROM tb_nasabah WHERE id_nasabah = ?');
mysqli_stmt_bind_param($stmt, 'i', $idNasabah);
mysqli_stmt_execute($stmt);
$akun = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$akun) {
    header('Location: ../logout.php');
    exit;
}

// Setoran dari yang paling lama ke terbaru supaya mudah dibaca sebagai laporan
$sql = "SELECT s.tanggal, s.no_transaksi, COALESCE(j.nama_jenis, '-') AS nama_jenis,
               s.volume, s.saldo_masuk, s.status
        FROM tb_setoran s
        LEFT JOIN tb_jenis_minyak j ON s.id_jenis = j.id_jenis
        WHERE s.id_nasabah = ?
        ORDER BY s.tanggal ASC, s.id_setoran ASC";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'i', $idNasabah);
mysqli_stmt_execute($stmt);
$daftar = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

// ===== Susun HTML laporan =====
$html = '<html><head><meta charset="UTF-8"><style>
  body { font-family: "DejaVu Sans", sans-serif; font-size: 10pt; color: #16302A; }
  .merek { font-size: 9pt; font-weight: bold; letter-spacing: 2pt; color: #2F6B4F; margin: 0; }
  h1 { font-size: 16pt; margin: 2pt 0 10pt; color: #1F4D38; }
  .info { width: 100%; margin-bottom: 12pt; border-collapse: collapse; }
  .info td { padding: 1pt 0; font-size: 9.5pt; }
  .info .label { width: 80pt; color: #4C5B54; }
  table.data { width: 100%; border-collapse: collapse; }
  table.data th { background: #1F4D38; color: #FFFFFF; text-align: left; padding: 6pt; font-size: 9pt; }
  table.data td { padding: 5pt 6pt; border-bottom: 0.5pt solid #D9E1D6; font-size: 9pt; }
  .num { text-align: right; }
  .total td { font-weight: bold; border-top: 1.2pt solid #1F4D38; border-bottom: 0; }
  .kosong { text-align: center; color: #4C5B54; padding: 14pt; }
  .catatan { margin-top: 14pt; font-size: 8pt; color: #4C5B54; }
</style></head><body>';

$html .= '<p class="merek">JELBANK</p>';
$html .= '<h1>Laporan Setoran Minyak Jelantah</h1>';

$html .= '<table class="info">
  <tr><td class="label">Nama</td><td>: ' . e($akun['nama']) . '</td></tr>
  <tr><td class="label">Email</td><td>: ' . e($akun['email']) . '</td></tr>
  <tr><td class="label">Saldo aktif</td><td>: ' . e(rupiah($akun['saldo'])) . '</td></tr>
  <tr><td class="label">Dicetak</td><td>: ' . e(tanggalIndo(date('Y-m-d'))) . ', ' . e(date('H:i')) . ' WIB</td></tr>
</table>';

$html .= '<table class="data">
  <tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>No. Transaksi</th>
    <th>Jenis</th>
    <th class="num">Volume</th>
    <th class="num">Saldo Masuk</th>
    <th>Status</th>
  </tr>';

$no = 1;
$totalVolume = 0;
$totalSaldo  = 0;

foreach ($daftar as $baris) {
    $totalVolume += (float) $baris['volume'];
    $totalSaldo  += (int) $baris['saldo_masuk'];

    $html .= '<tr>
      <td>' . $no . '</td>
      <td>' . e(tanggalIndo($baris['tanggal'])) . '</td>
      <td>' . e($baris['no_transaksi']) . '</td>
      <td>' . e($baris['nama_jenis']) . '</td>
      <td class="num">' . e(formatLiter($baris['volume'])) . ' L</td>
      <td class="num">' . e(rupiah($baris['saldo_masuk'])) . '</td>
      <td>' . e($baris['status']) . '</td>
    </tr>';
    $no++;
}

if (!$daftar) {
    $html .= '<tr><td colspan="7" class="kosong">Belum ada setoran.</td></tr>';
} else {
    $html .= '<tr class="total">
      <td colspan="4">Total ' . count($daftar) . ' setoran</td>
      <td class="num">' . e(formatLiter($totalVolume)) . ' L</td>
      <td class="num">' . e(rupiah($totalSaldo)) . '</td>
      <td></td>
    </tr>';
}

$html .= '</table>';
$html .= '<p class="catatan">Dokumen ini dibuat otomatis oleh sistem JELBANK (Sistem ATM Minyak Jelantah Berbasis Web).</p>';
$html .= '</body></html>';

// ===== Ubah HTML menjadi PDF =====
$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);

// Setting ukuran dan orientasi kertas
$dompdf->setPaper('A4', 'portrait');

// Rendering dari HTML ke PDF
$dompdf->render();

// Tampilkan PDF di browser (Attachment false). Ganti true kalau ingin langsung diunduh.
$dompdf->stream('laporan-setoran.pdf', ['Attachment' => false]);
exit;
