<?php

require_once __DIR__ . '/../users/includes/auth.php';
require_once __DIR__ . '/../config/database.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
<<<<<<< HEAD
$redirect = $_SERVER['HTTP_REFERER'] ?? '../pages/produk.php';
=======
$redirect = $_POST['redirect'] ?? $_GET['redirect'] ?? ($_SERVER['HTTP_REFERER'] ?? '../pages/produk.php');
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e

function redirect_cart($target)
{
    header('Location: ' . $target);
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($action === 'add') {
<<<<<<< HEAD
=======
    if (!pelanggan_is_logged_in()) {
        $_SESSION['login_error'] = 'Masuk dulu untuk menambahkan produk ke keranjang.';
        redirect_cart('../users/login.php?redirect=' . rawurlencode($redirect));
    }

>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
    $idVarian = (int) ($_POST['id_varian'] ?? 0);
    $qty = max(1, (int) ($_POST['jumlah'] ?? 1));

    if ($idVarian > 0) {
        $_SESSION['cart'][$idVarian] = ($_SESSION['cart'][$idVarian] ?? 0) + $qty;
        $_SESSION['cart_success'] = 'Produk berhasil ditambahkan ke keranjang.';
    }

    redirect_cart($redirect);
}

if ($action === 'update') {
    foreach (($_POST['qty'] ?? []) as $idVarian => $qty) {
        $idVarian = (int) $idVarian;
        $qty = (int) $qty;

        if ($idVarian <= 0) {
            continue;
        }

        if ($qty <= 0) {
            unset($_SESSION['cart'][$idVarian]);
        } else {
            $_SESSION['cart'][$idVarian] = $qty;
        }
    }

    redirect_cart($redirect);
}

if ($action === 'remove') {
    $idVarian = (int) ($_POST['id_varian'] ?? $_GET['id_varian'] ?? 0);
    unset($_SESSION['cart'][$idVarian]);
    redirect_cart($redirect);
}

if ($action === 'checkout') {
    require_pelanggan_login();

    foreach (($_POST['qty'] ?? []) as $idVarian => $qty) {
        $idVarian = (int) $idVarian;
        $qty = (int) $qty;

        if ($idVarian <= 0) {
            continue;
        }

        if ($qty <= 0) {
            unset($_SESSION['cart'][$idVarian]);
        } else {
            $_SESSION['cart'][$idVarian] = $qty;
        }
    }

    if (!$conn || empty($_SESSION['cart'])) {
        $_SESSION['cart_error'] = 'Keranjang masih kosong.';
        redirect_cart('../pages/produk.php');
    }

    $ids = array_map('intval', array_keys($_SESSION['cart']));
    $idList = implode(',', $ids);
    $variants = mysqli_query($conn, "SELECT vp.id_varian, vp.id_produk, vp.berat, vp.harga, p.nama_produk
        FROM varian_produk vp
        INNER JOIN produk p ON p.id_produk = vp.id_produk
        WHERE vp.id_varian IN ($idList)");
    $variantMap = [];
    $total = 0;
    $whatsappItems = [];

    while ($variant = mysqli_fetch_assoc($variants)) {
        $idVarian = (int) $variant['id_varian'];
        $qty = (int) ($_SESSION['cart'][$idVarian] ?? 0);
        $subtotal = (float) $variant['harga'] * $qty;
        $variantMap[$idVarian] = [
            'id_produk' => (int) $variant['id_produk'],
            'harga' => (float) $variant['harga'],
            'qty' => $qty,
            'subtotal' => $subtotal,
        ];
        $whatsappItems[] = [
            'nama_produk' => $variant['nama_produk'],
            'berat' => (int) $variant['berat'],
            'harga' => (float) $variant['harga'],
            'qty' => $qty,
            'subtotal' => $subtotal,
        ];
        $total += $subtotal;
    }

    if ($total <= 0) {
        $_SESSION['cart_error'] = 'Keranjang tidak valid.';
        redirect_cart('../pages/produk.php');
    }

    mysqli_begin_transaction($conn);
    $idPelanggan = current_pelanggan_id();
    $status = 'menunggu';
    $orderStmt = mysqli_prepare($conn, 'INSERT INTO pesanan (id_pelanggan, tanggal_pesanan, total_harga, status_pesanan) VALUES (?, NOW(), ?, ?)');
    mysqli_stmt_bind_param($orderStmt, 'ids', $idPelanggan, $total, $status);

    if (!mysqli_stmt_execute($orderStmt)) {
        mysqli_rollback($conn);
        $_SESSION['cart_error'] = 'Checkout gagal.';
        redirect_cart('../pages/produk.php');
    }

    $idPesanan = mysqli_insert_id($conn);
    $detailStmt = mysqli_prepare($conn, 'INSERT INTO detail_pesanan (id_pesanan, id_produk, id_varian, jumlah, subtotal) VALUES (?, ?, ?, ?, ?)');

    foreach ($variantMap as $idVarian => $item) {
        mysqli_stmt_bind_param($detailStmt, 'iiiid', $idPesanan, $item['id_produk'], $idVarian, $item['qty'], $item['subtotal']);

        if (!mysqli_stmt_execute($detailStmt)) {
            mysqli_rollback($conn);
            $_SESSION['cart_error'] = 'Detail pesanan gagal disimpan.';
            redirect_cart('../pages/produk.php');
        }
    }

    mysqli_commit($conn);
    $_SESSION['cart'] = [];
    $_SESSION['order_success'] = 'Pesanan berhasil dibuat.';

    $messageLines = [
        'Halo, saya ingin pesan cemilan Cemal Cemil ala Teh Lilis.',
        '',
        'No. Pesanan: #' . $idPesanan,
        'Nama: ' . current_pelanggan_name(),
        '',
        'Detail Pesanan:',
    ];

    foreach ($whatsappItems as $index => $item) {
        $messageLines[] = ($index + 1) . '. ' . $item['nama_produk'] . ' ' . $item['berat'] . 'gr';
        $messageLines[] = '   ' . $item['qty'] . ' x ' . rupiah_user($item['harga']) . ' = ' . rupiah_user($item['subtotal']);
    }

    $messageLines[] = '';
    $messageLines[] = 'Total: ' . rupiah_user($total);
    $messageLines[] = '';
    $messageLines[] = 'Mohon konfirmasi pesanan saya ya.';

    redirect_cart('https://wa.me/6289508279152?text=' . rawurlencode(implode("\n", $messageLines)));
}

redirect_cart($redirect);
