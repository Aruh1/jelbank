<?php
// setoran-edit.php
// UPDATE: form untuk mengubah jenis minyak dan volume satu setoran.
// Data dikirim ke setoran-proses.php dengan aksi "edit".

include __DIR__ . '/../koneksi.php';
include __DIR__ . '/../helper.php';

wajibLogin('../login.php');

$idNasabah = (int) $_SESSION['id_nasabah'];
$id = (int) ($_GET['id'] ?? 0);

// Ambil data lama. Syarat id_nasabah memastikan nasabah hanya bisa mengubah setorannya sendiri.
$sql = 'SELECT id_setoran, id_jenis, no_transaksi, volume, saldo_masuk, tanggal, status
        FROM tb_setoran WHERE id_setoran = ? AND id_nasabah = ?';
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $id, $idNasabah);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    setPesan('error', 'Data setoran tidak ditemukan.');
    header('Location: setoran.php');
    exit;
}

$daftarJenis = ambilJenisMinyak($koneksi);

// Kalau validasi gagal, tampilkan isian yang tadi diketik. Kalau tidak, tampilkan data dari database.
$lama = ambilLama();
$form = [
    'jenis'  => $lama['jenis']  ?? $data['id_jenis'],
    'volume' => $lama['volume'] ?? formatLiter($data['volume']),
];
// Kolom volume bertipe number, jadi desimal memakai titik
$form['volume'] = str_replace(',', '.', (string) $form['volume']);

$judul     = 'Ubah setoran';
$subjudul  = 'Perbarui jenis minyak dan volume setoran.';
$menuAktif = 'setoran';
include __DIR__ . '/../partial/atas.php';
?>
      <?= tampilPesan() ?>

      <section class="panel form-panel">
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
            <dt>Saldo masuk saat ini</dt>
            <dd><?= e(rupiah($data['saldo_masuk'])) ?></dd>
          </div>
        </dl>

        <form action="setoran-proses.php" method="post">
          <input type="hidden" name="aksi" value="edit">
          <input type="hidden" name="id" value="<?= (int) $data['id_setoran'] ?>">

          <div class="field">
            <label for="jenis">Jenis minyak</label>
            <select id="jenis" name="jenis" required>
              <?= opsiJenis($daftarJenis, $form['jenis']) ?>
            </select>
          </div>
          <div class="field">
            <label for="volume">Volume (liter)</label>
            <input type="number" id="volume" name="volume" min="0.5" max="100" step="0.5" value="<?= e($form['volume']) ?>" required>
            <span class="field-hint">Saldo masuk dihitung ulang dengan harga per liter saat ini, lalu saldo akunmu ikut disesuaikan.</span>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan perubahan</button>
            <a href="setoran.php" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </section>

<?php include __DIR__ . '/../partial/bawah.php'; ?>
