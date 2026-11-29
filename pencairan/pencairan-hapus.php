<?php
// pencairan-hapus.php
// DELETE (langkah konfirmasi): menanyakan Ya atau Batal sebelum data dihapus.
// Tombol Ya mengirim aksi "hapus" ke pencairan-proses.php.

include __DIR__ . '/../koneksi.php';
include __DIR__ . '/../helper.php';

wajibLogin('../login.php');

$idNasabah = (int) $_SESSION['id_nasabah'];
$id = (int) ($_GET['id'] ?? 0);

// Ambil data yang akan dihapus (hanya milik nasabah yang sedang login)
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

$judul    = 'Hapus metode pencairan';
$subjudul = 'Periksa data di bawah sebelum menghapus.';
$menuAktif = 'pencairan';
include __DIR__ . '/../partial/atas.php';
?>
      <section class="panel form-panel">
        <h2>Ingin menghapus data ini?</h2>

        <dl class="detail-list">
          <div class="detail-row">
            <dt>Metode</dt>
            <dd><?= e($data['metode']) ?></dd>
          </div>
          <div class="detail-row">
            <dt>Nomor</dt>
            <dd><?= e(maskNomor($data['nomor'])) ?></dd>
          </div>
          <div class="detail-row">
            <dt>Status</dt>
            <dd><?= e($data['status']) ?></dd>
          </div>
        </dl>

        <form action="pencairan-proses.php" method="post" class="form-actions">
          <input type="hidden" name="id" value="<?= (int) $data['id_pencairan'] ?>">
          <button type="submit" name="aksi" value="hapus" class="btn btn-danger">Ya, hapus</button>
          <button type="submit" name="aksi" value="batal" class="btn btn-secondary">Batal</button>
        </form>
      </section>

<?php include __DIR__ . '/../partial/bawah.php'; ?>
