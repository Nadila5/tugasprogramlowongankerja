<?php
require 'config.php';
$judul = 'Pengumuman Lowongan';
require 'header.php';

$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$kat = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;

$uid = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : 0;
$statusPerLowongan = array();
if ($uid > 0) {
    $resStatus = query(
        "SELECT lowongan_id, status FROM lamaran WHERE user_id = ? ORDER BY id DESC",
        array($uid)
    );
    if ($resStatus) {
        while ($st = mysqli_fetch_assoc($resStatus)) {
            $lid = (int)$st['lowongan_id'];
            if (!isset($statusPerLowongan[$lid])) {
                $statusPerLowongan[$lid] = $st['status'];
            }
        }
    }
}

$sql = "SELECT l.*, k.nama AS kategori FROM lowongan l JOIN kategori k ON k.id = l.kategori_id WHERE (l.posisi LIKE ? OR l.tempat LIKE ?)";
$data = array("%" . $cari . "%", "%" . $cari . "%");

if ($kat > 0) {
    $sql .= " AND k.id = ?";
    $data[] = $kat;
}
$sql .= " ORDER BY l.id DESC";

$hasil = query($sql, $data);
$jumlahHasil = $hasil ? mysqli_num_rows($hasil) : 0;

$bannerAda = file_exists(__DIR__ . '/img/banner.jpg');
?>

    <div class="hero-loker">
  <img src="img/kiri.svg" alt="">
  <div>
    <h2>Temukan pekerjaan sesuai jurusanmu</h2>
    <p>Cari lowongan, kirim lamaran, dan pantau statusnya.</p>
  </div>
  <img src="img/kanan.svg" alt="">
</div>
<form class="cari" method="get">
  <?php if ($kat > 0) { ?>
    <input type="hidden" name="kategori" value="<?php echo $kat; ?>">
  <?php } ?>
  <input type="text" name="cari" list="saran" autocomplete="off" placeholder="Cari posisi atau perusahaan" value="<?php echo e($cari); ?>">
  <datalist id="saran">
    <?php
    $s = query("SELECT posisi AS kata FROM lowongan UNION SELECT tempat AS kata FROM lowongan");
    if ($s) {
        while ($x = mysqli_fetch_assoc($s)) {
            echo '<option value="' . e($x['kata']) . '"></option>';
        }
    }
    ?>
  </datalist>
  <button type="submit">Cari</button>
</form>

<p>
  Menampilkan <b><?php echo (int)$jumlahHasil; ?></b> lowongan pekerjaan
  <?php if ($cari !== '' || $kat > 0) { ?>
    &middot; <a href="index.php">Reset filter</a>
  <?php } ?>
</p>

<?php
if ($hasil && $jumlahHasil > 0) {
    while ($r = mysqli_fetch_assoc($hasil)) {
        $idLow = (int)$r['id'];
        $sudahMelamar = isset($statusPerLowongan[$idLow]);

        $slugKategori = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', (string)$r['kategori']));
        $slugKategori = trim($slugKategori, '-');
        $pathGambarKat = 'img/' . $slugKategori . '.jpg';
        $adaGambarKat = ($slugKategori !== '' && file_exists(__DIR__ . '/' . $pathGambarKat));

        $kataInstansi = preg_split('/\s+/', trim((string)$r['tempat']));
        $inisial = '';
        foreach ($kataInstansi as $kt) {
            if ($kt !== '') {
                $inisial .= strtoupper(substr($kt, 0, 1));
            }
            if (strlen($inisial) >= 2) {
                break;
            }
        }
        if ($inisial === '') {
            $inisial = 'PK';
        }
?>
  <div class="kartu">
    <div class="kartu-top">
      <div class="kartu-info-kiri">
        <?php if ($adaGambarKat) { ?>
          <img class="thumb-lowongan" src="<?php echo e($pathGambarKat); ?>" alt="<?php echo e($r['kategori']); ?>">
        <?php } else { ?>
          <div class="thumb-inisial" aria-hidden="true"><?php echo e($inisial); ?></div>
        <?php } ?>
        <div>
          <h5><?php echo e($r['posisi']); ?></h5>
          <div><strong>Instansi:</strong> <?php echo e($r['tempat']); ?></div>
          <small>Kategori: <?php echo e($r['kategori']); ?></small>
        </div>
      </div>
      <div class="menu-titik">
        <button type="button" class="btn-titik" aria-label="Opsi lowongan" onclick="toggleMenuTitik(this)">&#8942;</button>
        <div class="dropdown-titik">
          <?php if ($sudahMelamar) { ?>
            <div>Status lamaran: <?php echo badgeStatus($statusPerLowongan[$idLow]); ?></div>
            <a href="lamaran.php?view=riwayat">Cek riwayat lamaran</a>
          <?php } else { ?>
            <div>Status lamaran: <b>Belum melamar</b></div>
            <a href="lamaran.php?id=<?php echo $idLow; ?>">Lamar posisi ini</a>
          <?php } ?>
        </div>
      </div>
    </div>
    <p class="mt-2"><?php echo e($r['keterangan']); ?></p>
    <a class="btn btn-primary" href="lamaran.php?id=<?php echo $idLow; ?>">Lamar Sekarang</a>
  </div>
<?php
    }
} else {
    echo '<div class="alert alert-info">Tidak ada lowongan yang sesuai dengan pencarian atau kategori yang dipilih.</div>';
}
?>

<script>
function toggleMenuTitik(btn) {
  var menu = btn.nextElementSibling;
  document.querySelectorAll('.dropdown-titik.show').forEach(function (el) {
    if (el !== menu) {
      el.classList.remove('show');
    }
  });
  menu.classList.toggle('show');
}

document.addEventListener('click', function (e) {
  if (!e.target.closest('.menu-titik')) {
    document.querySelectorAll('.dropdown-titik.show').forEach(function (el) {
      el.classList.remove('show');
    });
  }
});
</script>
<?php require 'footer.php'; ?>