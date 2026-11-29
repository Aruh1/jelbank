<?php
// setoran-hapus.php
// DELETE (langkah konfirmasi): menanyakan Ya atau Batal sebelum setoran dihapus.
// Tombol Ya mengirim aksi "hapus" ke setoran-proses.php.

include __DIR__ . '/../koneksi.php';
include __DIR__ . '/../helper.php';

wajibLogin('../login.php');

$idNasabah = (int) $_SESSION['id_nasabah'];
$id = (int) ($_GET['id'] ?? 0);

// Ambil data yang akan dihapus (hanya milik nasabah yang sedang login)
$sql = "SELECT s.id_setoran, s.tanggal, s.no_transaksi, COALESCE(j.nama_jenis, '-') AS nama_jenis,
               s.volume, s.saldo_masuk
        FROM tb_setoran s
        LEFT JOIN tb_jenis_minyak j ON s.id_jenis = j.id_jenis
        WHERE s.id_setoran = ? AND s.id_nasabah = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $id, $idNasabah);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    setPesan('error', 'Data setoran tidak ditemukan.');
    header('Location: setoran.php');
    exit;
}

$judul     = 'Hapus setoran';
$subjudul  = 'Periksa data di bawah sebelum menghapus.';
$menuAktif = 'setoran';
include __DIR__ . '/../partial/atas.php';
?>
      <section class="panel form-panel">
        <h2>Ingin menghapus data ini?</h2>

        <dl class="detail-list">
          <div class="detail-row">
            <dt>No. transaksi</dt>
            <dd><?= e($data['no_transaksi']) ?></dd>
          </div>
          <div class="detail-row">
            <dt>Tanggal</dt>
            <dd><?= e(tanggalIndo($data['tanggal'])) ?></dd>
          </div>
          <div class="detail-row">
            <dt>Jenis</dt>
            <dd><?= e($data['nama_jenis']) ?></dd>
          </div>
          <div class="detail-row">
            <dt>Volume</dt>
            <dd><?= e(formatLiter($data['volume'])) ?> liter</dd>
          </div>
          <div class="detail-row">
            <dt>Saldo masuk</dt>
            <dd><?= e(rupiah($data['saldo_masuk'])) ?></dd>
          </div>
        </dl>

        <p class="field-hint">Saldo akunmu berkurang <?= e(rupiah($data['saldo_masuk'])) ?> kalau setoran ini dihapus.</p>

        <form action="setoran-proses.php" method="post" class="form-actions">
          <input type="hidden" name="id" value="<?= (int) $data['id_setoran'] ?>">
          <button type="submit" name="aksi" value="hapus" class="btn btn-danger">Ya, hapus</button>
          <button type="submit" name="aksi" value="batal" class="btn btn-secondary">Batal</button>
        </form>
      </section>

<?php include __DIR__ . '/../partial/bawah.php'; ?>
