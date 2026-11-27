<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../admin/includes/helpers.php';
require_once __DIR__ . '/../admin/includes/auth.php';

require_admin_login();

$exportType = $_POST['export_type'] ?? '';
$dateFrom = $_POST['date_from'] ?? date('Y-m-01');
$dateTo = $_POST['date_to'] ?? date('Y-m-d');
$reportType = $_POST['report_type'] ?? 'pengeluaran';
<<<<<<< HEAD
=======
$expenseId = isset($_POST['id_keuangan']) ? (int) $_POST['id_keuangan'] : 0;
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e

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
<<<<<<< HEAD
=======
} elseif ($expenseId > 0) {
    $query = "
        SELECT
            tanggal,
            keterangan,
            nominal
        FROM laporan
        WHERE jenis = 'pengeluaran'
        AND id_laporan = ?
        LIMIT 1
    ";
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
} else {
    $query = "
        SELECT
            tanggal,
            keterangan,
            nominal
<<<<<<< HEAD
        FROM keuangan
=======
        FROM laporan
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
        WHERE jenis = 'pengeluaran'
        AND tanggal BETWEEN ? AND ?
        ORDER BY tanggal DESC
    ";
}

$stmt = mysqli_prepare($conn, $query);
if (!$stmt) {
    die('Query error: ' . mysqli_error($conn));
}

