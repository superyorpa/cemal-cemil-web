<?php

session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../users/login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['login_error'] = 'Username dan password wajib diisi.';
    header('Location: ../users/login.php');
    exit;
}

if (!$conn) {
    $_SESSION['login_error'] = 'Koneksi database belum tersedia.';
    header('Location: ../users/login.php');
    exit;
}

$stmt = mysqli_prepare($conn, 'SELECT id_pelanggan, email, password, nama_pelanggan, username FROM pelanggan WHERE username = ? OR email = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'ss', $username, $username);
mysqli_stmt_execute($stmt);
$pelanggan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$passwordValid = false;

if ($pelanggan) {
    $storedPassword = $pelanggan['password'];
    $passwordValid = password_verify($password, $storedPassword) || hash_equals($storedPassword, $password);
}

if (!$pelanggan || !$passwordValid) {
    $_SESSION['login_error'] = 'Username/email atau password salah.';
    header('Location: ../users/login.php');
    exit;
}

session_regenerate_id(true);
$_SESSION['pelanggan_id'] = $pelanggan['id_pelanggan'];
$_SESSION['pelanggan_name'] = $pelanggan['nama_pelanggan'];
$_SESSION['pelanggan_username'] = $pelanggan['username'];
$_SESSION['pelanggan_email'] = $pelanggan['email'];

header('Location: ../users/index.php');
exit;
