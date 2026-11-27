<?php
$pageTitle = 'Produk';
$activeMenu = 'produk';
$baseUrl = '../..';
$hideTopbar = true;
$bodyClass = 'product-screen';
include __DIR__ . '/../includes/header.php';

$products = $conn ? mysqli_query($conn, "SELECT p.*,
    GROUP_CONCAT(CONCAT(vp.berat, 'gr - ', FORMAT(vp.harga, 0, 'id_ID')) ORDER BY vp.berat SEPARATOR '||') AS daftar_varian
    FROM produk p
    LEFT JOIN varian_produk vp ON vp.id_produk = p.id_produk
    GROUP BY p.id_produk
    ORDER BY p.id_produk DESC") : false;
$produkFlash = $_SESSION['produk_flash'] ?? null;
unset($_SESSION['produk_flash']);
?>
<section class="product-page">
    <header class="product-header">
        <button class="menu-toggle product-menu-toggle" type="button" aria-label="Buka menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div>
            <h1>Produk</h1>
            <p>Kelola seluruh produk dalam katalog.</p>
            <a class="add-product-button" href="tambah.php">+ Produk</a>
        </div>
        <div class="dashboard-user product-user">
            <div class="user-circle"></div>
            <div>
                <strong><?= e(current_admin_name()); ?></strong>
                <span><?= e(current_admin_email()); ?></span>
            </div>
        </div>
    </header>

    <?php if ($produkFlash) : ?>
        <div class="admin-flash <?= $produkFlash['type'] === 'error' ? 'admin-flash-error' : ''; ?>">
            <?= e($produkFlash['message']); ?>
        </div>
    <?php endif; ?>

    <?php if ($products && mysqli_num_rows($products) > 0) : ?>
        <div class="product-list-card">
            <div class="table-responsive">
                <table class="table order-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Varian</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php while ($product = mysqli_fetch_assoc($products)) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <?php if (!empty($product['gambar_produk'])) : ?>
                                        <img class="product-thumb" src="../../uploads/produk/<?= e($product['gambar_produk']); ?>" alt="<?= e($product['nama_produk']); ?>">
                                    <?php else : ?>
                                        <span class="product-thumb-placeholder">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?= e($product['nama_produk']); ?></strong>
                                    <?php if (!empty($product['is_favorite'])) : ?>
                                        <em class="favorite-product-badge">Favorite</em>
                                    <?php endif; ?>
                                    <?php if (!empty($product['deskripsi'])) : ?>
                                        <span class="product-desc-small"><?= e($product['deskripsi']); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="variant-list-mini">
                                        <?php foreach (explode('||', $product['daftar_varian'] ?? '') as $variantText) : ?>
                                            <?php if ($variantText !== '') : ?>
                                                <span><?= e($variantText); ?></span>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="order-actions">
                                        <a class="product-action-link edit-action" href="edit.php?id=<?= e($product['id_produk']); ?>" aria-label="Edit produk">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M4 16.5V20H7.5L18.06 9.44L14.56 5.94L4 16.5Z" fill="currentColor" />
                                                <path d="M20.7 6.8C21.1 6.4 21.1 5.8 20.7 5.4L18.6 3.3C18.2 2.9 17.6 2.9 17.2 3.3L15.55 4.95L19.05 8.45L20.7 6.8Z" fill="currentColor" />
                                            </svg>
                                        </a>
                                        <form action="../../process/produk.php" method="post" onsubmit="return confirm('Hapus produk ini?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id_produk" value="<?= e($product['id_produk']); ?>">
                                            <button class="product-action-link delete-action" type="submit" aria-label="Hapus produk">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M6 7H18L17 21H7L6 7Z" fill="currentColor" />
                                                    <path d="M9 4H15L16 6H21V8H3V6H8L9 4Z" fill="currentColor" />
                                                    <path d="M9 10H11V18H9V10ZM13 10H15V18H13V10Z" fill="#fff" />
                                                </svg>
                                            </button>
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
        <div class="product-empty-space"></div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
