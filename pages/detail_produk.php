<?php
require_once __DIR__ . '/../users/includes/auth.php';
require_once __DIR__ . '/../config/database.php';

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
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/produk.css">
</head>
<body>
    <main class="container py-5">
        <a class="btn btn-order mb-4" href="produk.php">Kembali</a>
        <?php if (!$product) : ?>
            <div class="empty-cart-note">Produk tidak ditemukan.</div>
        <?php else : ?>
            <div class="product-detail-card">
                <div class="product-detail-image">
                    <?php if (!empty($product['gambar_produk'])) : ?>
                        <img src="../uploads/produk/<?= e_user($product['gambar_produk']); ?>" alt="<?= e_user($product['nama_produk']); ?>">
                    <?php else : ?>
                        <img src="../assets/img/img-produk/produk (1).png" alt="<?= e_user($product['nama_produk']); ?>">
                    <?php endif; ?>
                </div>
                <div>
                    <h1 class="page-title"><?= e_user($product['nama_produk']); ?></h1>
                    <h2 class="detail-price" data-detail-price><?= rupiah_user($variants[0]['harga'] ?? $product['harga']); ?></h2>
                    <p class="page-subtitle"><?= e_user($product['deskripsi'] ?: 'Camilan rumahan Cemal Cemil ala Teh Lilis.'); ?></p>
                    <form action="../process/keranjang.php" method="post" class="detail-cart-form">
                        <input type="hidden" name="action" value="add">
<<<<<<< HEAD
=======
                        <input type="hidden" name="redirect" value="../pages/detail_produk.php?id=<?= e_user($idProduk); ?>">
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
                        <select class="detail-variant-select" name="id_varian" data-detail-variant>
                            <?php foreach ($variants as $variant) : ?>
                                <option value="<?= e_user($variant['id_varian']); ?>" data-price="<?= e_user(rupiah_user($variant['harga'])); ?>">
                                    <?= e_user($variant['berat']); ?> gram
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="number" name="jumlah" min="1" value="1">
                        <button class="btn btn-order" type="submit" <?= !$variants ? 'disabled' : ''; ?>>+ Keranjang</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </main>
    <script>
        const detailVariant = document.querySelector('[data-detail-variant]');
        const detailPrice = document.querySelector('[data-detail-price]');
        detailVariant?.addEventListener('change', () => {
            const selected = detailVariant.options[detailVariant.selectedIndex];
            if (detailPrice && selected?.dataset.price) {
                detailPrice.textContent = selected.dataset.price;
            }
        });
    </script>
</body>
</html>
