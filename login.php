<?php
require 'config.php';
$pesan = '';

if (isset($_POST['login'])) {
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $pesan = 'Masukkan email dan password yang valid.';
    } else {
        $res = query("SELECT * FROM users WHERE email = ?", array($email));
        $u = $res ? mysqli_fetch_assoc($res) : null;

        if ($u && password_verify($password, $u['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = $u;
            header('Location: ' . ($u['role'] == 'admin' ? 'admin.php' : 'index.php'));
            exit;
        }

        // Mode tugas: jika email belum ada, buat akun pelamar otomatis
        if (!$u) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = query("INSERT INTO users (nama,email,password) VALUES (?,?,?)", array($email, $email, $hash));
            if ($ins !== false) {
                $resBaru = query("SELECT * FROM users WHERE email = ?", array($email));
                $uBaru = $resBaru ? mysqli_fetch_assoc($resBaru) : null;
                if ($uBaru && $uBaru['role'] == 'pelamar') {
                    session_regenerate_id(true);
                    $_SESSION['user'] = $uBaru;
                    header('Location: index.php');
                    exit;
                }
            }
            $pesan = 'Gagal membuat akun baru.';
        } else {
            $pesan = 'Password salah.';
        }
    }
}

$judul = 'Login';
require 'header.php';
if (isset($_GET['baru'])) {
    echo '<div class="alert alert-success">Registrasi berhasil. Silakan login.</div>';
}
if ($pesan) {
    echo '<div class="alert alert-danger">' . e($pesan) . '</div>';
}
?>
<form method="post">
  <label for="loginEmail">Email</label>
  <input type="email" id="loginEmail" name="email" required>

  <label for="loginPassword">Password</label>
  <div class="password-wrapper">
    <input type="password" id="loginPassword" name="password" required>
    <button type="button" class="toggle-password" onclick="togglePass('loginPassword', this)" aria-label="Tampilkan atau sembunyikan password" aria-pressed="false">
      <!-- Mata terbuka -->
      <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
        <circle cx="12" cy="12" r="3"></circle>
      </svg>
      <!-- Mata dicoret -->
      <svg class="icon-eye-off is-hidden" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
        <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
        <line x1="1" y1="1" x2="23" y2="23"></line>
      </svg>
    </button>
  </div>

  <button type="submit" class="btn btn-primary" name="login">Login</button>
</form>
<p class="mt-3">Belum punya akun? <a href="registrasi.php">Registrasi dulu di sini</a></p>
<?php require 'footer.php'; ?>
<script>
function togglePass(id, btn) {
  const inp = document.getElementById(id);
  if (!inp) return;

  const showPass = inp.type === 'password';
  inp.type = showPass ? 'text' : 'password';
  btn.setAttribute('aria-pressed', showPass ? 'true' : 'false');

  const eye = btn.querySelector('.icon-eye');
  const eyeOff = btn.querySelector('.icon-eye-off');
  if (eye && eyeOff) {
    eye.classList.toggle('is-hidden', showPass);
    eyeOff.classList.toggle('is-hidden', !showPass);
  }
}
</script>