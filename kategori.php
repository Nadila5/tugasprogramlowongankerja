<?php
require 'config.php';
$judul = 'Kategori Pekerjaan';
require 'header.php';

$hasil = query("SELECT k.id, k.nama, COUNT(l.id) AS jumlah FROM kategori k LEFT JOIN lowongan l ON l.kategori_id = k.id GROUP BY k.id, k.nama ORDER BY k.nama ASC");
?>
<table class="table">
  <tr>
    <th>Kategori</th>
    <th>Jumlah lowongan</th>
  </tr>
  <?php
  if ($hasil && mysqli_num_rows($hasil) > 0) {
      while ($r = mysqli_fetch_assoc($hasil)) {
  ?>
    <tr>
      <td><a href="index.php?kategori=<?php echo (int)$r['id']; ?>"><?php echo e($r['nama']); ?></a></td>
      <td><?php echo (int)$r['jumlah']; ?></td>
    </tr>
  <?php
      }
  } else {
      echo '<tr><td colspan="2">Belum ada kategori pekerjaan.</td></tr>';
  }
  ?>
</table>
<?php require 'footer.php'; ?>