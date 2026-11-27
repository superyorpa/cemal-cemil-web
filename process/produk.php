<?php

session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../admin/login.php');
    exit;
}

function redirect_produk($message, $type = 'success', $target = '../admin/produk/index.php')
{
    $_SESSION['produk_flash'] = [
        'message' => $message,
        'type' => $type,
    ];

    header('Location: ' . $target);
    exit;
}

function produk_upload_dir()
{
    return __DIR__ . '/../uploads/produk';
}

function produk_form_target($action)
{
    return $action === 'update'
        ? '../admin/produk/edit.php?id=' . urlencode($_POST['id_produk'] ?? '')
        : '../admin/produk/tambah.php';
}

function upload_gambar_produk($fieldName, $oldFile = '')
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return $oldFile;
    }

    $target = produk_form_target($_POST['action'] ?? 'create');

    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        redirect_produk('Gambar produk gagal diupload.', 'error', $target);
    }

    if ($_FILES[$fieldName]['size'] > 2 * 1024 * 1024) {
        redirect_produk('Ukuran gambar maksimal 2MB.', 'error', $target);
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    $extension = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions, true)) {
        redirect_produk('Format gambar harus JPG, PNG, atau WEBP.', 'error', $target);
    }

    $uploadDir = produk_upload_dir();
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = 'produk_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
    $targetPath = $uploadDir . '/' . $fileName;

    if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $targetPath)) {
        redirect_produk('Gambar produk gagal disimpan.', 'error', $target);
    }

    if ($oldFile !== '') {
        delete_gambar_produk($oldFile);
    }

    return $fileName;
}

function delete_gambar_produk($fileName)
{
    if ($fileName === '') {
        return;
    }

    $filePath = produk_upload_dir() . '/' . basename($fileName);
    if (is_file($filePath)) {
        unlink($filePath);
    }
}

function collect_variants()
{
    $ids = $_POST['varian_id'] ?? [];
    $weights = $_POST['varian_berat'] ?? [];
    $prices = $_POST['varian_harga'] ?? [];
    $variants = [];

    foreach ($weights as $index => $weight) {
        $berat = (int) $weight;
        $harga = (float) ($prices[$index] ?? 0);

        if ($berat <= 0 && $harga <= 0) {
            continue;
        }

        if ($berat <= 0 || $harga <= 0) {
            redirect_produk('Setiap varian wajib punya berat dan harga.', 'error', produk_form_target($_POST['action'] ?? 'create'));
        }

        $variants[] = [
            'id_varian' => (int) ($ids[$index] ?? 0),
            'berat' => $berat,
            'harga' => $harga,
        ];
    }

    if (count($variants) === 0) {
        redirect_produk('Minimal isi satu varian produk.', 'error', produk_form_target($_POST['action'] ?? 'create'));
    }

    return $variants;
}

function sync_variants($conn, $idProduk, array $variants)
{
    $keptIds = [];
    $updateStmt = mysqli_prepare($conn, 'UPDATE varian_produk SET berat = ?, harga = ? WHERE id_varian = ? AND id_produk = ?');
<<<<<<< HEAD
    $insertStmt = mysqli_prepare($conn, 'INSERT INTO varian_produk (id_produk, berat, harga, stok) VALUES (?, ?, ?, 0)');
=======
    $insertStmt = mysqli_prepare($conn, 'INSERT INTO varian_produk (id_produk, berat, harga) VALUES (?, ?, ?)');
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e

    foreach ($variants as $variant) {
        if ($variant['id_varian'] > 0) {
            mysqli_stmt_bind_param($updateStmt, 'idii', $variant['berat'], $variant['harga'], $variant['id_varian'], $idProduk);
            mysqli_stmt_execute($updateStmt);
            $keptIds[] = $variant['id_varian'];
            continue;
        }

        mysqli_stmt_bind_param($insertStmt, 'iid', $idProduk, $variant['berat'], $variant['harga']);
        mysqli_stmt_execute($insertStmt);
        $keptIds[] = mysqli_insert_id($conn);
    }

    if (count($keptIds) > 0) {
        $idList = implode(',', array_map('intval', $keptIds));
        mysqli_query($conn, "DELETE FROM varian_produk WHERE id_produk = $idProduk AND id_varian NOT IN ($idList) AND id_varian NOT IN (SELECT DISTINCT id_varian FROM detail_pesanan WHERE id_varian IS NOT NULL)");
    }

    $first = $variants[0];
    $updateStmt = mysqli_prepare($conn, 'UPDATE produk SET harga = ?, berat_produk = ? WHERE id_produk = ?');
    mysqli_stmt_bind_param($updateStmt, 'dii', $first['harga'], $first['berat'], $idProduk);
    mysqli_stmt_execute($updateStmt);
}

