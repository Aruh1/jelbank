<?php
// pencairan-entry.php
// CREATE: form untuk menambah metode pencairan baru.
// Data dikirim ke pencairan-proses.php dengan aksi "simpan".

include __DIR__ . '/../koneksi.php';
include __DIR__ . '/../helper.php';

wajibLogin('../login.php');

// Isian lama kalau validasi di pencairan-proses.php gagal
$lama = ambilLama() + ['metode' => '', 'nomor' => '', 'status' => 'Aktif'];

$judul    = 'Tambah metode pencairan';
$subjudul = 'Isi data rekening bank atau e-wallet barumu.';
$menuAktif = 'pencairan';
include __DIR__ . '/../partial/atas.php';
?>
      <?= tampilPesan() ?>

      <section class="panel form-panel">
        <form action="pencairan-proses.php" method="post">
          <input type="hidden" name="aksi" value="simpan">

          <div class="field">
            <label for="metode">Metode</label>
            <select id="metode" name="metode" required>
              <?= opsiMetode($lama['metode']) ?>
            </select>
          </div>
          <div class="field">
            <label for="nomor">Nomor rekening / HP</label>
            <input type="text" id="nomor" name="nomor" maxlength="30" placeholder="Contoh: 1234567890" value="<?= e($lama['nomor']) ?>" required>
            <span class="field-hint">Isi nomor rekening bank atau nomor HP e-wallet.</span>
          </div>
          <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
              <option value="Aktif" <?= $lama['status'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
              <option value="Utama" <?= $lama['status'] === 'Utama' ? 'selected' : '' ?>>Utama</option>
            </select>
            <span class="field-hint">Hanya satu metode yang bisa menjadi Utama.</span>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="pencairan.php" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </section>

<?php include __DIR__ . '/../partial/bawah.php'; ?>
