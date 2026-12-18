<?php
require 'config.php';
$pesan = '';
$namaInput = '';
$emailInput = '';

if (isset($_POST['daftar'])) {
    $namaInput = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $emailInput = isset($_POST['email']) ? strtolower(trim($_POST['email'])) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($namaInput === '' || !filter_var($emailInput, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $pesan = 'Isi nama, email yang benar, dan password minimal 6 karakter.';
    } else {
        $cek = query("SELECT id FROM users WHERE email = ?", array($emailInput));
        if ($cek && mysqli_num_rows($cek) > 0) {
            $pesan = 'Email sudah terdaftar. Silakan login.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = query(
                "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'pelamar')",
                array($namaInput, $emailInput, $hash)
            );
            if ($ins !== false) {
                header('Location: login.php?baru=1');
                exit;
            }
            $pesan = 'Gagal mendaftarkan akun. Coba lagi.';
        }
    }
}

$judul = 'Registrasi';
require 'header.php';
if (isset($_GET['belum'])) { echo '<div class="alert alert-warning">Email belum terdaftar. Silakan registrasi dulu.</div>'; }
if ($pesan !== '') {
    echo '<div class="alert alert-danger">' . e($pesan) . '</div>';
}
?>
<form method="post">
  <label>Nama lengkap</label>
  <input type="text" name="nama" value="<?php echo e($namaInput); ?>" required>

  <label>Email</label>
  <input type="email" name="email" value="<?php echo e($emailInput); ?>" required>

  <label>Password</label>
  <input type="password" name="password" minlength="6" required>

  <button class="btn btn-primary" name="daftar">Daftar</button>
</form>
<?php require 'footer.php'; ?>
