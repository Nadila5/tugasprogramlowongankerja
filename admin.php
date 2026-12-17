<?php
require 'config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$pesanSukses = '';
$pesanError = '';
$statusDiizinkan = array('Diproses', 'Diterima', 'Ditolak');

if (isset($_POST['status'])) {
    $idLamaran = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $statusBaru = isset($_POST['status']) ? $_POST['status'] : '';

    if ($idLamaran > 0 && in_array($statusBaru, $statusDiizinkan, true)) {
        $upd = query("UPDATE lamaran SET status = ? WHERE id = ?", array($statusBaru, $idLamaran));
        if ($upd !== false) {
            $pesanSukses = 'Status lamaran berhasil diperbarui.';
        } else {
            $pesanError = 'Gagal memperbarui status lamaran.';
        }
    } else {
        $pesanError = 'Data status lamaran tidak valid.';
    }
}

if (isset($_POST['tambah'])) {
    $kategoriId = isset($_POST['kategori']) ? (int)$_POST['kategori'] : 0;
    $posisi = isset($_POST['posisi']) ? trim($_POST['posisi']) : '';
    $tempat = isset($_POST['tempat']) ? trim($_POST['tempat']) : '';
    $keterangan = isset($_POST['keterangan']) ? trim($_POST['keterangan']) : '';

    if ($kategoriId <= 0 || $posisi === '' || $tempat === '' || $keterangan === '') {
        $pesanError = 'Semua field tambah lowongan wajib diisi.';
    } else {
        $ins = query(
            "INSERT INTO lowongan (kategori_id, posisi, tempat, keterangan) VALUES (?, ?, ?, ?)",
            array($kategoriId, $posisi, $tempat, $keterangan)
        );
        if ($ins !== false) {
            $pesanSukses = 'Lowongan baru berhasil ditambahkan.';
        } else {
            $pesanError = 'Gagal menambahkan lowongan baru.';
        }
    }
}

$judul = 'Dashboard Admin';
require 'header.php';

if ($pesanSukses !== '') {
    echo '<div class="alert alert-success">' . e($pesanSukses) . '</div>';
}
if ($pesanError !== '') {
    echo '<div class="alert alert-danger">' . e($pesanError) . '</div>';
}

function jumlah($sql) {
    $res = query($sql);
    if (!$res) {
        return 0;
    }
    $r = mysqli_fetch_row($res);
    return $r ? (int)$r[0] : 0;
}
?>
<p>
  Pelamar terdaftar: <b><?php echo jumlah("SELECT COUNT(*) FROM users WHERE role='pelamar'"); ?></b>,
  lowongan: <b><?php echo jumlah("SELECT COUNT(*) FROM lowongan"); ?></b>,
  lamaran masuk: <b><?php echo jumlah("SELECT COUNT(*) FROM lamaran"); ?></b>
</p>

<h5>Data lamaran</h5>
<div class="table-responsive">
  <table class="table">
    <tr>
      <th>Nama</th>
      <th>Alamat</th>
      <th>No HP</th>
      <th>Pendidikan</th>
      <th>Posisi</th>
      <th>Status</th>
    </tr>
    <?php
    $h = query("SELECT a.*, w.posisi FROM lamaran a JOIN lowongan w ON w.id = a.lowongan_id ORDER BY a.id DESC");
    if ($h) {
        while ($r = mysqli_fetch_assoc($h)) {
    ?>
      <tr>
        <td><?php echo e($r['nama']); ?><br>
<?php foreach (array('cv','ijazah','foto') as $f) { if (!empty($r[$f])) { ?>
  <a href="uploads/<?php echo e($r[$f]); ?>" target="_blank"><?php echo $f; ?></a>
<?php } } ?></td>
        <td><?php echo e($r['alamat']); ?></td>
        <td><?php echo e($r['noHP']); ?></td>
        <td><?php echo e($r['pendidikan']); ?></td>
        <td><?php echo e($r['posisi']); ?></td>
        <td>
          <form method="post">
            <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
            <select name="status" onchange="this.form.submit()">
              <?php foreach ($statusDiizinkan as $s) { ?>
                <option value="<?php echo e($s); ?>" <?php if ($r['status'] === $s) echo 'selected'; ?>><?php echo e($s); ?></option>
              <?php } ?>
            </select>
          </form>
        </td>
      </tr>
    <?php
        }
    }
    ?>
  </table>
</div>

<h5>Tambah lowongan</h5>
<form method="post">
  <select name="kategori" required>
    <option value="">- Pilih Kategori -</option>
    <?php
    $k = query("SELECT * FROM kategori ORDER BY nama ASC");
    if ($k) {
        while ($rk = mysqli_fetch_assoc($k)) {
            echo '<option value="' . (int)$rk['id'] . '">' . e($rk['nama']) . '</option>';
        }
    }
    ?>
  </select>
  <input type="text" name="posisi" placeholder="Posisi" required>
  <input type="text" name="tempat" placeholder="Nama instansi/perusahaan" required>
  <textarea name="keterangan" placeholder="Persyaratan" required></textarea>
  <button class="btn btn-primary" name="tambah">Tambah lowongan</button>
</form>
<?php require 'footer.php'; ?>