<?php

session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../users/login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
<<<<<<< HEAD

if ($username === '' || $password === '') {
    $_SESSION['login_error'] = 'Username dan password wajib diisi.';
    header('Location: ../users/login.php');
=======
$redirect = trim($_POST['redirect'] ?? '../users/index.php');

function login_redirect_target($target)
{
    if ($target === '' || preg_match('/^[a-z][a-z0-9+.-]*:/i', $target) || str_starts_with($target, '//')) {
        return '../users/index.php';
    }

    $target = ltrim($target);

    if ($target === 'index.php' || str_starts_with($target, 'index.php?') || str_starts_with($target, 'index.php#')) {
        return '../users/' . $target;
    }

    if (str_starts_with($target, 'users/') || str_starts_with($target, 'pages/')) {
        return '../' . $target;
    }

    return $target;
}

function login_page_with_redirect($target)
{
    return '../users/login.php?redirect=' . rawurlencode(login_redirect_target($target));
}

$redirect = login_redirect_target($redirect);

if ($username === '' || $password === '') {
    $_SESSION['login_error'] = 'Username dan password wajib diisi.';
    header('Location: ' . login_page_with_redirect($redirect));
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
    exit;
}

if (!$conn) {
    $_SESSION['login_error'] = 'Koneksi database belum tersedia.';
<<<<<<< HEAD
    header('Location: ../users/login.php');
=======
    header('Location: ' . login_page_with_redirect($redirect));
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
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
<<<<<<< HEAD
    header('Location: ../users/login.php');
=======
    header('Location: ' . login_page_with_redirect($redirect));
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
    exit;
}

session_regenerate_id(true);
$_SESSION['pelanggan_id'] = $pelanggan['id_pelanggan'];
$_SESSION['pelanggan_name'] = $pelanggan['nama_pelanggan'];
$_SESSION['pelanggan_username'] = $pelanggan['username'];
$_SESSION['pelanggan_email'] = $pelanggan['email'];

<<<<<<< HEAD
header('Location: ../users/index.php');
=======
header('Location: ' . $redirect);
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
exit;
