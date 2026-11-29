<?php
include __DIR__ . '/koneksi.php';
include __DIR__ . '/helper.php';

// Halaman ini hanya untuk nasabah yang sudah login
wajibLogin('login.php');

$idNasabah = (int) $_SESSION['id_nasabah'];

// ===== Ambil data dari database (READ) =====

// 1. Nama dan saldo nasabah yang sedang login
$stmt = mysqli_prepare($koneksi, 'SELECT nama, saldo FROM tb_nasabah WHERE id_nasabah = ?');
mysqli_stmt_bind_param($stmt, 'i', $idNasabah);
mysqli_stmt_execute($stmt);
$akun = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$akun) {
    // Akun sudah tidak ada di database (misalnya dihapus lewat phpMyAdmin)
    header('Location: logout.php');
    exit;
}

$nama    = $akun['nama'];
$inisial = buatInisial($nama);
$saldo   = $akun['saldo'];

// 2. Ringkasan: total liter dan jumlah transaksi
$sql = 'SELECT COALESCE(SUM(volume), 0) AS total_liter, COUNT(*) AS jumlah
        FROM tb_setoran WHERE id_nasabah = ?';
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'i', $idNasabah);
mysqli_stmt_execute($stmt);
$ringkas = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// 3. Lima setoran terbaru, yang terbaru di atas (JOIN ke tb_jenis_minyak untuk nama jenisnya).
//    Daftar lengkap ada di halaman setoran/setoran.php.
$sql = "SELECT s.id_setoran, s.tanggal, s.no_transaksi, COALESCE(j.nama_jenis, '-') AS nama_jenis,
               s.volume, s.saldo_masuk, s.status
        FROM tb_setoran s
        LEFT JOIN tb_jenis_minyak j ON s.id_jenis = j.id_jenis
        WHERE s.id_nasabah = ?
        ORDER BY s.tanggal DESC, s.id_setoran DESC
        LIMIT 5";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'i', $idNasabah);
mysqli_stmt_execute($stmt);
$riwayat = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

// Setoran paling atas = struk terakhir
$struk = $riwayat ? $riwayat[0] : null;

// 4. Metode pencairan (yang utama ditampilkan paling atas)
$sql = "SELECT metode, nomor, status FROM tb_pencairan
        WHERE id_nasabah = ?
        ORDER BY (status = 'Utama') DESC, id_pencairan ASC";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'i', $idNasabah);
mysqli_stmt_execute($stmt);
$daftarMetode = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

// 5. Jenis minyak untuk pilihan di form setor
$jenisMinyak = ambilJenisMinyak($koneksi);

// Isian lama kalau form setor di bawah gagal divalidasi oleh setoran-proses.php
$lama = ambilLama() + ['jenis' => 0, 'volume' => ''];

