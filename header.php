<?php
require_once 'db.php'; cek_login();
$page = basename($_SERVER['PHP_SELF']);
$menu = ['barang.php' => '📦 Daftar Barang', 'transaksi.php' => '🧾 Riwayat Transaksi', 'statistik.php' => '📊 Statistik Penjualan'];
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($judul) ?> - Warung</title><link rel="stylesheet" href="style.css"></head>
<body>
<aside class="sidebar">
  <div class="brand">🏪 Warung</div>
  <nav>
    <?php foreach ($menu as $f => $t): ?>
      <a href="<?= $f ?>" class="<?= $page === $f ? 'active' : '' ?>"><?= $t ?></a>
    <?php endforeach; ?>
  </nav>
  <a href="logout.php" class="logout">Keluar (<?= h($_SESSION['admin']) ?>)</a>
</aside>
<main class="content">
<h1><?= h($judul) ?></h1>
