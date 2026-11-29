<?php
// pencairan.php
// READ: menampilkan semua metode pencairan milik nasabah yang sedang login.
// Dari halaman ini nasabah bisa menuju Tambah, Ubah, dan Hapus.

include __DIR__ . '/../koneksi.php';
include __DIR__ . '/../helper.php';

wajibLogin('../login.php');

$idNasabah = (int) $_SESSION['id_nasabah'];

// Metode utama ditampilkan paling atas
$sql = "SELECT id_pencairan, metode, nomor, status FROM tb_pencairan
        WHERE id_nasabah = ?
        ORDER BY (status = 'Utama') DESC, id_pencairan ASC";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'i', $idNasabah);
mysqli_stmt_execute($stmt);
$daftar = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$judul    = 'Metode pencairan';
$subjudul = 'Kelola rekening bank dan e-wallet untuk mencairkan saldo.';
$menuAktif = 'pencairan';
include __DIR__ . '/../partial/atas.php';
?>
      <?= tampilPesan() ?>

      <section class="panel">
        <div class="panel-head">
          <h2>Daftar metode</h2>
          <a href="pencairan-entry.php" class="btn btn-primary">Tambah metode</a>
        </div>
        <div class="table-wrap">
          <table class="table-stack">
            <thead>
              <tr>
                <th>Metode</th>
                <th>Nomor</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!$daftar): ?>
                <tr class="empty-row"><td colspan="4">Belum ada metode pencairan. Klik Tambah metode untuk mulai.</td></tr>
              <?php endif; ?>
              <?php foreach ($daftar as $data): ?>
                <tr>
                  <td data-label="Metode"><?= e($data['metode']) ?></td>
                  <td data-label="Nomor"><?= e(maskNomor($data['nomor'])) ?></td>
                  <td data-label="Status"><span class="status"><?= e($data['status']) ?></span></td>
                  <td class="action-links">
                    <a class="edit" href="pencairan-edit.php?id=<?= (int) $data['id_pencairan'] ?>">Ubah</a>
                    <a class="delete" href="pencairan-hapus.php?id=<?= (int) $data['id_pencairan'] ?>"
                       data-id="<?= (int) $data['id_pencairan'] ?>" data-proses="pencairan-proses.php">Hapus</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>

<?php include __DIR__ . '/../partial/bawah.php'; ?>