<<<<<<< HEAD
$dateFromStart = $dateFrom . ' 00:00:00';
$dateToEnd = $dateTo . ' 23:59:59';
mysqli_stmt_bind_param($stmt, "ss", $dateFromStart, $dateToEnd);
=======
if ($reportType === 'pengeluaran' && $expenseId > 0) {
    mysqli_stmt_bind_param($stmt, "i", $expenseId);
} else {
    $dateFromStart = $dateFrom . ' 00:00:00';
    $dateToEnd = $dateTo . ' 23:59:59';
    mysqli_stmt_bind_param($stmt, "ss", $dateFromStart, $dateToEnd);
}
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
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
<<<<<<< HEAD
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
=======
    header('Content-Disposition: attachment; filename="Laporan_' . $reportType . '_' . date('Y-m-d') . '.xls"');
    header('Pragma: no-cache');
    header('Expires: 0');
    $periodText = $expenseId > 0 && !empty($data)
        ? 'Tanggal: ' . date('d/m/Y', strtotime($data[0]['tanggal']))
        : 'Periode: ' . date('d/m/Y', strtotime($dateFrom)) . ' - ' . date('d/m/Y', strtotime($dateTo));
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; }
        th, td { border: 1px solid #9ca3af; padding: 8px 10px; vertical-align: top; }
        th { background: #009a3d; color: #fff; font-weight: bold; }
        .title { font-size: 18px; font-weight: bold; color: #009a3d; }
        .period { color: #555; }
        .amount { mso-number-format:"\@"; text-align: right; font-weight: bold; }
        .total td { background: #f2f6f3; font-weight: bold; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td class="title" colspan="<?= $reportType === 'pemasukan' ? 4 : 3; ?>">LAPORAN <?= strtoupper($reportType === 'pemasukan' ? 'PEMASUKAN' : 'PENGELUARAN'); ?></td>
        </tr>
        <tr>
            <td class="period" colspan="<?= $reportType === 'pemasukan' ? 4 : 3; ?>"><?= e($periodText); ?></td>
        </tr>
        <tr></tr>
        <tr>
            <?php if ($reportType === 'pemasukan') : ?>
                <th>Tanggal</th>
                <th>Order</th>
                <th>Pelanggan</th>
                <th>Nominal</th>
            <?php else : ?>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Nominal</th>
            <?php endif; ?>
        </tr>
        <?php foreach ($data as $row) : ?>
            <tr>
                <td><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                <?php if ($reportType === 'pemasukan') : ?>
                    <td><?= e($row['order_id']); ?></td>
                    <td><?= e($row['nama_pelanggan']); ?></td>
                <?php else : ?>
                    <td><?= nl2br(e($row['keterangan'])); ?></td>
                <?php endif; ?>
                <td class="amount">Rp <?= number_format((float) $row['nominal'], 0, ',', '.'); ?></td>
            </tr>
        <?php endforeach; ?>
        <tr class="total">
            <td colspan="<?= $reportType === 'pemasukan' ? 3 : 2; ?>">TOTAL</td>
            <td class="amount">Rp <?= number_format((float) $total, 0, ',', '.'); ?></td>
        </tr>
    </table>
</body>
</html>
    <?php
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
    exit;
}

if ($exportType === 'pdf') {
<<<<<<< HEAD
=======
    $periodText = $expenseId > 0 && !empty($data)
        ? 'Tanggal: ' . date('d/m/Y', strtotime($data[0]['tanggal']))
        : 'Periode: ' . date('d/m/Y', strtotime($dateFrom)) . ' - ' . date('d/m/Y', strtotime($dateTo));
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
    ob_start();
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan <?= $reportType === 'pemasukan' ? 'Pemasukan' : 'Pengeluaran'; ?></title>
    <style>
<<<<<<< HEAD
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
=======
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            color: #111827;
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.45;
            background: #fff;
        }
        .container {
            width: 100%;
            padding: 28px 32px;
        }
        .header {
            border-bottom: 3px solid #009a3d;
            padding-bottom: 14px;
            margin-bottom: 22px;
        }
        h1 {
            color: #009a3d;
            font-size: 22px;
            margin-bottom: 5px;
            text-align: left;
        }
        .brand {
            color: #ff9800;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .period {
            color: #4b5563;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        th,
        td {
            border: 1px solid #d1d5db;
            padding: 10px 12px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #009a3d;
            color: #fff;
            font-weight: bold;
        }
        .date-col {
            width: 120px;
            white-space: nowrap;
        }
        .amount {
            width: 150px;
            text-align: right;
            white-space: nowrap;
        }
        .total-row td {
            background-color: #eef8f1;
            color: #009a3d;
            font-size: 13px;
            font-weight: bold;
        }
        .downloaded {
            color: #6b7280;
            font-size: 11px;
            margin-top: 28px;
            text-align: right;
        }
        @media print {
            .container { padding: 18px 20px; }
        }
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
    </style>
</head>
<body>
    <div class="container">
<<<<<<< HEAD
        <h1>Laporan <?= $reportType === 'pemasukan' ? 'Pemasukan' : 'Pengeluaran'; ?> - Cemal Cemil ala Teh Lilis</h1>
        <div class="period">Periode: <?= date('d/m/Y', strtotime($dateFrom)); ?> - <?= date('d/m/Y', strtotime($dateTo)); ?></div>
=======
        <div class="header">
            <h1>Laporan <?= $reportType === 'pemasukan' ? 'Pemasukan' : 'Pengeluaran'; ?></h1>
            <div class="brand">Cemal Cemil ala Teh Lilis</div>
            <div class="period"><?= e($periodText); ?></div>
        </div>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e

        <table>
            <thead>
                <tr>
                    <?php if ($reportType === 'pemasukan') : ?>
<<<<<<< HEAD
                        <th>Tanggal</th>
=======
                        <th class="date-col">Tanggal</th>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
                        <th>Order</th>
                        <th>Pelanggan</th>
                        <th class="amount">Nominal</th>
                    <?php else : ?>
<<<<<<< HEAD
                        <th>Tanggal</th>
=======
                        <th class="date-col">Tanggal</th>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
                        <th>Keterangan</th>
                        <th class="amount">Nominal</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $row) : ?>
                <tr>
<<<<<<< HEAD
                    <td><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                    <?php if ($reportType === 'pemasukan') : ?>
                        <td><?= $row['order_id']; ?></td>
                        <td><?= $row['nama_pelanggan']; ?></td>
                    <?php else : ?>
                        <td><?= $row['keterangan']; ?></td>
                    <?php endif; ?>
                    <td class="amount">Rp <?= number_format($row['nominal'], 0, ',', '.'); ?></td>
=======
                    <td class="date-col"><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                    <?php if ($reportType === 'pemasukan') : ?>
                        <td><?= e($row['order_id']); ?></td>
                        <td><?= e($row['nama_pelanggan']); ?></td>
                    <?php else : ?>
                        <td><?= nl2br(e($row['keterangan'])); ?></td>
                    <?php endif; ?>
                    <td class="amount">Rp <?= number_format((float) $row['nominal'], 0, ',', '.'); ?></td>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
                </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="<?= $reportType === 'pemasukan' ? 3 : 2; ?>">TOTAL</td>
<<<<<<< HEAD
                    <td class="amount">Rp <?= number_format($total, 0, ',', '.'); ?></td>
=======
                    <td class="amount">Rp <?= number_format((float) $total, 0, ',', '.'); ?></td>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
                </tr>
            </tbody>
        </table>

<<<<<<< HEAD
        <p style="text-align: right; margin-top: 30px; font-size: 11px;">
=======
        <p class="downloaded">
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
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

