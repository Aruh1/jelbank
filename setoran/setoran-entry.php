<?php
// setoran-entry.php
// CREATE: form untuk menambah setoran baru.
// Data dikirim ke setoran-proses.php dengan aksi "simpan".

include __DIR__ . '/../koneksi.php';
include __DIR__ . '/../helper.php';

wajibLogin('../login.php');

$daftarJenis = ambilJenisMinyak($koneksi);

// Isian lama kalau validasi di setoran-proses.php gagal
$lama = ambilLama() + ['jenis' => 0, 'volume' => ''];

$judul     = 'Tambah setoran';
$subjudul  = 'Catat setoran minyak jelantah baru. Saldo masuk dihitung otomatis.';
$menuAktif = 'setoran';
include __DIR__ . '/../partial/atas.php';
?>
      <?= tampilPesan() ?>

      <section class="panel form-panel">
        <form action="setoran-proses.php" method="post">
          <input type="hidden" name="aksi" value="simpan">

          <div class="field">
            <label for="jenis">Jenis minyak</label>
            <select id="jenis" name="jenis" required>
              <?= opsiJenis($daftarJenis, $lama['jenis']) ?>
            </select>
          </div>
          <div class="field">
            <label for="volume">Volume (liter)</label>
            <input type="number" id="volume" name="volume" min="0.5" max="100" step="0.5" placeholder="Contoh: 2" value="<?= e($lama['volume']) ?>" required>
            <span class="field-hint">Saldo masuk dihitung dari volume dikali harga per liter.</span>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="setoran.php" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </section>

<?php include __DIR__ . '/../partial/bawah.php'; ?>
