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
<<<<<<< HEAD
$produkTerlaris = [];
$maxProdukTerjual = 0;
=======
$period = $_GET['periode'] ?? 'minggu';
if (!in_array($period, ['hari', 'minggu', 'bulan'], true)) {
    $period = 'minggu';
}
$selectedWeek = max(0, min(3, (int) ($_GET['week'] ?? 3)));
$selectedMonth = max(0, min(5, (int) ($_GET['month'] ?? 5)));
$periodLabels = [
    'hari' => 'Hari ini',
    'minggu' => 'Minggu ini',
    'bulan' => 'Bulan ini',
];
$weekOptions = [];
$monthOptions = [];
for ($week = 3; $week >= 0; $week--) {
    $start = strtotime('monday this week -' . $week . ' weeks');
    $end = strtotime('+6 days', $start);
    $index = 3 - $week;
    $weekOptions[] = [
        'index' => $index,
        'start' => date('Y-m-d', $start),
        'end' => date('Y-m-d', $end),
        'label' => date('d', $start) . ' ' . indo_short_month(date('Y-m-d', $start)) . ' - ' . date('d', $end) . ' ' . indo_short_month(date('Y-m-d', $end)),
    ];
}
for ($month = 5; $month >= 0; $month--) {
    $time = strtotime('first day of this month -' . $month . ' months');
    $index = 5 - $month;
    $monthOptions[] = [
        'index' => $index,
        'year' => date('Y', $time),
        'month' => date('m', $time),
        'label' => indo_short_month(date('Y-m-d', $time)) . ' ' . date('Y', $time),
    ];
}
$selectedWeekData = $weekOptions[$selectedWeek] ?? $weekOptions[3];
$selectedMonthData = $monthOptions[$selectedMonth] ?? $monthOptions[5];
$periodLabels['minggu'] = $selectedWeekData['label'];
$periodLabels['bulan'] = $selectedMonthData['label'];

function indo_short_month($date)
{
    $months = [
        '01' => 'Jan',
        '02' => 'Feb',
        '03' => 'Mar',
        '04' => 'Apr',
        '05' => 'Mei',
        '06' => 'Jun',
        '07' => 'Jul',
        '08' => 'Agu',
        '09' => 'Sep',
        '10' => 'Okt',
        '11' => 'Nov',
        '12' => 'Des',
    ];

    return $months[date('m', strtotime($date))] ?? date('M', strtotime($date));
}

function indo_short_day($date)
{
    $days = [
        'Mon' => 'Sen',
        'Tue' => 'Sel',
        'Wed' => 'Rab',
        'Thu' => 'Kam',
        'Fri' => 'Jum',
        'Sat' => 'Sab',
        'Sun' => 'Min',
    ];

    return $days[date('D', strtotime($date))] ?? date('D', strtotime($date));
}
$salesTrend = [];
$maxSalesTrend = 0;
$totalTrendSales = 0;
$completedTrendOrders = 0;
$reviewRows = [];
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e

