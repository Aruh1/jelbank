<?php
// pencairan-edit.php
// UPDATE: form untuk mengubah satu metode pencairan.
// Data dikirim ke pencairan-proses.php dengan aksi "edit".

include __DIR__ . '/../koneksi.php';
include __DIR__ . '/../helper.php';

wajibLogin('../login.php');

$idNasabah = (int) $_SESSION['id_nasabah'];
$id = (int) ($_GET['id'] ?? 0);

// Ambil data lama. Syarat id_nasabah memastikan nasabah hanya bisa mengubah datanya sendiri.
$sql = 'SELECT id_pencairan, metode, nomor, status FROM tb_pencairan
        WHERE id_pencairan = ? AND id_nasabah = ?';
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $id, $idNasabah);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    setPesan('error', 'Data metode pencairan tidak ditemukan.');
    header('Location: pencairan.php');
    exit;
}

// Kalau validasi gagal, tampilkan isian yang tadi diketik. Kalau tidak, tampilkan data dari database.
$lama = ambilLama();
$form = [
    'metode' => $lama['metode'] ?? $data['metode'],
    'nomor'  => $lama['nomor']  ?? $data['nomor'],
    'status' => $lama['status'] ?? $data['status'],
];

$judul    = 'Ubah metode pencairan';
$subjudul = 'Perbarui data rekening bank atau e-wallet.';
$menuAktif = 'pencairan';
include __DIR__ . '/../partial/atas.php';
?>
      <?= tampilPesan() ?>

      <section class="panel form-panel">
        <form action="pencairan-proses.php" method="post">
          <input type="hidden" name="aksi" value="edit">
          <input type="hidden" name="id" value="<?= (int) $data['id_pencairan'] ?>">

          <div class="field">
            <label for="metode">Metode</label>
            <select id="metode" name="metode" required>
              <?= opsiMetode($form['metode']) ?>
            </select>
          </div>
          <div class="field">
            <label for="nomor">Nomor rekening / HP</label>
            <input type="text" id="nomor" name="nomor" maxlength="30" value="<?= e($form['nomor']) ?>" required>
          </div>
          <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
              <option value="Aktif" <?= $form['status'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
              <option value="Utama" <?= $form['status'] === 'Utama' ? 'selected' : '' ?>>Utama</option>
            </select>
            <span class="field-hint">Hanya satu metode yang bisa menjadi Utama.</span>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan perubahan</button>
            <a href="pencairan.php" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </section>

<?php include __DIR__ . '/../partial/bawah.php'; ?>
