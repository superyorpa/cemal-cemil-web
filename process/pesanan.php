<?php

session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../admin/login.php');
    exit;
}

function redirect_pesanan($message, $type = 'success')
{
    $_SESSION['pesanan_flash'] = [
        'message' => $message,
        'type' => $type,
    ];

    header('Location: ../admin/pesanan/index.php');
    exit;
}

if (!$conn) {
    redirect_pesanan('Koneksi database belum tersedia.', 'error');
}

$action = $_POST['action'] ?? '';

if ($action === 'update_status') {
    $idPesanan = (int) ($_POST['id_pesanan'] ?? 0);
    $statusInput = $_POST['status_pesanan'] ?? '';
    $statusMap = [
        'pending' => 'menunggu',
        'menunggu' => 'menunggu',
        'diproses' => 'diproses',
        'dibatalkan' => 'dibatalkan',
        'selesai' => 'selesai',
    ];

    if ($idPesanan <= 0 || !isset($statusMap[$statusInput])) {
        redirect_pesanan('Status pesanan tidak valid.', 'error');
    }

    $statusPesanan = $statusMap[$statusInput];
    $stmt = mysqli_prepare($conn, 'UPDATE pesanan SET status_pesanan = ? WHERE id_pesanan = ?');
    mysqli_stmt_bind_param($stmt, 'si', $statusPesanan, $idPesanan);

    if (mysqli_stmt_execute($stmt)) {
        redirect_pesanan('Status pesanan berhasil diperbarui.');
    }

    redirect_pesanan('Status pesanan gagal diperbarui.', 'error');
}

if ($action === 'delete') {
    $idPesanan = (int) ($_POST['id_pesanan'] ?? 0);

    if ($idPesanan <= 0) {
        redirect_pesanan('Pesanan tidak ditemukan.', 'error');
    }

    $detailStmt = mysqli_prepare($conn, 'DELETE FROM detail_pesanan WHERE id_pesanan = ?');
    mysqli_stmt_bind_param($detailStmt, 'i', $idPesanan);
    mysqli_stmt_execute($detailStmt);

    $stmt = mysqli_prepare($conn, 'DELETE FROM pesanan WHERE id_pesanan = ?');
    mysqli_stmt_bind_param($stmt, 'i', $idPesanan);

    if (mysqli_stmt_execute($stmt)) {
        redirect_pesanan('Pesanan berhasil dihapus.');
    }

    redirect_pesanan('Pesanan gagal dihapus.', 'error');
}

if ($action === 'delete_all') {
    mysqli_query($conn, 'DELETE FROM detail_pesanan');

    if (mysqli_query($conn, 'DELETE FROM pesanan')) {
        redirect_pesanan('Semua pesanan berhasil dihapus.');
    }

    redirect_pesanan('Semua pesanan gagal dihapus.', 'error');
}

redirect_pesanan('Aksi pesanan tidak dikenali.', 'error');
