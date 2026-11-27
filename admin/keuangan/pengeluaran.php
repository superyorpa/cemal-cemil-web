<?php
$pageTitle = 'Laporan Pengeluaran';
$activeMenu = 'pengeluaran';
$baseUrl = '../..';
$hideTopbar = true;
$bodyClass = 'report-screen expense-screen';
include __DIR__ . '/../includes/header.php';

$flash = $_SESSION['keuangan_flash'] ?? null;
if ($flash) {
    unset($_SESSION['keuangan_flash']);
}

$dateFrom = date('Y-m-01');
$dateTo = date('Y-m-d');
$expenseList = [];
$search = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$totalRows = 0;
$totalPages = 1;
$totalExpense = 0;

if ($conn) {
    $likeSearch = '%' . $search . '%';

    if ($search !== '') {
<<<<<<< HEAD
        $countStmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM keuangan WHERE jenis = 'pengeluaran' AND keterangan LIKE ?");
        mysqli_stmt_bind_param($countStmt, 's', $likeSearch);
    } else {
        $countStmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM keuangan WHERE jenis = 'pengeluaran'");
=======
        $countStmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM laporan WHERE jenis = 'pengeluaran' AND keterangan LIKE ?");
        mysqli_stmt_bind_param($countStmt, 's', $likeSearch);
    } else {
        $countStmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM laporan WHERE jenis = 'pengeluaran'");
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
    }

    if ($countStmt) {
        mysqli_stmt_execute($countStmt);
        $countResult = mysqli_stmt_get_result($countStmt);
        $totalRows = (int) (mysqli_fetch_assoc($countResult)['total'] ?? 0);
        mysqli_stmt_close($countStmt);
    }

    if ($search !== '') {
<<<<<<< HEAD
        $sumStmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(nominal), 0) AS total FROM keuangan WHERE jenis = 'pengeluaran' AND keterangan LIKE ?");
        mysqli_stmt_bind_param($sumStmt, 's', $likeSearch);
    } else {
        $sumStmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(nominal), 0) AS total FROM keuangan WHERE jenis = 'pengeluaran'");
