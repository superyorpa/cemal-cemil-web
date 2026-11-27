<?php
$pageTitle = 'Laporan Pemasukan';
$activeMenu = 'pemasukan';
$baseUrl = '../..';
$hideTopbar = true;
$bodyClass = 'report-screen income-screen';
include __DIR__ . '/../includes/header.php';

$dateFrom = $_GET['date_from'] ?? date('Y-m-01');
$dateTo = $_GET['date_to'] ?? date('Y-m-d');
$incomeRows = [];
$totalIncome = 0;
$totalOrders = 0;

if ($conn) {
    $query = "SELECT
            p.id_pesanan,
            p.tanggal_pesanan,
            p.total_harga,
            COALESCE(pl.nama_pelanggan, 'Pelanggan') AS nama_pelanggan,
            GROUP_CONCAT(CONCAT(pr.nama_produk, ' ', COALESCE(vp.berat, pr.berat_produk), 'gr') SEPARATOR ', ') AS produk
        FROM pesanan p
        LEFT JOIN pelanggan pl ON pl.id_pelanggan = p.id_pelanggan
        LEFT JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
        LEFT JOIN produk pr ON pr.id_produk = dp.id_produk
        LEFT JOIN varian_produk vp ON vp.id_varian = dp.id_varian
        WHERE p.status_pesanan = 'selesai'
          AND p.tanggal_pesanan BETWEEN ? AND ?
        GROUP BY p.id_pesanan
        ORDER BY p.tanggal_pesanan DESC";

    $stmt = mysqli_prepare($conn, $query);
    $dateFromStart = $dateFrom . ' 00:00:00';
    $dateToEnd = $dateTo . ' 23:59:59';
    mysqli_stmt_bind_param($stmt, 'ss', $dateFromStart, $dateToEnd);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) {
        $row['total_harga'] = (float) $row['total_harga'];
        $incomeRows[] = $row;
        $totalIncome += $row['total_harga'];
    }

    $totalOrders = count($incomeRows);
}
?>
<section class="report-page income-page income-data-page">
    <header class="report-header income-header">
        <button class="menu-toggle report-menu-toggle" type="button" aria-label="Buka menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div>
            <h1>Laporan</h1>
            <p>Kelola seluruh hasil pemasukan.</p>
        </div>
        <div class="dashboard-user report-user">
            <div class="user-circle"></div>
            <div>
                <strong><?= e(current_admin_name()); ?></strong>
                <span><?= e(current_admin_email()); ?></span>
            </div>
        </div>
    </header>

    <form class="income-filter-form income-page-filter" method="get">
        <div class="filter-group">
            <label for="date_from">Dari Tanggal</label>
            <input id="date_from" name="date_from" type="date" value="<?= e($dateFrom); ?>">
        </div>
        <div class="filter-group">
            <label for="date_to">Sampai Tanggal</label>
            <input id="date_to" name="date_to" type="date" value="<?= e($dateTo); ?>">
        </div>
        <button class="btn-filter" type="submit">Filter</button>
        <a class="btn-reset" href="pemasukan.php">Reset</a>
    </form>

    <div class="income-summary">
        <div class="summary-card">
            <span>Total Pemasukan</span>
            <strong><?= rupiah($totalIncome); ?></strong>
        </div>
        <div class="summary-card">
            <span>Pesanan Selesai</span>
            <strong><?= e($totalOrders); ?></strong>
        </div>
        <div class="summary-card">
            <span>Periode</span>
            <strong><?= date('d/m/Y', strtotime($dateFrom)); ?> - <?= date('d/m/Y', strtotime($dateTo)); ?></strong>
        </div>
    </div>

    <div class="income-list-card">
        <div class="table-responsive">
            <table class="income-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Order</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th class="amount">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($incomeRows) > 0) : ?>
                        <?php foreach ($incomeRows as $row) : ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($row['tanggal_pesanan'])); ?></td>
                                <td>#<?= e($row['id_pesanan']); ?></td>
                                <td><?= e($row['nama_pelanggan']); ?></td>
                                <td><?= e($row['produk'] ?: '-'); ?></td>
                                <td class="amount"><?= rupiah($row['total_harga']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">Belum ada pesanan selesai pada periode ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="income-export-actions report-export-actions income-data-export">
        <button class="income-export-button excel-button" type="button" data-export-excel>Ekspor Excel</button>
        <button class="income-export-button pdf-button" type="button" data-export-pdf>Ekspor Pdf</button>
    </div>

    <form method="post" action="<?= $baseUrl; ?>/process/export.php" id="export-form-income" style="display: none;">
        <input type="hidden" name="export_type" id="export_type_income" value="">
        <input type="hidden" name="report_type" value="pemasukan">
        <input type="hidden" name="date_from" value="<?= e($dateFrom); ?>">
        <input type="hidden" name="date_to" value="<?= e($dateTo); ?>">
    </form>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
