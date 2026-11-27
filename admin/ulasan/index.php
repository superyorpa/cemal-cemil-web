<?php
$pageTitle = 'Ulasan';
$activeMenu = 'ulasan';
$baseUrl = '../..';
$hideTopbar = true;
$bodyClass = 'product-screen';
include __DIR__ . '/../includes/header.php';

$reviews = $conn ? mysqli_query($conn, 'SELECT * FROM ulasan ORDER BY created_at DESC') : false;
$reviewFlash = $_SESSION['ulasan_admin_flash'] ?? '';
unset($_SESSION['ulasan_admin_flash']);
?>
<section class="product-page">
    <header class="product-header">
        <button class="menu-toggle product-menu-toggle" type="button" aria-label="Buka menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div>
            <h1>Ulasan</h1>
            <p>Pilih ulasan pelanggan yang akan ditampilkan di home.</p>
        </div>
        <div class="dashboard-user product-user">
            <div class="user-circle"></div>
            <div>
                <strong><?= e(current_admin_name()); ?></strong>
                <span><?= e(current_admin_email()); ?></span>
            </div>
        </div>
    </header>

    <?php if ($reviewFlash !== '') : ?>
        <div class="admin-flash"><?= e($reviewFlash); ?></div>
    <?php endif; ?>

    <?php if ($reviews && mysqli_num_rows($reviews) > 0) : ?>
        <div class="product-list-card">
            <div class="table-responsive">
                <table class="table order-table review-admin-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Ulasan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php while ($review = mysqli_fetch_assoc($reviews)) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <strong><?= e($review['nama_pelanggan']); ?></strong>
                                    <span class="product-desc-small"><?= date('d/m/Y H:i', strtotime($review['created_at'])); ?></span>
                                </td>
                                <td class="review-admin-text"><?= e($review['isi_ulasan']); ?></td>
                                <td>
                                    <em class="review-status-badge <?= (int) $review['is_visible'] === 1 ? 'visible' : 'hidden'; ?>">
                                        <?= (int) $review['is_visible'] === 1 ? 'Tampil' : 'Disembunyikan'; ?>
                                    </em>
                                </td>
                                <td>
                                    <div class="order-actions review-actions">
                                        <form action="../../process/ulasan.php" method="post">
                                            <input type="hidden" name="action" value="toggle">
                                            <input type="hidden" name="id_ulasan" value="<?= e($review['id_ulasan']); ?>">
                                            <input type="hidden" name="is_visible" value="<?= (int) $review['is_visible'] === 1 ? 0 : 1; ?>">
                                            <button class="review-toggle-button" type="submit">
                                                <?= (int) $review['is_visible'] === 1 ? 'Sembunyikan' : 'Tampilkan'; ?>
                                            </button>
                                        </form>
                                        <form action="../../process/ulasan.php" method="post" onsubmit="return confirm('Hapus ulasan ini?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id_ulasan" value="<?= e($review['id_ulasan']); ?>">
                                            <button class="review-delete-button" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else : ?>
        <div class="product-list-card text-center">
            <p class="mb-0">Belum ada ulasan pelanggan.</p>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
