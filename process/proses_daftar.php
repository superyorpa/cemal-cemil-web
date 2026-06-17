<?php

session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../users/register.php');
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($nama === '' || $username === '' || $email === '' || $password === '') {
    $_SESSION['register_error'] = 'Semua field wajib diisi.';
    header('Location: ../users/register.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['register_error'] = 'Format email tidak valid.';
    header('Location: ../users/register.php');
    exit;
}

if (strlen($password) < 6) {
    $_SESSION['register_error'] = 'Password minimal 6 karakter.';
    header('Location: ../users/register.php');
    exit;
}

if (!$conn) {
    $_SESSION['register_error'] = 'Koneksi database belum tersedia.';
    header('Location: ../users/register.php');
    exit;
}

$checkStmt = mysqli_prepare($conn, 'SELECT id_pelanggan FROM pelanggan WHERE username = ? OR email = ? LIMIT 1');
mysqli_stmt_bind_param($checkStmt, 'ss', $username, $email);
mysqli_stmt_execute($checkStmt);
$existing = mysqli_fetch_assoc(mysqli_stmt_get_result($checkStmt));

if ($existing) {
    $_SESSION['register_error'] = 'Username atau email sudah terdaftar.';
    header('Location: ../users/register.php');
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($conn, 'INSERT INTO pelanggan (email, password, nama_pelanggan, username) VALUES (?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'ssss', $email, $hashedPassword, $nama, $username);

if (!mysqli_stmt_execute($stmt)) {
    $_SESSION['register_error'] = 'Registrasi gagal. Silakan coba lagi.';
    header('Location: ../users/register.php');
    exit;
}

$_SESSION['login_success'] = 'Registrasi berhasil. Silakan login.';
header('Location: ../users/login.php');
exit;
