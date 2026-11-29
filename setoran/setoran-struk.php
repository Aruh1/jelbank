<?php
// setoran-struk.php
// Mencetak struk satu setoran menjadi file PDF (tombol "Unduh struk" di dashboard).
// Alamat: setoran-struk.php?id=ID_SETORAN

include __DIR__ . '/../koneksi.php';
include __DIR__ . '/../helper.php';

use Dompdf\Dompdf;
use Dompdf\Options;

wajibLogin('../login.php');

if (!muatDompdf()) {
    setPesan('error', 'Library dompdf belum terpasang. Jalankan "composer require dompdf/dompdf" di folder project, '
        . 'atau ekstrak dompdf_2-0-3.zip ke folder dompdf.');
    header('Location: setoran.php');
    exit;
}

$idNasabah = (int) $_SESSION['id_nasabah'];
$id = (int) ($_GET['id'] ?? 0);

// Hanya setoran milik nasabah yang sedang login
$sql = "SELECT s.tanggal, s.no_transaksi, COALESCE(j.nama_jenis, '-') AS nama_jenis,
               s.volume, s.saldo_masuk, s.status, n.nama
        FROM tb_setoran s
        JOIN tb_nasabah n ON s.id_nasabah = n.id_nasabah
        LEFT JOIN tb_jenis_minyak j ON s.id_jenis = j.id_jenis
        WHERE s.id_setoran = ? AND s.id_nasabah = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $id, $idNasabah);
mysqli_stmt_execute($stmt);
$struk = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$struk) {
    setPesan('error', 'Data setoran tidak ditemukan.');
    header('Location: setoran.php');
    exit;
}

$hargaLiter = ($struk['volume'] > 0) ? round($struk['saldo_masuk'] / $struk['volume']) : 0;

$html = '<html><head><meta charset="UTF-8"><style>
  body { font-family: "DejaVu Sans", sans-serif; font-size: 9.5pt; color: #16302A; }
  .merek { text-align: center; font-size: 13pt; font-weight: bold; letter-spacing: 3pt; color: #1F4D38; margin: 0; }
  .sub { text-align: center; font-size: 8.5pt; color: #4C5B54; margin: 2pt 0 10pt; }
  hr { border: 0; border-top: 1pt dashed #4C5B54; margin: 8pt 0; }
  table { width: 100%; border-collapse: collapse; }
  td { padding: 3pt 0; vertical-align: top; }
  td.nilai { text-align: right; }
  .total td { font-size: 11pt; font-weight: bold; color: #1F4D38; padding-top: 6pt; }
  .pusat { text-align: center; font-size: 8.5pt; color: #4C5B54; margin: 4pt 0 0; }
</style></head><body>';

$html .= '<p class="merek">JELBANK</p>';
$html .= '<p class="sub">Struk Setoran Minyak Jelantah</p>';
$html .= '<hr>';
$html .= '<table>
  <tr><td>Nasabah</td><td class="nilai">' . e($struk['nama']) . '</td></tr>
  <tr><td>Tanggal</td><td class="nilai">' . e(tanggalIndo($struk['tanggal'])) . '</td></tr>
  <tr><td>Jenis</td><td class="nilai">' . e($struk['nama_jenis']) . '</td></tr>
  <tr><td>Volume</td><td class="nilai">' . e(formatLiter($struk['volume'])) . ' Liter</td></tr>
  <tr><td>Harga / Liter</td><td class="nilai">' . e(rupiah($hargaLiter)) . '</td></tr>
  <tr><td>Status</td><td class="nilai">' . e($struk['status']) . '</td></tr>
</table>';
$html .= '<hr>';
$html .= '<table><tr class="total"><td>Saldo masuk</td><td class="nilai">' . e(rupiah($struk['saldo_masuk'])) . '</td></tr></table>';
$html .= '<hr>';
$html .= '<p class="pusat">No. Transaksi ' . e($struk['no_transaksi']) . '</p>';
$html .= '<p class="pusat">Terima kasih sudah menyetor minyak jelantah.</p>';
$html .= '</body></html>';

$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A6', 'portrait');
$dompdf->render();
$dompdf->stream('struk-' . $struk['no_transaksi'] . '.pdf', ['Attachment' => false]);
exit;
