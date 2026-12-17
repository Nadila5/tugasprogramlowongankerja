</main>
<!-- SIDEBAR -->
<aside class="col-lg-3">
  <div class="kotak">
    <h5>Kategori Pekerjaan</h5>
    <?php
    $k = query("SELECT * FROM kategori ORDER BY nama ASC");
    if ($k) {
        while ($r = mysqli_fetch_assoc($k)) {
    ?>
      <div><a href="index.php?kategori=<?php echo (int)$r['id']; ?>"><?php echo e($r['nama']); ?></a></div>
    <?php
        }
    }
    ?>
  </div>

 <?php if (file_exists(__DIR__ . '/img/karirhub-ref.jpg')) { ?>
  <div class="sidebar-foto">
    <img src="img/karirhub-ref.jpg" alt="Referensi tampilan portal lowongan kerja">
    <small><strong>Info &amp; Panduan:</strong> Cek kategori di atas atau buka menu garis tiga untuk memantau status lamaran.</small>
  </div>
<?php } ?>
</aside>
</div>
</div>

<footer class="kaki">
  &copy; <?php echo date('Y'); ?> Portal Lowongan Kerja. All rights reserved.
</footer>

<script>
function toggleDrawer() {
  document.getElementById('drawerMenu').classList.toggle('show');
  document.getElementById('drawerOverlay').classList.toggle('show');
}
</script>
</body>
</html>