<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_pelanggan_login();

$idPesanan = (int) ($_GET['id'] ?? 0);
$order = null;
$details = false;
$statusLabels = [
    'menunggu' => 'Pending',
    'diproses' => 'Diproses',
    'selesai' => 'Selesai',
    'dibatalkan' => 'Dibatalkan',
];

if ($conn && $idPesanan > 0) {
    $idPelanggan = current_pelanggan_id();
    $stmt = mysqli_prepare($conn, 'SELECT * FROM pesanan WHERE id_pesanan = ? AND id_pelanggan = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'ii', $idPesanan, $idPelanggan);
    mysqli_stmt_execute($stmt);
    $order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($order) {
        $detailStmt = mysqli_prepare($conn, 'SELECT dp.*, pr.nama_produk, COALESCE(vp.berat, pr.berat_produk) AS berat_produk, COALESCE(vp.harga, pr.harga) AS harga FROM detail_pesanan dp INNER JOIN produk pr ON pr.id_produk = dp.id_produk LEFT JOIN varian_produk vp ON vp.id_varian = dp.id_varian WHERE dp.id_pesanan = ?');
        mysqli_stmt_bind_param($detailStmt, 'i', $idPesanan);
        mysqli_stmt_execute($detailStmt);
        $details = mysqli_stmt_get_result($detailStmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/produk.css">
</head>
<body>
    <main class="container py-5">
        <a class="btn btn-order mb-4" href="riwayat.php">Kembali</a>
        <?php if (!$order) : ?>
            <div class="empty-cart-note">Pesanan tidak ditemukan.</div>
        <?php else : ?>
            <?php $status = strtolower($order['status_pesanan'] ?? 'menunggu'); ?>
            <h1 class="page-title">Detail <span>Pesanan</span></h1>
            <div class="detail-order-meta mb-4">
                <p class="page-subtitle mb-0">Pesanan #<?= e_user($order['id_pesanan']); ?></p>
                <em class="order-status-badge status-<?= e_user($status); ?>"><?= e_user($statusLabels[$status] ?? ucfirst($status)); ?></em>
            </div>
            <div class="order-detail-card">
                <?php while ($item = mysqli_fetch_assoc($details)) : ?>
                    <div class="cart-line">
                        <div>
                            <strong><?= e_user($item['nama_produk']); ?></strong>
                            <span><?= e_user($item['berat_produk']); ?> gram x <?= e_user($item['jumlah']); ?></span>
                        </div>
                        <b><?= rupiah_user($item['subtotal']); ?></b>
                    </div>
                <?php endwhile; ?>
                <div class="cart-total-line">
                    <span>Total</span>
                    <strong><?= rupiah_user($order['total_harga']); ?></strong>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
