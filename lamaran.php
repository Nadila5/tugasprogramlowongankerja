<?php
require 'config.php';
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$uid = (int)$_SESSION['user']['id'];
$pesanSukses = '';
$pesanError = '';
$pendidikanDiizinkan = array('SMA/SMK', 'D3', 'S1', 'S2');

$idLowonganDipilih = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$lowonganDipilih = null;

if ($idLowonganDipilih > 0) {
    $cekLowongan = query(
        "SELECT l.id, l.posisi, l.tempat, k.nama AS kategori FROM lowongan l JOIN kategori k ON k.id = l.kategori_id WHERE l.id = ?",
        array($idLowonganDipilih)
    );
    if ($cekLowongan && mysqli_num_rows($cekLowongan) > 0) {
        $lowonganDipilih = mysqli_fetch_assoc($cekLowongan);
    } else {
        $pesanError = 'Lowongan tidak ditemukan. Silakan pilih lowongan dari halaman pengumuman.';
    }
}

$bisaIsiForm = ($lowonganDipilih !== null);

if ($bisaIsiForm && isset($_POST['kirim'])) {
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $alamat = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';
    $noHP = isset($_POST['noHP']) ? trim($_POST['noHP']) : '';
    $pendidikan = isset($_POST['pendidikan']) ? trim($_POST['pendidikan']) : '';

    if ($nama === '' || $alamat === '' || $noHP === '') {
        $pesanError = 'Nama, alamat, dan nomor HP wajib diisi.';
    } elseif (!in_array($pendidikan, $pendidikanDiizinkan, true)) {
        $pesanError = 'Pilihan pendidikan terakhir tidak valid.';
    } else {
      $aturan = array('cv' => array('pdf'), 'ijazah' => array('pdf'), 'foto' => array('jpg','jpeg','png'));
$berkas = array();
foreach ($aturan as $f => $boleh) {
    $ext = isset($_FILES[$f]) ? strtolower(pathinfo($_FILES[$f]['name'], PATHINFO_EXTENSION)) : '';
    if (!in_array($ext, $boleh) || $_FILES[$f]['error'] != 0 || $_FILES[$f]['size'] > 2097152) {
        die("File $f salah format atau lebih dari 2 MB. Klik Back lalu ulangi.");
    }
    $berkas[$f] = uniqid($f . '_', true) . '.' . $ext;
}
        $ins = query(
            "INSERT INTO lamaran (user_id, lowongan_id, nama, alamat, noHP, pendidikan) VALUES (?, ?, ?, ?, ?, ?)",
            array($uid, (int)$lowonganDipilih['id'], $nama, $alamat, $noHP, $pendidikan)
        );
        $idLamaran = mysqli_insert_id($koneksi);
if ($idLamaran > 0) {
    $folder = __DIR__ . '/uploads';
    if (!is_dir($folder)) { mkdir($folder); }
    foreach ($berkas as $f => $namaFile) {
        if (move_uploaded_file($_FILES[$f]['tmp_name'], "$folder/$namaFile")) {
            query("UPDATE lamaran SET $f = ? WHERE id = ?", array($namaFile, $idLamaran));
        }
    }
}

        if ($ins !== false) {
            $jsonPath = __DIR__ . '/data.json';
            $lama = array();
            if (file_exists($jsonPath)) {
                $decoded = json_decode(file_get_contents($jsonPath), true);
                if (is_array($decoded)) {
                    $lama = $decoded;
                }
            }
            $lama[] = array(
                'user_id' => $uid,
                'lowongan_id' => (int)$lowonganDipilih['id'],
                'nama' => $nama,
                'alamat' => $alamat,
                'noHP' => $noHP,
                'pendidikan' => $pendidikan
            );
            file_put_contents($jsonPath, json_encode($lama, JSON_PRETTY_PRINT), LOCK_EX);
            $pesanSukses = 'Lamaran berhasil dikirim untuk posisi ' . $lowonganDipilih['posisi'] . '.';
        } else {
            $pesanError = 'Gagal mengirim lamaran ke database.';
        }
    }
}

$judul = $bisaIsiForm ? 'Formulir Lamaran' : 'Riwayat Lamaran Saya';
require 'header.php';

if ($pesanSukses !== '') {
    echo '<div class="alert alert-success">' . e($pesanSukses) . '</div>';
}
if ($pesanError !== '') {
    echo '<div class="alert alert-danger">' . e($pesanError) . '</div>';
}

if ($bisaIsiForm) {
?>
<div class="alert alert-light border mb-3">
  <div><strong>Posisi:</strong> <?php echo e($lowonganDipilih['posisi']); ?></div>
  <div><strong>Instansi:</strong> <?php echo e($lowonganDipilih['tempat']); ?></div>
  <div><strong>Kategori:</strong> <?php echo e($lowonganDipilih['kategori']); ?></div>
</div>

<form method="post" enctype="multipart/form-data">
  <label>Nama pelamar</label>
  <input type="text" name="nama" required>

  <label>Alamat</label>
  <textarea name="alamat" required></textarea>

  <label>Nomor HP</label>
  <input type="tel" name="noHP" maxlength="16" required>

  <label>Pendidikan terakhir</label>
  <select name="pendidikan" required>
    <?php foreach ($pendidikanDiizinkan as $p) { ?>
      <option value="<?php echo e($p); ?>"><?php echo e($p); ?></option>
    <?php } ?>
  </select>
  <label>CV (PDF, maks. 2 MB)</label><input type="file" name="cv" accept=".pdf" required>
<label>Ijazah (PDF, maks. 2 MB)</label><input type="file" name="ijazah" accept=".pdf" required>
<label>Pas foto (JPG/PNG, maks. 2 MB)</label><input type="file" name="foto" accept=".jpg,.jpeg,.png" required>

  <button class="btn btn-primary" name="kirim">Kirim lamaran</button>
  <a class="btn btn-secondary" href="index.php">Kembali ke lowongan</a>
</form>

<h5 class="mt-4">Riwayat lamaran saya</h5>
<?php } else { ?>
  <p class="text-muted">Untuk mengirim lamaran baru, pilih lowongan lalu klik <strong>Lamar Sekarang</strong> pada halaman pengumuman.</p>
  <div class="mb-3">
    <a class="btn btn-sm btn-primary" href="index.php">Cari &amp; Pilih Lowongan</a>
  </div>
<?php } ?>

<table class="table">
  <tr>
    <th>Posisi</th>
    <th>Instansi</th>
    <th>Status</th>
  </tr>
  <?php
 
  $riwayat = query(
      "SELECT w.posisi, w.tempat, a.status FROM lamaran a JOIN lowongan w ON w.id = a.lowongan_id WHERE a.user_id = ? ORDER BY a.id DESC",
      array($uid)
  );
  if ($riwayat && mysqli_num_rows($riwayat) > 0) {
      while ($r = mysqli_fetch_assoc($riwayat)) {
  ?>
    <tr>
      <td><?php echo e($r['posisi']); ?></td>
      <td><?php echo e($r['tempat']); ?></td>
      <td><?php echo badgeStatus($r['status']); ?></td>
    </tr>
  <?php
      }
  } else {
      echo '<tr><td colspan="3">Belum ada riwayat lamaran.</td></tr>';
  }
  ?>
</table>
<?php require 'footer.php'; ?>