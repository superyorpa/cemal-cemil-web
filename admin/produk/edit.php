<?php
$pageTitle = 'Edit Produk';
$activeMenu = 'produk';
$baseUrl = '../..';
$hideTopbar = true;
$bodyClass = 'product-screen';
include __DIR__ . '/../includes/header.php';

$idProduk = (int) ($_GET['id'] ?? 0);
$product = null;
$variants = [];

if ($conn && $idProduk > 0) {
    $stmt = mysqli_prepare($conn, 'SELECT * FROM produk WHERE id_produk = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $idProduk);
    mysqli_stmt_execute($stmt);
    $product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($product) {
        $variantStmt = mysqli_prepare($conn, 'SELECT * FROM varian_produk WHERE id_produk = ? ORDER BY berat');
        mysqli_stmt_bind_param($variantStmt, 'i', $idProduk);
        mysqli_stmt_execute($variantStmt);
        $variantResult = mysqli_stmt_get_result($variantStmt);

        while ($variant = mysqli_fetch_assoc($variantResult)) {
            $variants[] = $variant;
        }

        if (!$variants && !empty($product['berat_produk'])) {
            $variants[] = [
                'berat' => $product['berat_produk'],
                'harga' => $product['harga'],
                'stok' => 0,
            ];
        }
    }
}
?>
<section class="product-page product-form-page">
    <header class="product-header">
        <button class="menu-toggle product-menu-toggle" type="button" aria-label="Buka menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div>
            <h1>Produk</h1>
            <p>Edit data produk dalam katalog.</p>
            <a class="add-product-button" href="index.php">Kembali</a>
        </div>
        <div class="dashboard-user product-user">
            <div class="user-circle"></div>
            <div>
                <strong><?= e(current_admin_name()); ?></strong>
                <span><?= e(current_admin_email()); ?></span>
            </div>
        </div>
    </header>

    <?php if (!$product) : ?>
        <div class="product-list-card text-center">
            <p class="mb-0">Produk tidak ditemukan.</p>
        </div>
    <?php else : ?>
        <form action="../../process/produk.php" method="post" enctype="multipart/form-data" class="product-form-card">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id_produk" value="<?= e($product['id_produk']); ?>">
            <div class="product-field">
                <label for="gambar_produk">Gambar Produk</label>
                <?php if (!empty($product['gambar_produk'])) : ?>
                    <img class="product-preview-image" src="../../uploads/produk/<?= e($product['gambar_produk']); ?>" alt="<?= e($product['nama_produk']); ?>">
                <?php endif; ?>
                <input class="product-image-input" id="gambar_produk" name="gambar_produk" type="file" accept="image/*"><span class="product-file-name" data-file-name><?= !empty($product['gambar_produk']) ? e($product['gambar_produk']) : 'Belum ada file dipilih'; ?></span>
            </div>
            <div class="product-field">
                <label for="nama_produk">Nama Produk</label>
                <input class="product-line-input" id="nama_produk" name="nama_produk" type="text" value="<?= e($product['nama_produk']); ?>" required>
            </div>
            <div class="product-field">
                <label for="deskripsi">Deskripsi Produk</label>
                <textarea class="product-textarea" id="deskripsi" name="deskripsi"><?= e($product['deskripsi']); ?></textarea>
            </div>
            <div class="favorite-product-field">
                <label class="favorite-product-toggle" for="is_favorite">
                    <input id="is_favorite" name="is_favorite" type="checkbox" value="1" <?= !empty($product['is_favorite']) ? 'checked' : ''; ?>>
                    <span></span>
                    <strong>Jadikan Favorite Pelanggan</strong>
                </label>
                <p>Tampilkan produk ini di bagian Favorite Pelanggan pada halaman home.</p>
            </div>
            <div class="product-field">
                <label>Varian Produk</label>
                <div class="variant-form-list" data-variant-list>
                    <?php foreach ($variants as $variant) : ?>
                        <div class="variant-row">
                            <input type="hidden" name="varian_id[]" value="<?= e((int) ($variant['id_varian'] ?? 0)); ?>">
                            <input class="product-line-input variant-input" name="varian_berat[]" type="number" placeholder="Berat gram" value="<?= e((int) $variant['berat']); ?>" required>
                            <input class="product-line-input variant-input" name="varian_harga[]" type="number" placeholder="Harga" value="<?= e((int) $variant['harga']); ?>" required>
                            <button class="variant-remove-button" type="button" data-remove-variant aria-label="Hapus varian">Hapus</button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="variant-add-button" type="button" data-add-variant>+ Tambah Varian</button>
            </div>
            <div class="form-actions">
<<<<<<< HEAD
=======
                <a class="cancel-product-button" href="index.php">Batal</a>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
                <button class="save-product-button" type="submit">Simpan</button>
            </div>
        </form>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
