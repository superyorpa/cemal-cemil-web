<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_pelanggan_login();

$orderSuccess = pelanggan_flash('order_success');
$orders = false;
$statusLabels = [
    'menunggu' => 'Pending',
    'diproses' => 'Diproses',
    'selesai' => 'Selesai',
    'dibatalkan' => 'Dibatalkan',
];

if ($conn) {
    $idPelanggan = current_pelanggan_id();
    $stmt = mysqli_prepare($conn, 'SELECT ps.*,
        COALESCE(ringkasan.produk_ringkas, "") AS produk_ringkas,
        COALESCE(ringkasan.jumlah_produk, 0) AS jumlah_produk
        FROM pesanan ps
        LEFT JOIN (
            SELECT dp.id_pesanan,
                GROUP_CONCAT(CONCAT(pr.nama_produk, " ", COALESCE(vp.berat, pr.berat_produk), "gr") ORDER BY dp.id_produk SEPARATOR "|") AS produk_ringkas,
                COUNT(*) AS jumlah_produk
            FROM detail_pesanan dp
            INNER JOIN produk pr ON pr.id_produk = dp.id_produk
            LEFT JOIN varian_produk vp ON vp.id_varian = dp.id_varian
            GROUP BY dp.id_pesanan
        ) ringkasan ON ringkasan.id_pesanan = ps.id_pesanan
        WHERE ps.id_pelanggan = ?
        ORDER BY ps.tanggal_pesanan DESC');
    mysqli_stmt_bind_param($stmt, 'i', $idPelanggan);
    mysqli_stmt_execute($stmt);
    $orders = mysqli_stmt_get_result($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/produk.css">
</head>
<body>
    <main class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="page-title mb-1">Riwayat <span>Pesanan</span></h1>
                <p class="page-subtitle">Pantau status pesanan Anda di sini.</p>
            </div>
            <a class="btn btn-order" href="../pages/produk.php">Belanja Lagi</a>
        </div>

        <?php if ($orderSuccess !== '') : ?>
            <div class="alert alert-success"><?= e_user($orderSuccess); ?></div>
        <?php endif; ?>

        <div class="order-history-list">
            <?php if ($orders && mysqli_num_rows($orders) > 0) : ?>
                <?php while ($order = mysqli_fetch_assoc($orders)) : ?>
                    <?php
                    $items = array_values(array_filter(explode('|', $order['produk_ringkas'] ?? '')));
                    $shownItems = array_slice($items, 0, 2);
                    $hiddenCount = max(0, count($items) - count($shownItems));
                    $summary = count($shownItems) > 0 ? implode(', ', $shownItems) : 'Detail produk belum tersedia';
                    if ($hiddenCount > 0) {
                        $summary .= ' +' . $hiddenCount . ' produk';
                    }
                    ?>
                    <div class="order-history-card">
                        <div class="order-history-info">
                            <strong>Pesanan #<?= e_user($order['id_pesanan']); ?></strong>
                            <p><?= e_user($summary); ?></p>
                            <span><?= date('d/m/Y H:i', strtotime($order['tanggal_pesanan'])); ?></span>
                        </div>
                        <b><?= rupiah_user($order['total_harga']); ?></b>
                        <?php $status = strtolower($order['status_pesanan'] ?? 'menunggu'); ?>
                        <em class="order-status-badge status-<?= e_user($status); ?>"><?= e_user($statusLabels[$status] ?? ucfirst($status)); ?></em>
                        <a class="btn btn-order" href="detail_pesanan.php?id=<?= e_user($order['id_pesanan']); ?>">Detail</a>
                    </div>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="empty-cart-note">Belum ada riwayat pesanan.</div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
