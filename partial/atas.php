<?php
// partial/atas.php
// Bagian atas yang sama untuk halaman di folder pencairan dan setoran:
// <head>, sidebar, dan judul halaman.
// Variabel yang harus diisi halaman pemanggil:
//   $judul dan $subjudul = teks judul halaman
//   $menuAktif           = 'setoran' atau 'pencairan', menandai menu yang sedang dibuka
$menuAktif = $menuAktif ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($judul) ?> - JELBANK</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../style/style.css">
</head>
<body>

  <div class="dash">
    <aside class="sidebar">
      <a href="../index.php" class="logo">JELBANK</a>
      <nav class="side-nav" aria-label="Menu dashboard">
        <a href="../dashboard.php#ringkasan">Ringkasan</a>
        <a href="../dashboard.php#setor">Setor minyak</a>
        <a href="../dashboard.php#struk">Struk terakhir</a>
        <a href="../setoran/setoran.php"<?= $menuAktif === 'setoran' ? ' class="active"' : '' ?>>Riwayat setoran</a>
        <a href="../pencairan/pencairan.php"<?= $menuAktif === 'pencairan' ? ' class="active"' : '' ?>>Metode pencairan</a>
      </nav>
      <a href="../logout.php" class="side-logout">Keluar</a>
    </aside>

    <main class="dash-main">
      <header class="dash-top">
        <div>
          <h1><?= e($judul) ?></h1>
          <p><?= e($subjudul) ?></p>
        </div>
        <div class="user-chip">
          <span class="avatar" aria-hidden="true"><?= e(buatInisial($_SESSION['nama'])) ?></span>
          <span><?= e($_SESSION['nama']) ?></span>
        </div>
      </header>

