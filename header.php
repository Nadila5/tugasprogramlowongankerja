<?php
if (!isset($judul) || $judul === '') {
    $judul = 'Beranda';
}
$daftarStatusUser = array();
if (isset($_SESSION['user']['id'])) {
    $resDrawer = query(
        "SELECT w.posisi, a.status FROM lamaran a JOIN lowongan w ON w.id = a.lowongan_id WHERE a.user_id = ? ORDER BY a.id DESC LIMIT 10",
        array((int)$_SESSION['user']['id'])
    );
    if ($resDrawer) {
        while ($rowD = mysqli_fetch_assoc($resDrawer)) {
            $daftarStatusUser[] = $rowD;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($judul); ?> - Portal Lowongan Kerja</title>
  <link href="css/bootstrap.css" rel="stylesheet">
  <link href="css/style.css?v=2" rel="stylesheet">
</head>
<body>
<!-- SIDEBAR DRAWER MENU -->
<div class="drawer-overlay" id="drawerOverlay" onclick="toggleDrawer()"></div>
<aside class="drawer-menu" id="drawerMenu">
  <div class="drawer-header">
    <strong>Menu Portal</strong>
    <button type="button" class="drawer-close" onclick="toggleDrawer()" aria-label="Tutup menu">&times;</button>
  </div>

  <div class="drawer-nav">
    <a href="index.php">Pengumuman Lowongan</a>
    <a href="kategori.php">Kategori Pekerjaan</a>
    <a href="lamaran.php?view=riwayat">Riwayat Lamaran Saya</a>
    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') { ?>
      <a href="admin.php">Dashboard Admin</a>
    <?php } ?>
  </div>

  <hr>
  <h6>Status Lamaran Saya</h6>
  <?php if (!isset($_SESSION['user'])) { ?>
    <p class="text-muted" style="font-size:13px;">Silakan <a href="login.php">login</a> untuk melihat status lamaran Anda.</p>
  <?php } elseif (count($daftarStatusUser) === 0) { ?>
    <p class="text-muted" style="font-size:13px;">Belum ada lamaran yang dikirim.</p>
  <?php } else { ?>
    <?php foreach ($daftarStatusUser as $ds) { ?>
      <div class="drawer-status-item">
        <div><strong><?php echo e($ds['posisi']); ?></strong></div>
        <div class="mt-1"><?php echo badgeStatus($ds['status']); ?></div>
      </div>
    <?php } ?>
    <a href="lamaran.php?view=riwayat" style="font-size:13px;font-weight:600;">Lihat semua riwayat &rarr;</a>
  <?php } ?>

  <hr>
  <div class="drawer-nav">
    <?php if (isset($_SESSION['user'])) { ?>
      <a href="logout.php" style="color:#842029;">Logout (<?php echo e($_SESSION['user']['nama']); ?>)</a>
    <?php } else { ?>
      <a href="registrasi.php">Registrasi</a>
      <a href="login.php">Login</a>
    <?php } ?>
  </div>
</aside>

<!-- HEADER / HEADING -->
<header class="kepala">
  <div class="container">
    <div class="kepala-judul">
      <button type="button" class="btn-hamburger" onclick="toggleDrawer()" aria-label="Buka menu">&#9776;</button>
      <h2><img src="img/logo.png" width="50" alt="Logo"> Portal Lowongan Kerja</h2>
    </div>
    <nav>
      <a href="index.php">Pengumuman</a>
      <a href="kategori.php">Kategori</a>
      <a href="lamaran.php?view=riwayat">Riwayat Lamaran</a>
      <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') { ?>
        <a href="admin.php">Dashboard Admin</a>
      <?php } ?>
      <?php if (!isset($_SESSION['user'])) { ?>
        <a href="registrasi.php">Registrasi</a>
        <a href="login.php">Login</a>
      <?php } ?>
    </nav>
  </div>
</header>
<!-- BODY -->
<div class="container mt-3">
  <div class="row">
    <!-- ISI KONTEN -->
    <main class="col-lg-9">
      <div class="kotak">
        <h3><?php echo e($judul); ?></h3>