<?php
$pageTitle = 'Pesanan';
$activeMenu = 'pesanan';
$baseUrl = '../..';
$hideTopbar = true;
$bodyClass = 'order-screen';
include __DIR__ . '/../includes/header.php';

$orders = $conn ? mysqli_query($conn, "SELECT p.*, pl.nama_pelanggan,
    GROUP_CONCAT(CONCAT(pr.nama_produk, ' ', COALESCE(vp.berat, pr.berat_produk), 'gr') SEPARATOR ', ') AS nama_produk
    FROM pesanan p
    LEFT JOIN pelanggan pl ON pl.id_pelanggan = p.id_pelanggan
    LEFT JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
    LEFT JOIN produk pr ON pr.id_produk = dp.id_produk
    LEFT JOIN varian_produk vp ON vp.id_varian = dp.id_varian
    GROUP BY p.id_pesanan
    ORDER BY p.tanggal_pesanan DESC") : false;
$pesananFlash = $_SESSION['pesanan_flash'] ?? null;
unset($_SESSION['pesanan_flash']);
?>
<section class="order-page">
    <header class="order-header">
        <button class="menu-toggle order-menu-toggle" type="button" aria-label="Buka menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div>
            <h1>Pesanan</h1>
            <p>Semua aktivitas pemesanan dalam satu tempat.</p>
        </div>
        <div class="dashboard-user order-user">
            <div class="user-circle"></div>
            <div>
                <strong><?= e(current_admin_name()); ?></strong>
                <span><?= e(current_admin_email()); ?></span>
            </div>
        </div>
    </header>

    <?php if ($pesananFlash) : ?>
        <div class="admin-flash <?= $pesananFlash['type'] === 'error' ? 'admin-flash-error' : ''; ?>">
            <?= e($pesananFlash['message']); ?>
        </div>
    <?php endif; ?>

    <div class="order-table-card">
        <div class="table-responsive">
            <table class="table order-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Nama</th>
                        <th>Produk</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($orders && mysqli_num_rows($orders) > 0) : ?>
                        <?php while ($order = mysqli_fetch_assoc($orders)) : ?>
                            <?php
                            $statuses = ['pending' => 'Pending', 'diproses' => 'Diproses', 'dibatalkan' => 'Dibatalkan', 'selesai' => 'Selesai'];
                            $currentStatus = $order['status_pesanan'] === 'menunggu' ? 'pending' : $order['status_pesanan'];
                            $statusLabel = $statuses[$currentStatus] ?? ucfirst($currentStatus);
                            $modalId = 'order-status-modal-' . $order['id_pesanan'];
                            ?>
                            <tr>
                                <td><?= e($order['id_pesanan']); ?></td>
                                <td><?= e($order['nama_pelanggan'] ?? 'Pelanggan'); ?></td>
                                <td><?= e($order['nama_produk'] ?? '-'); ?></td>
                                <td><?= date('d/m/Y', strtotime($order['tanggal_pesanan'])); ?></td>
                                <td><?= rupiah($order['total_harga']); ?></td>
                                <td>
                                    <span class="order-status-badge status-<?= e($currentStatus); ?>"><?= e($statusLabel); ?></span>
                                </td>
                                <td>
                                    <div class="order-actions">
                                        <button class="icon-action edit-action" type="button" data-bs-toggle="modal" data-bs-target="#<?= e($modalId); ?>" aria-label="Edit status pesanan">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M4 16.5V20H7.5L18.06 9.44L14.56 5.94L4 16.5Z" fill="currentColor" />
                                                <path d="M20.7 6.8C21.1 6.4 21.1 5.8 20.7 5.4L18.6 3.3C18.2 2.9 17.6 2.9 17.2 3.3L15.55 4.95L19.05 8.45L20.7 6.8Z" fill="currentColor" />
                                            </svg>
                                        </button>
                                        <form action="../../process/pesanan.php" method="post" onsubmit="return confirm('Hapus pesanan ini?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id_pesanan" value="<?= e($order['id_pesanan']); ?>">
                                            <button class="icon-action delete-action" type="submit" aria-label="Hapus pesanan">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M6 7H18L17 21H7L6 7Z" fill="currentColor" />
                                                    <path d="M9 4H15L16 6H21V8H3V6H8L9 4Z" fill="currentColor" />
                                                    <path d="M9 10H11V18H9V10ZM13 10H15V18H13V10Z" fill="#fff" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="modal fade order-status-modal" id="<?= e($modalId); ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <div>
                                                        <h5 class="modal-title">Kelola Pesanan #<?= e($order['id_pesanan']); ?></h5>
                                                        <span><?= e($order['nama_pelanggan'] ?? 'Pelanggan'); ?> - <?= date('d/m/Y', strtotime($order['tanggal_pesanan'])); ?></span>
                                                    </div>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="order-modal-summary">
                                                        <div>
                                                            <span>Produk</span>
                                                            <strong><?= e($order['nama_produk'] ?? '-'); ?></strong>
                                                        </div>
                                                        <div>
                                                            <span>Total</span>
                                                            <strong><?= rupiah($order['total_harga']); ?></strong>
                                                        </div>
                                                        <div>
                                                            <span>Status Saat Ini</span>
                                                            <em class="order-status-badge status-<?= e($currentStatus); ?>"><?= e($statusLabel); ?></em>
                                                        </div>
                                                    </div>
                                                    <form action="../../process/pesanan.php" method="post" class="order-modal-status-form">
                                                        <input type="hidden" name="action" value="update_status">
                                                        <input type="hidden" name="id_pesanan" value="<?= e($order['id_pesanan']); ?>">
                                                        <div class="order-modal-status-grid">
                                                            <?php foreach ($statuses as $value => $label) : ?>
                                                                <label class="status-choice status-<?= e($value); ?> <?= $currentStatus === $value ? 'is-selected' : ''; ?>">
                                                                    <input type="radio" name="status_pesanan" value="<?= e($value); ?>" <?= $currentStatus === $value ? 'checked' : ''; ?>>
                                                                    <span><?= e($label); ?></span>
                                                                </label>
                                                            <?php endforeach; ?>
                                                        </div>
                                                        <div class="order-modal-actions">
                                                            <button type="button" class="modal-cancel-button" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="modal-save-button">Simpan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">Belum ada data pesanan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="delete-all-wrap">
        <form action="../../process/pesanan.php" method="post" onsubmit="return confirm('Hapus semua pesanan?');">
            <input type="hidden" name="action" value="delete_all">
            <button class="delete-all-button" type="submit">Hapus Semua Pesanan</button>
        </form>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