if (!$conn) {
    redirect_produk('Koneksi database belum tersedia.', 'error');
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'create' || $action === 'update') {
    $namaProduk = trim($_POST['nama_produk'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $isFavorite = isset($_POST['is_favorite']) ? 1 : 0;
    $variants = collect_variants();

    if ($namaProduk === '') {
        redirect_produk('Nama produk wajib diisi.', 'error', produk_form_target($action));
    }

    if ($action === 'create') {
        $gambarProduk = upload_gambar_produk('gambar_produk');

        mysqli_begin_transaction($conn);
        $first = $variants[0];
        $stmt = mysqli_prepare($conn, 'INSERT INTO produk (nama_produk, deskripsi, harga, berat_produk, gambar_produk, is_favorite) VALUES (?, ?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssdisi', $namaProduk, $deskripsi, $first['harga'], $first['berat'], $gambarProduk, $isFavorite);

        if (!mysqli_stmt_execute($stmt)) {
            mysqli_rollback($conn);
            redirect_produk('Produk gagal ditambahkan.', 'error', '../admin/produk/tambah.php');
        }

        $idProduk = mysqli_insert_id($conn);
        sync_variants($conn, $idProduk, $variants);
        mysqli_commit($conn);
        redirect_produk('Produk berhasil ditambahkan.');
    }

    $idProduk = (int) ($_POST['id_produk'] ?? 0);

    if ($idProduk <= 0) {
        redirect_produk('Produk tidak ditemukan.', 'error');
    }

    $oldImage = '';
    $oldStmt = mysqli_prepare($conn, 'SELECT gambar_produk FROM produk WHERE id_produk = ? LIMIT 1');
    mysqli_stmt_bind_param($oldStmt, 'i', $idProduk);
    mysqli_stmt_execute($oldStmt);
    $oldProduct = mysqli_fetch_assoc(mysqli_stmt_get_result($oldStmt));

    if ($oldProduct) {
        $oldImage = $oldProduct['gambar_produk'] ?? '';
    }

    $gambarProduk = upload_gambar_produk('gambar_produk', $oldImage);

    mysqli_begin_transaction($conn);
    $stmt = mysqli_prepare($conn, 'UPDATE produk SET nama_produk = ?, deskripsi = ?, gambar_produk = ?, is_favorite = ? WHERE id_produk = ?');
    mysqli_stmt_bind_param($stmt, 'sssii', $namaProduk, $deskripsi, $gambarProduk, $isFavorite, $idProduk);

    if (!mysqli_stmt_execute($stmt)) {
        mysqli_rollback($conn);
        redirect_produk('Produk gagal diperbarui.', 'error', '../admin/produk/edit.php?id=' . $idProduk);
    }

    sync_variants($conn, $idProduk, $variants);
    mysqli_commit($conn);
    redirect_produk('Produk berhasil diperbarui.');
}

if ($action === 'delete') {
    $idProduk = (int) ($_POST['id_produk'] ?? 0);

    if ($idProduk <= 0) {
        redirect_produk('Produk tidak ditemukan.', 'error');
    }

    $oldImage = '';
    $oldStmt = mysqli_prepare($conn, 'SELECT gambar_produk FROM produk WHERE id_produk = ? LIMIT 1');
    mysqli_stmt_bind_param($oldStmt, 'i', $idProduk);
    mysqli_stmt_execute($oldStmt);
    $oldProduct = mysqli_fetch_assoc(mysqli_stmt_get_result($oldStmt));

    if ($oldProduct) {
        $oldImage = $oldProduct['gambar_produk'] ?? '';
    }

    $stmt = mysqli_prepare($conn, 'DELETE FROM produk WHERE id_produk = ?');
    mysqli_stmt_bind_param($stmt, 'i', $idProduk);

    if (mysqli_stmt_execute($stmt)) {
        delete_gambar_produk($oldImage);
        redirect_produk('Produk berhasil dihapus.');
    }

    redirect_produk('Produk gagal dihapus. Pastikan produk tidak sedang dipakai pada pesanan.', 'error');
}

redirect_produk('Aksi produk tidak dikenali.', 'error');
