<?php

require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$action = $_POST['action'] ?? '';

function redirect_ulasan($target)
{
    header('Location: ' . $target);
    exit;
}

if (!$conn) {
    $_SESSION['ulasan_flash'] = 'Koneksi database belum tersedia.';
    redirect_ulasan('../users/index.php#ulasan');
}

if ($action === 'create') {
    require_once __DIR__ . '/../users/includes/auth.php';
    require_pelanggan_login();

    $idPelanggan = current_pelanggan_id();
    $namaPelanggan = current_pelanggan_name();
    $isiUlasan = trim($_POST['isi_ulasan'] ?? '');

    if ($isiUlasan === '') {
        $_SESSION['ulasan_flash'] = 'Ulasan tidak boleh kosong.';
        redirect_ulasan('../users/index.php#ulasan');
    }

    $stmt = mysqli_prepare($conn, 'INSERT INTO ulasan (id_pelanggan, nama_pelanggan, isi_ulasan) VALUES (?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'iss', $idPelanggan, $namaPelanggan, $isiUlasan);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['ulasan_flash'] = 'Ulasan berhasil dikirim dan menunggu dipilih admin.';
        redirect_ulasan('../users/index.php#ulasan');
    }

    $_SESSION['ulasan_flash'] = 'Ulasan gagal dikirim.';
    redirect_ulasan('../users/index.php#ulasan');
}

require_once __DIR__ . '/../admin/includes/auth.php';
require_admin_login();

if ($action === 'toggle') {
    $idUlasan = (int) ($_POST['id_ulasan'] ?? 0);
    $isVisible = (int) ($_POST['is_visible'] ?? 0);

    if ($idUlasan > 0) {
        $stmt = mysqli_prepare($conn, 'UPDATE ulasan SET is_visible = ? WHERE id_ulasan = ?');
        mysqli_stmt_bind_param($stmt, 'ii', $isVisible, $idUlasan);
        mysqli_stmt_execute($stmt);
        $_SESSION['ulasan_admin_flash'] = $isVisible ? 'Ulasan ditampilkan di home.' : 'Ulasan disembunyikan dari home.';
    }

    redirect_ulasan('../admin/ulasan/index.php');
}

if ($action === 'delete') {
    $idUlasan = (int) ($_POST['id_ulasan'] ?? 0);

    if ($idUlasan > 0) {
        $stmt = mysqli_prepare($conn, 'DELETE FROM ulasan WHERE id_ulasan = ?');
        mysqli_stmt_bind_param($stmt, 'i', $idUlasan);
        mysqli_stmt_execute($stmt);
        $_SESSION['ulasan_admin_flash'] = 'Ulasan berhasil dihapus.';
    }

    redirect_ulasan('../admin/ulasan/index.php');
}

redirect_ulasan('../admin/ulasan/index.php');
