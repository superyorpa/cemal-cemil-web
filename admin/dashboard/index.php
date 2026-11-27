<?php
$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';
$baseUrl = '../..';
$hideTopbar = true;
$bodyClass = 'dashboard-screen';
include __DIR__ . '/../includes/header.php';

$adminName = current_admin_name();
$adminEmail = current_admin_email();
$totalProduk = table_count($conn, 'produk');
$totalPesanan = table_count($conn, 'pesanan');
$pemasukan = money_sum($conn, "SELECT COALESCE(SUM(total_harga), 0) AS total FROM pesanan WHERE status_pesanan = 'selesai'");
$pesananHariIni = table_count($conn, 'pesanan');
$pesananBulanIni = 0;
$produkTerlaris = [];
$maxProdukTerjual = 0;

$recentOrders = $conn ? mysqli_query($conn, "SELECT p.id_pesanan, pl.nama_pelanggan, p.tanggal_pesanan, p.total_harga, p.status_pesanan,
        (SELECT GROUP_CONCAT(CONCAT(pr.nama_produk, ' ', COALESCE(vp.berat, pr.berat_produk), 'gr') SEPARATOR ', ')
            FROM detail_pesanan dp
            LEFT JOIN produk pr ON pr.id_produk = dp.id_produk
            LEFT JOIN varian_produk vp ON vp.id_varian = dp.id_varian
            WHERE dp.id_pesanan = p.id_pesanan) AS nama_produk
    FROM pesanan p
    LEFT JOIN pelanggan pl ON pl.id_pelanggan = p.id_pelanggan
    ORDER BY p.tanggal_pesanan DESC
    LIMIT 5") : false;

if ($conn) {
    $todayResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan WHERE DATE(tanggal_pesanan) = CURDATE()");
    $monthResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan WHERE YEAR(tanggal_pesanan) = YEAR(CURDATE()) AND MONTH(tanggal_pesanan) = MONTH(CURDATE())");
    $chartResult = mysqli_query($conn, "SELECT pr.nama_produk, COALESCE(SUM(dp.jumlah), 0) AS total_terjual
        FROM detail_pesanan dp
        INNER JOIN produk pr ON pr.id_produk = dp.id_produk
        INNER JOIN pesanan p ON p.id_pesanan = dp.id_pesanan
        WHERE p.status_pesanan = 'selesai'
        GROUP BY pr.id_produk, pr.nama_produk
        ORDER BY total_terjual DESC, pr.nama_produk ASC
        LIMIT 5");

    $pesananHariIni = $todayResult ? (int) mysqli_fetch_assoc($todayResult)['total'] : 0;
    $pesananBulanIni = $monthResult ? (int) mysqli_fetch_assoc($monthResult)['total'] : 0;

    if ($chartResult) {
        while ($row = mysqli_fetch_assoc($chartResult)) {
            $row['total_terjual'] = (int) $row['total_terjual'];
            $maxProdukTerjual = max($maxProdukTerjual, $row['total_terjual']);
            $produkTerlaris[] = $row;
        }
    }
}
?>
<section class="dashboard-page">
    <header class="dashboard-header">
        <button class="menu-toggle dashboard-menu-toggle" type="button" aria-label="Buka menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div>
            <p>Selamat Datang, <?= e($adminName); ?> <span class="wave-mark">👋</span></p>
            <h1>Dashboard</h1>
        </div>
        <div class="dashboard-user">
            <div class="user-circle"></div>
            <div>
                <strong><?= e($adminName); ?></strong>
                <span><?= e($adminEmail); ?></span>
            </div>
        </div>
    </header>

    <div class="dashboard-grid">
        <article class="dash-card dash-small">
            <h2>Total Produk</h2>
            <p><?= $totalProduk; ?></p>
        </article>
        <article class="dash-card dash-small">
            <h2>Total Pesanan</h2>
            <p><?= $totalPesanan; ?></p>
        </article>
        <article class="dash-card dash-income">
            <h2>Total Pendapatan</h2>
            <p><?= rupiah($pemasukan); ?></p>
            <span class="dash-card-note">Dari pesanan selesai</span>
        </article>

        <article class="dash-card dash-orders">
            <h2>Riwayat Pemesanan Terakhir</h2>
            <?php if ($recentOrders && mysqli_num_rows($recentOrders) > 0) : ?>
                <div class="mini-order-list">
                    <?php while ($order = mysqli_fetch_assoc($recentOrders)) : ?>
                        <?php
                        $statusLabels = [
                            'menunggu' => 'Pending',
                            'diproses' => 'Diproses',
                            'dibatalkan' => 'Dibatalkan',
                            'selesai' => 'Selesai',
                        ];
                        ?>
                        <div class="mini-order-item">
                            <div>
                                <span>#<?= e($order['id_pesanan']); ?> - <?= e($order['nama_pelanggan'] ?? 'Pelanggan'); ?></span>
                                <small><?= e($order['nama_produk'] ?: '-'); ?> · <?= date('d/m/Y', strtotime($order['tanggal_pesanan'])); ?></small>
                            </div>
                            <div class="mini-order-side">
                                <strong><?= rupiah($order['total_harga']); ?></strong>
                                <em class="mini-status mini-status-<?= e($order['status_pesanan']); ?>"><?= e($statusLabels[$order['status_pesanan']] ?? $order['status_pesanan']); ?></em>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else : ?>
                <div class="dash-placeholder">Belum ada pesanan terbaru</div>
            <?php endif; ?>
        </article>

        <article class="dash-card dash-chart">
            <h2>Chart Produk Terjual</h2>
            <?php if (count($produkTerlaris) > 0) : ?>
                <div class="product-sales-chart">
                    <?php foreach ($produkTerlaris as $product) : ?>
                        <?php $barWidth = $maxProdukTerjual > 0 ? max(8, ($product['total_terjual'] / $maxProdukTerjual) * 100) : 0; ?>
                        <div class="sales-row">
                            <span><?= e($product['nama_produk']); ?></span>
                            <div class="sales-track">
                                <i style="width: <?= e($barWidth); ?>%;"></i>
                            </div>
                            <strong><?= e($product['total_terjual']); ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="dash-placeholder">Belum ada produk terjual</div>
            <?php endif; ?>
        </article>

        <article class="dash-card dash-calendar">
            <h2>Kalender</h2>
            <div class="calendar-summary">
                <div class="calendar-date">
                    <span><?= date('d'); ?></span>
                    <strong><?= date('M Y'); ?></strong>
                </div>
                <div class="calendar-stat">
                    <span>Pesanan Hari Ini</span>
                    <strong><?= $pesananHariIni; ?></strong>
                </div>
                <div class="calendar-stat">
                    <span>Pesanan Bulan Ini</span>
                    <strong><?= $pesananBulanIni; ?></strong>
                </div>
            </div>
        </article>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