=======
        $sumStmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(nominal), 0) AS total FROM laporan WHERE jenis = 'pengeluaran' AND keterangan LIKE ?");
        mysqli_stmt_bind_param($sumStmt, 's', $likeSearch);
    } else {
        $sumStmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(nominal), 0) AS total FROM laporan WHERE jenis = 'pengeluaran'");
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
    }

    if (isset($sumStmt) && $sumStmt) {
        mysqli_stmt_execute($sumStmt);
        $sumResult = mysqli_stmt_get_result($sumStmt);
        $totalExpense = (float) (mysqli_fetch_assoc($sumResult)['total'] ?? 0);
        mysqli_stmt_close($sumStmt);
    }

    $totalPages = max(1, (int) ceil($totalRows / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    if ($search !== '') {
<<<<<<< HEAD
        $stmt = mysqli_prepare($conn, "SELECT * FROM keuangan WHERE jenis = 'pengeluaran' AND keterangan LIKE ? ORDER BY tanggal DESC LIMIT ? OFFSET ?");
        mysqli_stmt_bind_param($stmt, 'sii', $likeSearch, $perPage, $offset);
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM keuangan WHERE jenis = 'pengeluaran' ORDER BY tanggal DESC LIMIT ? OFFSET ?");
=======
        $stmt = mysqli_prepare($conn, "SELECT id_laporan AS id_keuangan, jenis, tanggal, nominal, keterangan FROM laporan WHERE jenis = 'pengeluaran' AND keterangan LIKE ? ORDER BY tanggal DESC LIMIT ? OFFSET ?");
        mysqli_stmt_bind_param($stmt, 'sii', $likeSearch, $perPage, $offset);
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id_laporan AS id_keuangan, jenis, tanggal, nominal, keterangan FROM laporan WHERE jenis = 'pengeluaran' ORDER BY tanggal DESC LIMIT ? OFFSET ?");
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
        mysqli_stmt_bind_param($stmt, 'ii', $perPage, $offset);
    }

    if (isset($stmt) && $stmt) {
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($result)) {
            $expenseList[] = $row;
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<section class="report-page expense-page report-mock-page">
    <header class="report-header expense-header">
        <button class="menu-toggle report-menu-toggle" type="button" aria-label="Buka menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div>
            <h1>Laporan</h1>
            <p id="report-subtitle">Kelola seluruh hasil pengeluaran.</p>
            <button class="report-add-button" type="button" data-open-expense-form>+ Laporan Pengeluaran</button>
        </div>
        <div class="dashboard-user report-user">
            <div class="user-circle"></div>
            <div>
                <strong><?= e(current_admin_name()); ?></strong>
                <span><?= e(current_admin_email()); ?></span>
            </div>
        </div>
    </header>

    <?php if ($flash) : ?>
        <div class="admin-flash <?= $flash['type'] === 'error' ? 'admin-flash-error' : ''; ?>">
            <?= e($flash['message']); ?>
        </div>
    <?php endif; ?>

    <div class="expense-list-view report-empty-view" data-expense-list-view>
        <div class="income-summary report-summary-cards">
            <div class="summary-card">
                <span>Total Pengeluaran</span>
                <strong><?= rupiah($totalExpense); ?></strong>
            </div>
            <div class="summary-card">
                <span>Jumlah Laporan</span>
                <strong><?= e($totalRows); ?></strong>
            </div>
            <div class="summary-card">
                <span>Periode</span>
                <strong><?= date('F Y'); ?></strong>
            </div>
        </div>

        <form class="expense-search-form" method="get">
            <input type="search" name="q" value="<?= e($search); ?>" placeholder="Cari laporan pengeluaran">
            <button type="submit">Cari</button>
            <?php if ($search !== '') : ?>
                <a href="pengeluaran.php">Reset</a>
            <?php endif; ?>
        </form>

        <?php if (count($expenseList) > 0) : ?>
            <div class="expense-crud-list">
                <?php foreach ($expenseList as $row) : ?>
                    <?php
                    $lines = preg_split('/\r\n|\r|\n/', $row['keterangan']);
                    $title = trim($lines[0] ?? 'Laporan Pengeluaran');
                    $detailText = trim(implode("\n", array_slice($lines, 1)));
                    if ($detailText === '') {
                        $detailText = $row['keterangan'];
                    }
                    ?>
                    <article class="expense-crud-card">
                        <div>
                            <strong><?= e($title); ?></strong>
                            <span><?= date('d/m/Y', strtotime($row['tanggal'])); ?></span>
                            <p><?= nl2br(e($detailText)); ?></p>
                        </div>
                        <div class="expense-crud-side">
                            <b><?= rupiah($row['nominal']); ?></b>
                            <div class="expense-crud-actions">
<<<<<<< HEAD
=======
                                <details class="expense-export-menu">
                                    <summary>Ekspor</summary>
                                    <div class="expense-export-options">
                                        <form method="post" action="<?= $baseUrl; ?>/process/export.php">
                                            <input type="hidden" name="export_type" value="excel">
                                            <input type="hidden" name="report_type" value="pengeluaran">
                                            <input type="hidden" name="id_keuangan" value="<?= e($row['id_keuangan']); ?>">
                                            <button class="expense-export-option expense-export-excel" type="submit">Excel</button>
                                        </form>
                                        <form method="post" action="<?= $baseUrl; ?>/process/export.php" target="_blank">
                                            <input type="hidden" name="export_type" value="pdf">
                                            <input type="hidden" name="report_type" value="pengeluaran">
                                            <input type="hidden" name="id_keuangan" value="<?= e($row['id_keuangan']); ?>">
                                            <button class="expense-export-option expense-export-pdf" type="submit">Pdf</button>
                                        </form>
                                    </div>
                                </details>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
                                <button
                                    class="expense-edit-button"
                                    type="button"
                                    data-edit-expense
                                    data-id="<?= e($row['id_keuangan']); ?>"
                                    data-title="<?= e($title); ?>"
                                    data-date="<?= e(date('Y-m-d', strtotime($row['tanggal']))); ?>"
                                    data-detail="<?= e($detailText); ?>"
                                    >Edit</button>
                                <form action="<?= $baseUrl; ?>/process/keuangan.php" method="post" onsubmit="return confirm('Hapus laporan pengeluaran ini?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_keuangan" value="<?= e($row['id_keuangan']); ?>">
                                    <button class="expense-delete-button" type="submit">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php if ($totalPages > 1) : ?>
                <nav class="expense-pagination" aria-label="Pagination laporan pengeluaran">
                    <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                        <a class="<?= $i === $page ? 'active' : ''; ?>" href="?q=<?= urlencode($search); ?>&page=<?= $i; ?>"><?= $i; ?></a>
                    <?php endfor; ?>
                </nav>
            <?php endif; ?>
        <?php else : ?>
            <div class="expense-empty-state"><?= $search !== '' ? 'Data tidak ditemukan.' : 'Belum ada data pengeluaran.'; ?></div>
        <?php endif; ?>
<<<<<<< HEAD

        <div class="income-export-actions report-export-actions income-data-export">
            <button class="income-export-button excel-button" type="button" data-export-expense-excel>Ekspor Excel</button>
            <button class="income-export-button pdf-button" type="button" data-export-expense-pdf>Ekspor Pdf</button>
        </div>
=======
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
    </div>

    <form action="<?= $baseUrl; ?>/process/keuangan.php" method="post" class="expense-form-card report-expense-form d-none" data-expense-form>
        <input type="hidden" name="action" value="create" data-expense-action>
        <input type="hidden" name="id_keuangan" value="" data-expense-id>
        <input type="hidden" name="jenis" value="pengeluaran">
        <input type="hidden" name="tanggal" data-expense-hidden-date>
        <input type="hidden" name="keterangan" data-expense-hidden-description>
        <input type="hidden" name="nominal" data-expense-hidden-nominal>

        <div class="expense-field">
            <label for="expense_title">Judul Laporan</label>
            <input id="expense_title" name="expense_title" type="text" autocomplete="off">
        </div>

        <div class="expense-field">
            <label for="expense_date">Tanggal Laporan</label>
            <input id="expense_date" type="date">
        </div>

        <div class="expense-field">
            <label>Masukan Laporan Pengeluaran</label>
            <div class="expense-item-row">
                <input data-expense-item-name type="text" placeholder="Detaill Pengeluaran" autocomplete="off">
                <input data-expense-item-amount type="number" placeholder="Jumlah" step="0.01">
            </div>
            <button class="expense-add-item-button" type="button" data-add-expense-item>Tambah</button>
        </div>

        <div class="expense-item-list" data-expense-item-list></div>

        <div class="expense-form-actions">
            <button class="expense-save-button" type="button" data-save-expense-list>Simpan Daftar</button>
        </div>
    </form>

<<<<<<< HEAD
    <form method="post" action="<?= $baseUrl; ?>/process/export.php" id="export-form" style="display: none;">
        <input type="hidden" name="export_type" id="export_type" value="">
        <input type="hidden" name="report_type" value="pengeluaran">
        <input type="hidden" name="date_from" value="<?= e($dateFrom); ?>">
        <input type="hidden" name="date_to" value="<?= e($dateTo); ?>">
    </form>
=======
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
