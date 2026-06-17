<?php

require_once __DIR__ . '/../users/includes/auth.php';
require_once __DIR__ . '/../config/database.php';

require_pelanggan_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../users/profile.php');
    exit;
}

$idPelanggan = current_pelanggan_id();
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$noHp = trim($_POST['no_hp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$password = $_POST['password'] ?? '';
$passwordConfirm = $_POST['password_confirm'] ?? '';

if ($nama === '' || $email === '') {
    $_SESSION['profile_error'] = 'Nama dan email wajib diisi.';
    header('Location: ../users/profile.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['profile_error'] = 'Format email tidak valid.';
    header('Location: ../users/profile.php');
    exit;
}

if ($password !== '' && strlen($password) < 6) {
    $_SESSION['profile_error'] = 'Password baru minimal 6 karakter.';
    header('Location: ../users/profile.php');
    exit;
}

if ($password !== '' && $password !== $passwordConfirm) {
    $_SESSION['profile_error'] = 'Konfirmasi password tidak sama.';
    header('Location: ../users/profile.php');
    exit;
}

if (!$conn) {
    $_SESSION['profile_error'] = 'Koneksi database belum tersedia.';
    header('Location: ../users/profile.php');
    exit;
}

$checkStmt = mysqli_prepare($conn, 'SELECT id_pelanggan FROM pelanggan WHERE email = ? AND id_pelanggan <> ? LIMIT 1');
mysqli_stmt_bind_param($checkStmt, 'si', $email, $idPelanggan);
mysqli_stmt_execute($checkStmt);

if (mysqli_fetch_assoc(mysqli_stmt_get_result($checkStmt))) {
    $_SESSION['profile_error'] = 'Email sudah dipakai pelanggan lain.';
    header('Location: ../users/profile.php');
    exit;
}

if ($password !== '') {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, 'UPDATE pelanggan SET nama_pelanggan = ?, email = ?, no_hp = ?, alamat = ?, password = ? WHERE id_pelanggan = ?');
    mysqli_stmt_bind_param($stmt, 'sssssi', $nama, $email, $noHp, $alamat, $hashedPassword, $idPelanggan);
} else {
    $stmt = mysqli_prepare($conn, 'UPDATE pelanggan SET nama_pelanggan = ?, email = ?, no_hp = ?, alamat = ? WHERE id_pelanggan = ?');
    mysqli_stmt_bind_param($stmt, 'ssssi', $nama, $email, $noHp, $alamat, $idPelanggan);
}

if (!mysqli_stmt_execute($stmt)) {
    $_SESSION['profile_error'] = 'Profile gagal diperbarui.';
    header('Location: ../users/profile.php');
    exit;
}

$_SESSION['pelanggan_name'] = $nama;
$_SESSION['pelanggan_email'] = $email;
$_SESSION['profile_success'] = 'Profile berhasil diperbarui.';

header('Location: ../users/profile.php');
exit;