// 6. Jumlah data untuk widget (jumlah baris di tiap tabel)
$jumlahSetoran   = (int) $ringkas['jumlah'];      // tb_setoran milik nasabah ini
$jumlahPencairan = count($daftarMetode);          // tb_pencairan milik nasabah ini
$jumlahJenis     = count($jenisMinyak);           // tb_jenis_minyak
$hasil = mysqli_query($koneksi, 'SELECT COUNT(*) AS jumlah FROM tb_nasabah');
$jumlahNasabah   = (int) mysqli_fetch_assoc($hasil)['jumlah'];   // tb_nasabah
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - JELBANK</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style/style.css">
</head>
<body>

  <div class="dash">
    <aside class="sidebar">
      <a href="index.php" class="logo">JELBANK</a>
      <nav class="side-nav" aria-label="Menu dashboard">
        <a href="#ringkasan">Ringkasan</a>
        <a href="#setor">Setor minyak</a>
        <a href="#struk">Struk terakhir</a>
        <a href="setoran/setoran.php">Riwayat setoran</a>
        <a href="pencairan/pencairan.php">Metode pencairan</a>
      </nav>
      <a href="logout.php" class="side-logout">Keluar</a>
    </aside>

    <main class="dash-main">
      <header class="dash-top">
        <div>
          <h1>Halo, <?= e($nama) ?></h1>
          <p>Ringkasan setoran minyak jelantahmu.</p>
        </div>
        <div class="user-chip">
          <span class="avatar" aria-hidden="true"><?= e($inisial) ?></span>
          <span><?= e($nama) ?></span>
        </div>
      </header>

      <?= tampilPesan() ?>

      <div class="summary" id="ringkasan">
        <div class="balance">
          <div>
            <p class="balance-label">Saldo aktif</p>
            <p class="balance-amount"><?= e(rupiah($saldo)) ?></p>
          </div>
          <a href="#setor" class="btn btn-primary">Setor minyak</a>
        </div>
        <div class="panel">
          <p class="stat-label">Total setoran</p>
          <p class="stat-value"><?= e(formatLiter($ringkas['total_liter'])) ?> liter</p>
        </div>
        <div class="panel">
          <p class="stat-label">Jumlah transaksi</p>
          <p class="stat-value"><?= (int) $ringkas['jumlah'] ?> kali</p>
        </div>
      </div>

      <!-- Widget: jumlah data pada tabel -->
      <section class="widgets" id="widget" aria-label="Jumlah data">
        <a href="setoran/setoran.php" class="widget widget-setoran">
          <span class="widget-label">Data setoran</span>
          <span class="widget-value"><?= $jumlahSetoran ?></span>
          <span class="widget-note">Setoran milikmu. Kelola</span>
        </a>
        <a href="pencairan/pencairan.php" class="widget widget-pencairan">
          <span class="widget-label">Metode pencairan</span>
          <span class="widget-value"><?= $jumlahPencairan ?></span>
          <span class="widget-note">Metode milikmu. Kelola</span>
        </a>
        <div class="widget widget-jenis">
          <span class="widget-label">Jenis minyak</span>
          <span class="widget-value"><?= $jumlahJenis ?></span>
          <span class="widget-note">Tersedia untuk disetor</span>
        </div>
        <div class="widget widget-nasabah">
          <span class="widget-label">Nasabah</span>
          <span class="widget-value"><?= $jumlahNasabah ?></span>
          <span class="widget-note">Terdaftar di JELBANK</span>
        </div>
      </section>

      <div class="dash-grid">
        <section class="panel" id="setor">
          <h2>Setor minyak jelantah</h2>
          <!-- CREATE setoran: dikirim ke setoran/setoran-proses.php -->
          <form action="setoran/setoran-proses.php" method="post">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="dari" value="dashboard">
            <div class="field">
              <label for="jenis">Jenis minyak</label>
              <select id="jenis" name="jenis" required>
                <?= opsiJenis($jenisMinyak, $lama['jenis']) ?>
              </select>
            </div>
            <div class="field">
              <label for="volume">Volume (liter)</label>
              <input type="number" id="volume" name="volume" min="0.5" max="100" step="0.5" placeholder="Contoh: 2" value="<?= e($lama['volume']) ?>" required>
              <span class="field-hint">Saldo dihitung otomatis dari volume dan harga per liter.</span>
            </div>
            <button type="submit" name="setor" class="btn btn-primary">Setor sekarang</button>
          </form>
        </section>

        <section class="panel" id="struk">
          <h2>Struk terakhir</h2>
          <?php if ($struk): ?>
            <?php $hargaLiter = ($struk['volume'] > 0) ? round($struk['saldo_masuk'] / $struk['volume']) : 0; ?>
            <div class="receipt">
              <div class="receipt-header">
                <span>Struk Setoran</span>
                <span class="receipt-status"><?= e($struk['status']) ?></span>
              </div>
              <dl class="receipt-body">
                <div class="receipt-row">
                  <dt>Tanggal</dt>
                  <dd><?= e(tanggalIndo($struk['tanggal'])) ?></dd>
                </div>
                <div class="receipt-row">
                  <dt>Jenis</dt>
                  <dd><?= e($struk['nama_jenis']) ?></dd>
                </div>
                <div class="receipt-row">
                  <dt>Volume</dt>
                  <dd><?= e(formatLiter($struk['volume'])) ?> Liter</dd>
                </div>
                <div class="receipt-row">
                  <dt>Harga / Liter</dt>
                  <dd><?= e(rupiah($hargaLiter)) ?></dd>
                </div>
              </dl>
              <div class="receipt-total">
                <span>Saldo masuk</span>
                <span class="receipt-amount"><?= e(rupiah($struk['saldo_masuk'])) ?></span>
              </div>
              <div class="receipt-footer">No. Transaksi <?= e($struk['no_transaksi']) ?></div>
            </div>
            <div class="panel-action">
              <a href="setoran/setoran-struk.php?id=<?= (int) $struk['id_setoran'] ?>" target="_blank" rel="noopener" class="btn btn-secondary">Unduh struk</a>
            </div>
          <?php else: ?>
            <p class="empty-text">Belum ada struk. Setoran pertamamu akan muncul di sini.</p>
          <?php endif; ?>
        </section>
      </div>

      <section class="panel" id="riwayat">
        <div class="panel-head">
          <h2>Riwayat setoran</h2>
          <div class="panel-actions">
            <?php if ($riwayat): ?>
              <a href="setoran/setoran-cetak.php" target="_blank" rel="noopener" class="btn btn-secondary">Cetak PDF</a>
            <?php endif; ?>
            <a href="setoran/setoran.php" class="btn btn-secondary">Kelola setoran</a>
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
              </tr>
            </thead>
            <tbody>
              <?php if (!$riwayat): ?>
                <tr class="empty-row"><td colspan="6">Belum ada setoran.</td></tr>
              <?php endif; ?>
              <?php foreach ($riwayat as $baris): ?>
                <tr>
                  <td data-label="Tanggal"><?= e(tanggalIndo($baris['tanggal'])) ?></td>
                  <td data-label="No. transaksi"><?= e($baris['no_transaksi']) ?></td>
                  <td data-label="Jenis"><?= e($baris['nama_jenis']) ?></td>
                  <td class="num" data-label="Volume"><?= e(formatLiter($baris['volume'])) ?> L</td>
                  <td class="num" data-label="Saldo masuk"><?= e(rupiah($baris['saldo_masuk'])) ?></td>
                  <td data-label="Status"><span class="status"><?= e($baris['status']) ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php if ($jumlahSetoran > count($riwayat)): ?>
          <p class="table-total">Menampilkan <?= count($riwayat) ?> setoran terbaru dari <?= $jumlahSetoran ?>. <a href="setoran/setoran.php">Lihat semua</a></p>
        <?php endif; ?>
      </section>

      <section class="panel" id="pencairan">
        <div class="panel-head">
          <h2>Metode pencairan saldo</h2>
          <a href="pencairan/pencairan.php" class="btn btn-secondary">Kelola metode</a>
        </div>
        <div class="table-wrap">
          <table class="table-stack">
            <thead>
              <tr>
                <th>Metode</th>
                <th>Nomor</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!$daftarMetode): ?>
                <tr class="empty-row"><td colspan="3">Belum ada metode pencairan.</td></tr>
              <?php endif; ?>
              <?php foreach ($daftarMetode as $metode): ?>
                <tr>
                  <td data-label="Metode"><?= e($metode['metode']) ?></td>
                  <td data-label="Nomor"><?= e(maskNomor($metode['nomor'])) ?></td>
                  <td data-label="Status"><span class="status"><?= e($metode['status']) ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>

  <div class="toast-container" id="toastContainer" aria-live="polite"></div>

  <script src="js/dashboard.js" defer></script>
</body>
</html>
