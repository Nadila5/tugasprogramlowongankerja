<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$koneksi = mysqli_connect("localhost", "root", "", "db_lowongan");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");

function e($t) {
    return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8');
}

// Prepared statement aman untuk SELECT maupun INSERT/UPDATE/DELETE
function query($sql, $data = array()) {
    global $koneksi;
    $stmt = mysqli_prepare($koneksi, $sql);
    if (!$stmt) {
        return false;
    }

    if (!empty($data)) {
        $types = str_repeat('s', count($data));
        $params = array($types);
        foreach ($data as $k => $v) {
            $params[] = &$data[$k];
        }
        call_user_func_array(array($stmt, 'bind_param'), $params);
    }

    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);
    if ($result !== false) {
        mysqli_stmt_close($stmt);
        return $result;
    }

    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $affected;
}

// Wajib login dulu sebelum masuk web
$halamanSekarang = basename($_SERVER['SCRIPT_NAME']);
if (!isset($_SESSION['user']) && !in_array($halamanSekarang, array('login.php', 'registrasi.php'))) {
    header('Location: login.php');
    exit;
}
function badgeStatus($status) {
    $cls = 'badge-diproses';
    if ($status === 'Diterima') {
        $cls = 'badge-diterima';
    } elseif ($status === 'Ditolak') {
        $cls = 'badge-ditolak';
    }
    return '<span class="badge-status ' . $cls . '">' . e($status) . '</span>';
}