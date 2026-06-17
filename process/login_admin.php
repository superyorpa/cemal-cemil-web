<?php

session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/login.php');
    exit;
}

$namaAdmin = trim($_POST['nama_admin'] ?? '');
$password = $_POST['password'] ?? '';

if ($namaAdmin === '' || $password === '') {
    $_SESSION['login_error'] = 'Username dan password wajib diisi.';
    header('Location: ../admin/login.php');
    exit;
}

if (!$conn) {
    $_SESSION['login_error'] = 'Koneksi database belum tersedia.';
    header('Location: ../admin/login.php');
    exit;
}

$stmt = mysqli_prepare($conn, 'SELECT id_admin, nama_admin, email, password FROM admin WHERE nama_admin = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 's', $namaAdmin);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$admin = mysqli_fetch_assoc($result);

$passwordValid = false;

if ($admin) {
    $storedPassword = $admin['password'];
    $passwordValid = password_verify($password, $storedPassword) || hash_equals($storedPassword, $password);
}

if (!$admin || !$passwordValid) {
    $_SESSION['login_error'] = 'Username atau password salah.';
    header('Location: ../admin/login.php');
    exit;
}

session_regenerate_id(true);
$_SESSION['admin_id'] = $admin['id_admin'];
$_SESSION['admin_name'] = $admin['nama_admin'];
$_SESSION['admin_email'] = $admin['email'] ?? '';

header('Location: ../admin/dashboard/index.php');
exit;
