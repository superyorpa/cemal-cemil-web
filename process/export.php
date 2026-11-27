<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../admin/includes/helpers.php';
require_once __DIR__ . '/../admin/includes/auth.php';

require_admin_login();

$exportType = $_POST['export_type'] ?? '';
$dateFrom = $_POST['date_from'] ?? date('Y-m-01');
$dateTo = $_POST['date_to'] ?? date('Y-m-d');
$reportType = $_POST['report_type'] ?? 'pengeluaran';

if (!in_array($exportType, ['excel', 'pdf'], true)) {
    die('Invalid export type');
}

if ($reportType === 'pemasukan') {
    $query = "
        SELECT
            p.tanggal_pesanan as tanggal,
            CONCAT('Order #', p.id_pesanan) as order_id,
            COALESCE(pl.nama_pelanggan, 'Pelanggan') as nama_pelanggan,
            p.total_harga as nominal
        FROM pesanan p
        LEFT JOIN pelanggan pl ON pl.id_pelanggan = p.id_pelanggan
        WHERE p.status_pesanan = 'selesai'
        AND p.tanggal_pesanan BETWEEN ? AND ?
        ORDER BY p.tanggal_pesanan DESC
    ";
} else {
    $query = "
        SELECT
            tanggal,
            keterangan,
            nominal
        FROM keuangan
        WHERE jenis = 'pengeluaran'
        AND tanggal BETWEEN ? AND ?
        ORDER BY tanggal DESC
    ";
}

$stmt = mysqli_prepare($conn, $query);
if (!$stmt) {
    die('Query error: ' . mysqli_error($conn));
}

$dateFromStart = $dateFrom . ' 00:00:00';
$dateToEnd = $dateTo . ' 23:59:59';
mysqli_stmt_bind_param($stmt, "ss", $dateFromStart, $dateToEnd);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$data = [];
$total = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
    if (isset($row['nominal'])) {
        $total += $row['nominal'];
    }
}
mysqli_stmt_close($stmt);

if ($exportType === 'excel') {
    header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
    header('Content-Disposition: attachment; filename="Laporan_' . $reportType . '_' . date('Y-m-d') . '.csv"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');

    if ($reportType === 'pemasukan') {
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($output, ['LAPORAN PEMASUKAN', '', '', ''], ',');
        fputcsv($output, ['Periode: ' . date('d/m/Y', strtotime($dateFrom)) . ' - ' . date('d/m/Y', strtotime($dateTo)), '', '', ''], ',');
        fputcsv($output, [], ',');
        fputcsv($output, ['Tanggal', 'Order', 'Pelanggan', 'Nominal'], ',');

        foreach ($data as $row) {
            fputcsv($output, [
                date('d/m/Y', strtotime($row['tanggal'])),
                $row['order_id'],
                $row['nama_pelanggan'],
                number_format($row['nominal'], 0, ',', '.')
            ], ',');
        }
    } else {
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($output, ['LAPORAN PENGELUARAN', '', ''], ',');
        fputcsv($output, ['Periode: ' . date('d/m/Y', strtotime($dateFrom)) . ' - ' . date('d/m/Y', strtotime($dateTo)), '', ''], ',');
        fputcsv($output, [], ',');
        fputcsv($output, ['Tanggal', 'Keterangan', 'Nominal'], ',');

        foreach ($data as $row) {
            fputcsv($output, [
                date('d/m/Y', strtotime($row['tanggal'])),
                $row['keterangan'],
                number_format($row['nominal'], 0, ',', '.')
            ], ',');
        }
    }

    fputcsv($output, [], ',');
    fputcsv($output, ['TOTAL', '', number_format($total, 0, ',', '.')], ',');

    fclose($output);
    exit;
}

if ($exportType === 'pdf') {
    ob_start();
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan <?= $reportType === 'pemasukan' ? 'Pemasukan' : 'Pengeluaran'; ?></title>
    <style>
        * { margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .container { width: 100%; padding: 20px; }
        h1 { text-align: center; margin-bottom: 5px; font-size: 18px; }
        .period { text-align: center; margin-bottom: 20px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; font-weight: bold; }
        .amount { text-align: right; }
        .total-row { font-weight: bold; background-color: #f0f0f0; }
        .total-row td { text-align: right; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Laporan <?= $reportType === 'pemasukan' ? 'Pemasukan' : 'Pengeluaran'; ?> - Cemal Cemil ala Teh Lilis</h1>
        <div class="period">Periode: <?= date('d/m/Y', strtotime($dateFrom)); ?> - <?= date('d/m/Y', strtotime($dateTo)); ?></div>

        <table>
            <thead>
                <tr>
                    <?php if ($reportType === 'pemasukan') : ?>
                        <th>Tanggal</th>
                        <th>Order</th>
                        <th>Pelanggan</th>
                        <th class="amount">Nominal</th>
                    <?php else : ?>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th class="amount">Nominal</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $row) : ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                    <?php if ($reportType === 'pemasukan') : ?>
                        <td><?= $row['order_id']; ?></td>
                        <td><?= $row['nama_pelanggan']; ?></td>
                    <?php else : ?>
                        <td><?= $row['keterangan']; ?></td>
                    <?php endif; ?>
                    <td class="amount">Rp <?= number_format($row['nominal'], 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="<?= $reportType === 'pemasukan' ? 3 : 2; ?>">TOTAL</td>
                    <td class="amount">Rp <?= number_format($total, 0, ',', '.'); ?></td>
                </tr>
            </tbody>
        </table>

        <p style="text-align: right; margin-top: 30px; font-size: 11px;">
            Diunduh pada: <?= date('d/m/Y H:i'); ?>
        </p>
    </div>

    <script>
        window.print();
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>
</html>
    <?php
    $html = ob_get_clean();
    echo $html;
    exit;
}

