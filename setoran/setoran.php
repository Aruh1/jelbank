<?php
// setoran.php
// READ: menampilkan semua setoran milik nasabah yang sedang login.
// Dari halaman ini nasabah bisa menuju Tambah, Ubah, Hapus, dan Cetak PDF.

include __DIR__ . '/../koneksi.php';
include __DIR__ . '/../helper.php';

wajibLogin('../login.php');

$idNasabah = (int) $_SESSION['id_nasabah'];

// Setoran terbaru di atas (JOIN ke tb_jenis_minyak untuk nama jenisnya)
$sql = "SELECT s.id_setoran, s.tanggal, s.no_transaksi, COALESCE(j.nama_jenis, '-') AS nama_jenis,
               s.volume, s.saldo_masuk, s.status
        FROM tb_setoran s
        LEFT JOIN tb_jenis_minyak j ON s.id_jenis = j.id_jenis
        WHERE s.id_nasabah = ?
        ORDER BY s.tanggal DESC, s.id_setoran DESC";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'i', $idNasabah);
mysqli_stmt_execute($stmt);
$daftar = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

// Total untuk baris ringkasan di bawah tabel
$totalVolume = 0;
$totalSaldo  = 0;
foreach ($daftar as $data) {
    $totalVolume += (float) $data['volume'];
    $totalSaldo  += (int) $data['saldo_masuk'];
}

$judul     = 'Riwayat setoran';
$subjudul  = 'Kelola setoran minyak jelantah yang sudah kamu simpan.';
$menuAktif = 'setoran';
include __DIR__ . '/../partial/atas.php';
?>
      <?= tampilPesan() ?>

      <section class="panel">
        <div class="panel-head">
          <h2>Daftar setoran</h2>
          <div class="panel-actions">
            <?php if ($daftar): ?>
              <a href="setoran-cetak.php" target="_blank" rel="noopener" class="btn btn-secondary">Cetak PDF</a>
            <?php endif; ?>
            <a href="setoran-entry.php" class="btn btn-primary">Tambah setoran</a>
          </div>
        </div>
        <div class="table-wrap">
          <table class="table-stack">
            <thead>
              <tr>
                <th>Tanggal</th>
                <th>No. transaksi</th>
                <th>Jenis</th>
                <th class="num">Volume</th>
                <th class="num">Saldo masuk</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!$daftar): ?>
                <tr class="empty-row"><td colspan="7">Belum ada setoran. Klik Tambah setoran untuk mulai.</td></tr>
              <?php endif; ?>
              <?php foreach ($daftar as $data): ?>
                <?php $hargaLiter = ($data['volume'] > 0) ? round($data['saldo_masuk'] / $data['volume']) : 0; ?>
                <tr>
                  <td data-label="Tanggal"><?= e(tanggalIndo($data['tanggal'])) ?></td>
                  <td data-label="No. transaksi"><?= e($data['no_transaksi']) ?></td>
                  <td data-label="Jenis"><?= e($data['nama_jenis']) ?></td>
                  <td class="num" data-label="Volume"><?= e(formatLiter($data['volume'])) ?> L</td>
                  <td class="num" data-label="Saldo masuk"><?= e(rupiah($data['saldo_masuk'])) ?></td>
                  <td data-label="Status"><span class="status"><?= e($data['status']) ?></span></td>
                  <td class="action-links">
                    <button type="button" class="btn-detail"
                            data-tanggal="<?= e(tanggalIndo($data['tanggal'])) ?>"
                            data-no="<?= e($data['no_transaksi']) ?>"
                            data-jenis="<?= e($data['nama_jenis']) ?>"
                            data-volume="<?= e(formatLiter($data['volume'])) ?> liter"
                            data-harga="<?= e(rupiah($hargaLiter)) ?>"
                            data-saldo="<?= e(rupiah($data['saldo_masuk'])) ?>"
                            data-status="<?= e($data['status']) ?>">Detail</button>
                    <a class="edit" href="setoran-edit.php?id=<?= (int) $data['id_setoran'] ?>">Ubah</a>
                    <a class="delete" href="setoran-hapus.php?id=<?= (int) $data['id_setoran'] ?>"
                       data-id="<?= (int) $data['id_setoran'] ?>" data-proses="setoran-proses.php"
                       data-label="setoran <?= e($data['no_transaksi']) ?>">Hapus</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php if ($daftar): ?>
          <p class="table-total">
            Total <?= count($daftar) ?> setoran: <strong><?= e(formatLiter($totalVolume)) ?> liter</strong>
            dan <strong><?= e(rupiah($totalSaldo)) ?></strong>
          </p>
        <?php endif; ?>
      </section>

<?php include __DIR__ . '/../partial/bawah.php'; ?>
