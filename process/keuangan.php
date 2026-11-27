<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../admin/includes/helpers.php';
require_once __DIR__ . '/../admin/includes/auth.php';

require_admin_login();

function keuangan_redirect($message, $type = 'success', $target = '../admin/keuangan/pengeluaran.php')
{
    $_SESSION['keuangan_flash'] = [
        'message' => $message,
        'type' => $type,
    ];

    header('Location: ' . $target);
    exit;
}

if (!$conn) {
    keuangan_redirect('Koneksi database belum tersedia.', 'error');
}

$action = $_POST['action'] ?? '';

if ($action === 'create' || $action === 'update') {
    $jenis = trim($_POST['jenis'] ?? '');
    $tanggal = trim($_POST['tanggal'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    $nominal = (float) ($_POST['nominal'] ?? 0);

    if (!in_array($jenis, ['pemasukan', 'pengeluaran'], true)) {
        keuangan_redirect('Jenis laporan tidak valid.', 'error');
    }

    if ($tanggal === '' || $keterangan === '' || $nominal <= 0) {
        keuangan_redirect('Tanggal, keterangan, dan nominal wajib diisi.', 'error');
    }

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        keuangan_redirect('Format tanggal tidak valid.', 'error');
    }

    if ($action === 'create') {
<<<<<<< HEAD
        $stmt = mysqli_prepare($conn, 'INSERT INTO keuangan (jenis, tanggal, nominal, keterangan) VALUES (?, ?, ?, ?)');
=======
        $stmt = mysqli_prepare($conn, 'INSERT INTO laporan (jenis, tanggal, nominal, keterangan) VALUES (?, ?, ?, ?)');
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
        mysqli_stmt_bind_param($stmt, 'ssds', $jenis, $tanggal, $nominal, $keterangan);

        if (mysqli_stmt_execute($stmt)) {
            keuangan_redirect('Laporan ' . $jenis . ' berhasil ditambahkan.');
        }

        keuangan_redirect('Laporan gagal ditambahkan: ' . mysqli_error($conn), 'error');
    }

    $id = (int) ($_POST['id_keuangan'] ?? 0);
    if ($id <= 0) {
        keuangan_redirect('ID laporan tidak valid.', 'error');
    }

<<<<<<< HEAD
    $stmt = mysqli_prepare($conn, 'UPDATE keuangan SET jenis = ?, tanggal = ?, nominal = ?, keterangan = ? WHERE id_keuangan = ?');
=======
    $stmt = mysqli_prepare($conn, 'UPDATE laporan SET jenis = ?, tanggal = ?, nominal = ?, keterangan = ? WHERE id_laporan = ?');
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
    mysqli_stmt_bind_param($stmt, 'ssdsi', $jenis, $tanggal, $nominal, $keterangan, $id);

    if (mysqli_stmt_execute($stmt)) {
        keuangan_redirect('Laporan berhasil diperbarui.');
    }

    keuangan_redirect('Laporan gagal diperbarui: ' . mysqli_error($conn), 'error');
}

if ($action === 'delete') {
    $id = (int) ($_POST['id_keuangan'] ?? 0);

    if ($id <= 0) {
        keuangan_redirect('ID laporan tidak valid.', 'error');
    }

<<<<<<< HEAD
    $stmt = mysqli_prepare($conn, 'DELETE FROM keuangan WHERE id_keuangan = ?');
=======
    $stmt = mysqli_prepare($conn, 'DELETE FROM laporan WHERE id_laporan = ?');
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
    mysqli_stmt_bind_param($stmt, 'i', $id);

    if (mysqli_stmt_execute($stmt)) {
        keuangan_redirect('Laporan berhasil dihapus.');
    }

    keuangan_redirect('Laporan gagal dihapus: ' . mysqli_error($conn), 'error');
}

keuangan_redirect('Aksi tidak dikenali.', 'error');
