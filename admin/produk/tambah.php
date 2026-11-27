<?php
$pageTitle = 'Tambah Produk';
$activeMenu = 'produk';
$baseUrl = '../..';
$hideTopbar = true;
$bodyClass = 'product-screen';
include __DIR__ . '/../includes/header.php';
$produkFlash = $_SESSION['produk_flash'] ?? null;
unset($_SESSION['produk_flash']);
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

    <form action="../../process/produk.php" method="post" enctype="multipart/form-data" class="product-form-card">
        <input type="hidden" name="action" value="create">
        <div class="product-field">
            <label for="gambar_produk">Gambar Produk</label>
            <input class="product-image-input" id="gambar_produk" name="gambar_produk" type="file" accept="image/*"><span class="product-file-name" data-file-name>Belum ada file dipilih</span>
        </div>
        <div class="product-field">
            <label for="nama_produk">Nama Produk</label>
            <input class="product-line-input" id="nama_produk" name="nama_produk" type="text" required>
        </div>
        <div class="product-field">
            <label for="deskripsi">Deskripsi Produk</label>
            <textarea class="product-textarea" id="deskripsi" name="deskripsi"></textarea>
        </div>
        <div class="favorite-product-field">
            <label class="favorite-product-toggle" for="is_favorite">
                <input id="is_favorite" name="is_favorite" type="checkbox" value="1">
                <span></span>
                <strong>Jadikan Favorite Pelanggan</strong>
            </label>
            <p>Tampilkan produk ini di bagian Favorite Pelanggan pada halaman home.</p>
        </div>
        <div class="product-field">
            <label>Varian Produk</label>
            <div class="variant-form-list" data-variant-list>
                <div class="variant-row">
                    <input type="hidden" name="varian_id[]" value="0">
                    <input class="product-line-input variant-input" name="varian_berat[]" type="number" placeholder="Berat gram" value="200" required>
                    <input class="product-line-input variant-input" name="varian_harga[]" type="number" placeholder="Harga" required>
                    <button class="variant-remove-button" type="button" data-remove-variant aria-label="Hapus varian">Hapus</button>
                </div>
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
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