$recentOrders = $conn ? mysqli_query($conn, "SELECT p.id_pesanan, pl.nama_pelanggan, p.tanggal_pesanan, p.total_harga, p.status_pesanan,
        (SELECT GROUP_CONCAT(CONCAT(pr.nama_produk, ' ', COALESCE(vp.berat, pr.berat_produk), 'gr') SEPARATOR ', ')
            FROM detail_pesanan dp
            LEFT JOIN produk pr ON pr.id_produk = dp.id_produk
            LEFT JOIN varian_produk vp ON vp.id_varian = dp.id_varian
            WHERE dp.id_pesanan = p.id_pesanan) AS nama_produk
    FROM pesanan p
    LEFT JOIN pelanggan pl ON pl.id_pelanggan = p.id_pelanggan
    ORDER BY p.tanggal_pesanan DESC
<<<<<<< HEAD
    LIMIT 5") : false;
=======
    LIMIT 3") : false;
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e

if ($conn) {
    $todayResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan WHERE DATE(tanggal_pesanan) = CURDATE()");
    $monthResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan WHERE YEAR(tanggal_pesanan) = YEAR(CURDATE()) AND MONTH(tanggal_pesanan) = MONTH(CURDATE())");
<<<<<<< HEAD
    $chartResult = mysqli_query($conn, "SELECT pr.nama_produk, COALESCE(SUM(dp.jumlah), 0) AS total_terjual
        FROM detail_pesanan dp
        INNER JOIN produk pr ON pr.id_produk = dp.id_produk
        INNER JOIN pesanan p ON p.id_pesanan = dp.id_pesanan
        WHERE p.status_pesanan = 'selesai'
        GROUP BY pr.id_produk, pr.nama_produk
        ORDER BY total_terjual DESC, pr.nama_produk ASC
        LIMIT 5");
=======
    $reviewResult = mysqli_query($conn, "SELECT nama_pelanggan, isi_ulasan, created_at
        FROM ulasan
        WHERE is_visible = 1
        ORDER BY created_at DESC
        LIMIT 3");
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e

    $pesananHariIni = $todayResult ? (int) mysqli_fetch_assoc($todayResult)['total'] : 0;
    $pesananBulanIni = $monthResult ? (int) mysqli_fetch_assoc($monthResult)['total'] : 0;

<<<<<<< HEAD
    if ($chartResult) {
        while ($row = mysqli_fetch_assoc($chartResult)) {
            $row['total_terjual'] = (int) $row['total_terjual'];
            $maxProdukTerjual = max($maxProdukTerjual, $row['total_terjual']);
            $produkTerlaris[] = $row;
=======
    $trendMap = [];
    if ($period === 'hari') {
        $trendResult = mysqli_query($conn, "SELECT FLOOR(HOUR(tanggal_pesanan) / 3) AS slot, COALESCE(SUM(total_harga), 0) AS total, COUNT(*) AS jumlah_pesanan
            FROM pesanan
            WHERE status_pesanan = 'selesai'
            AND DATE(tanggal_pesanan) = CURDATE()
            GROUP BY FLOOR(HOUR(tanggal_pesanan) / 3)
            ORDER BY slot ASC");

        if ($trendResult) {
            while ($row = mysqli_fetch_assoc($trendResult)) {
                $trendMap[(int) $row['slot']] = [
                    'total' => (float) $row['total'],
                    'jumlah_pesanan' => (int) $row['jumlah_pesanan'],
                ];
            }
        }

        for ($slot = 0; $slot < 8; $slot++) {
            $startHour = $slot * 3;
            $endHour = $startHour + 2;
            $total = $trendMap[$slot]['total'] ?? 0;
            $jumlahPesanan = $trendMap[$slot]['jumlah_pesanan'] ?? 0;
            $salesTrend[] = [
                'label' => sprintf('%02d-%02d', $startHour, $endHour),
                'sub_label' => 'Hari ini',
                'total' => $total,
                'jumlah_pesanan' => $jumlahPesanan,
            ];
            $maxSalesTrend = max($maxSalesTrend, $total);
            $totalTrendSales += $total;
            $completedTrendOrders += $jumlahPesanan;
        }
    } elseif ($period === 'bulan') {
        $monthStart = $selectedMonthData['year'] . '-' . $selectedMonthData['month'] . '-01';
        $monthEnd = date('Y-m-t', strtotime($monthStart));
        $monthStartSql = mysqli_real_escape_string($conn, $monthStart . ' 00:00:00');
        $monthEndSql = mysqli_real_escape_string($conn, $monthEnd . ' 23:59:59');
        $trendResult = mysqli_query($conn, "SELECT DATE(tanggal_pesanan) AS tanggal, COALESCE(SUM(total_harga), 0) AS total, COUNT(*) AS jumlah_pesanan
            FROM pesanan
            WHERE status_pesanan = 'selesai'
            AND tanggal_pesanan BETWEEN '$monthStartSql' AND '$monthEndSql'
            GROUP BY DATE(tanggal_pesanan)
            ORDER BY tanggal ASC");

        if ($trendResult) {
            while ($row = mysqli_fetch_assoc($trendResult)) {
                $trendMap[$row['tanggal']] = [
                    'total' => (float) $row['total'],
                    'jumlah_pesanan' => (int) $row['jumlah_pesanan'],
                ];
            }
        }

        $weekNumber = 1;
        for ($start = strtotime($monthStart); $start <= strtotime($monthEnd); $start = strtotime('+7 days', $start)) {
            $end = min(strtotime('+6 days', $start), strtotime($monthEnd));
            $total = 0;
            $jumlahPesanan = 0;
            for ($day = 0; strtotime("+{$day} days", $start) <= $end; $day++) {
                $dateKey = date('Y-m-d', strtotime("+{$day} days", $start));
                $total += $trendMap[$dateKey]['total'] ?? 0;
                $jumlahPesanan += $trendMap[$dateKey]['jumlah_pesanan'] ?? 0;
            }
            $salesTrend[] = [
                'label' => 'Minggu ' . $weekNumber,
                'sub_label' => '',
                'total' => $total,
                'jumlah_pesanan' => $jumlahPesanan,
            ];
            $maxSalesTrend = max($maxSalesTrend, $total);
            $totalTrendSales += $total;
            $completedTrendOrders += $jumlahPesanan;
            $weekNumber++;
        }
    } else {
        $weekStartSql = mysqli_real_escape_string($conn, $selectedWeekData['start'] . ' 00:00:00');
        $weekEndSql = mysqli_real_escape_string($conn, $selectedWeekData['end'] . ' 23:59:59');
        $trendResult = mysqli_query($conn, "SELECT DATE(tanggal_pesanan) AS tanggal, COALESCE(SUM(total_harga), 0) AS total, COUNT(*) AS jumlah_pesanan
            FROM pesanan
            WHERE status_pesanan = 'selesai'
            AND tanggal_pesanan BETWEEN '$weekStartSql' AND '$weekEndSql'
            GROUP BY DATE(tanggal_pesanan)
            ORDER BY tanggal ASC");

        if ($trendResult) {
            while ($row = mysqli_fetch_assoc($trendResult)) {
                $trendMap[$row['tanggal']] = [
                    'total' => (float) $row['total'],
                    'jumlah_pesanan' => (int) $row['jumlah_pesanan'],
                ];
            }
        }
        for ($i = 0; $i < 7; $i++) {
            $dateKey = date('Y-m-d', strtotime("+{$i} days", strtotime($selectedWeekData['start'])));
            $total = $trendMap[$dateKey]['total'] ?? 0;
            $jumlahPesanan = $trendMap[$dateKey]['jumlah_pesanan'] ?? 0;
            $salesTrend[] = [
                'label' => indo_short_day($dateKey),
                'sub_label' => date('d', strtotime($dateKey)) . ' ' . indo_short_month($dateKey),
                'total' => $total,
                'jumlah_pesanan' => $jumlahPesanan,
            ];
            $maxSalesTrend = max($maxSalesTrend, $total);
            $totalTrendSales += $total;
            $completedTrendOrders += $jumlahPesanan;
        }
    }

    if ($reviewResult) {
        while ($row = mysqli_fetch_assoc($reviewResult)) {
            $reviewRows[] = $row;
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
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
<<<<<<< HEAD
            <p>Selamat Datang, <?= e($adminName); ?> <span class="wave-mark">👋</span></p>
=======
            <p>Selamat Datang, <?= e($adminName); ?></p>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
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
<<<<<<< HEAD
=======
                            'pending' => 'Pending',
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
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
<<<<<<< HEAD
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
=======
            <div class="income-chart-head">
                <div>
                    <h2>Ringkasan Pendapatan</h2>
                    <span><?= e($periodLabels[$period]); ?></span>
                </div>
                <div class="income-chart-tabs" aria-label="Filter ringkasan">
                    <a class="<?= $period === 'hari' ? 'active' : ''; ?>" href="?periode=hari">Hari</a>
                    <a class="<?= $period === 'minggu' ? 'active' : ''; ?>" href="?periode=minggu">Minggu</a>
                    <a class="<?= $period === 'bulan' ? 'active' : ''; ?>" href="?periode=bulan">Bulan</a>
                </div>
            </div>
            <?php if ($period === 'minggu') : ?>
                <div class="income-period-chips">
                    <?php foreach ($weekOptions as $option) : ?>
                        <a class="<?= $selectedWeek === $option['index'] ? 'active' : ''; ?>" href="?periode=minggu&week=<?= e($option['index']); ?>"><?= e($option['label']); ?></a>
                    <?php endforeach; ?>
                </div>
            <?php elseif ($period === 'bulan') : ?>
                <div class="income-period-chips">
                    <?php foreach ($monthOptions as $option) : ?>
                        <a class="<?= $selectedMonth === $option['index'] ? 'active' : ''; ?>" href="?periode=bulan&month=<?= e($option['index']); ?>"><?= e($option['label']); ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="income-total-box">
                <span>Total Pendapatan</span>
                <strong><?= rupiah($totalTrendSales); ?></strong>
                <small><?= e($completedTrendOrders); ?> Pesanan Selesai</small>
            </div>
            <?php if ($maxSalesTrend > 0) : ?>
                <div class="income-bar-chart" style="--bar-count: <?= count($salesTrend); ?>;" role="img" aria-label="Grafik pendapatan <?= e($periodLabels[$period]); ?>">
                    <?php foreach ($salesTrend as $trend) : ?>
                        <?php
                        $height = max(8, (int) round(($trend['total'] / $maxSalesTrend) * 100));
                        ?>
                        <div class="income-bar-item">
                            <span class="income-bar-value"><?= $trend['total'] > 0 ? e(rupiah($trend['total'])) : ''; ?></span>
                            <div class="income-bar-track">
                                <div class="income-bar" style="height: <?= $height; ?>%;"></div>
                            </div>
                            <small>
                                <span><?= e($trend['label']); ?></span>
                                <em><?= e($trend['sub_label'] ?? ''); ?></em>
                            </small>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
<<<<<<< HEAD
                <div class="dash-placeholder">Belum ada produk terjual</div>
=======
                <div class="income-empty-chart">Belum ada penjualan selesai untuk ditampilkan</div>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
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
<<<<<<< HEAD
=======

        <article class="dash-card dash-reviews">
            <h2>Ulasan Terbaru</h2>
            <?php if (count($reviewRows) > 0) : ?>
                <div class="dashboard-review-list">
                    <?php foreach ($reviewRows as $review) : ?>
                        <div class="dashboard-review-item">
                            <strong><?= e($review['nama_pelanggan']); ?></strong>
                            <p>"<?= e($review['isi_ulasan']); ?>"</p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="dash-placeholder">Belum ada ulasan yang ditampilkan</div>
            <?php endif; ?>
        </article>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
