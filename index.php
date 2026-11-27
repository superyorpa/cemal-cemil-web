<?php
require_once __DIR__ . '/users/includes/auth.php';
require_once __DIR__ . '/config/database.php';

if (pelanggan_is_logged_in()) {
    header('Location: users/index.php');
    exit;
}

$waUrl = 'https://wa.me/6289508279152?text=' . rawurlencode('Halo, saya ingin pesan cemilan Cemal Cemil ala Teh Lilis.');
$favoriteProducts = false;
<<<<<<< HEAD
$visibleReviews = false;
=======
$visibleReviews = [];
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e

if ($conn) {
    $favoriteQuery = "SELECT p.*,
        GROUP_CONCAT(CONCAT(vp.id_varian, ':', vp.berat, ':', vp.harga) ORDER BY vp.berat SEPARATOR '|') AS varian_data
        FROM produk p
        LEFT JOIN varian_produk vp ON vp.id_produk = p.id_produk
        WHERE p.is_favorite = 1
        GROUP BY p.id_produk
        ORDER BY p.id_produk DESC
        LIMIT 4";
    $favoriteProducts = mysqli_query($conn, $favoriteQuery);

    if ($favoriteProducts && mysqli_num_rows($favoriteProducts) === 0) {
        $favoriteProducts = mysqli_query($conn, "SELECT p.*,
            GROUP_CONCAT(CONCAT(vp.id_varian, ':', vp.berat, ':', vp.harga) ORDER BY vp.berat SEPARATOR '|') AS varian_data
            FROM produk p
            LEFT JOIN varian_produk vp ON vp.id_produk = p.id_produk
            GROUP BY p.id_produk
            ORDER BY p.id_produk DESC
            LIMIT 4");
    }

<<<<<<< HEAD
    $visibleReviews = mysqli_query($conn, 'SELECT * FROM ulasan WHERE is_visible = 1 ORDER BY created_at DESC LIMIT 4');
=======
    $visibleReviewResult = mysqli_query($conn, 'SELECT * FROM ulasan WHERE is_visible = 1 ORDER BY created_at DESC LIMIT 6');
    if ($visibleReviewResult) {
        while ($review = mysqli_fetch_assoc($visibleReviewResult)) {
            $visibleReviews[] = $review;
        }
    }
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cemal-Cemil</title>
    <link rel="stylesheet" href="assets\css\bootstrap.min.css">
    <link rel="stylesheet" href="assets\css\index.css">
    <!-- Font DM Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
    <!-- Font Days One -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Days+One&display=swap" rel="stylesheet">
</head>

<body>

    <!-- Awal Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="assets\img\logo-web.png" alt="Cemal-Cemil ala Teh Lilis" width="30" height="24">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-auto gap-5">
                    <li class="nav-item fs-5">
                        <a class="nav-link active" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item fs-5">
                        <a class="nav-link" href="pages/produk.php">Produk</a>
                    </li>
                    <li class="nav-item fs-5">
                        <a class="nav-link" href="pages/tentang-kami.php">Tentang Kami</a>
                    </li>
                    <li class="nav-item fs-5">
                        <a class="nav-link" href="pages/kontak.php">Kontak</a>
                    </li>
                </ul>
                <div class="btn-login-homePage">
                    <a class="btn text-white" href="users/login.php">Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Akhir Navbar -->

    <!-- Awal Home -->
    <section class="home-section d-flex justify-content-between align-items-center">
        <div class="text-home">
            <span class="text-lit p-2 text-white rounded-2">Butuh Cemilan ?</span>
            <h2 class="title-home text-white pt-3">Dari Dapur Ibu Lilis, Untuk <span>Kenikmatan</span> Anda</h2>
            <h5 class="subTitle-home text-white">Nikmati kelezatan camilan rumahan ala Ibu Lilis yang hadir untuk menemani setiap momen santai Anda.</h5>
            <a class="btn btn-home text-white mt-2" href="pages/produk.php" role="button">Pesan Sekarang</a>
        </div>
        <div class="img-home">
            <img src="assets/img/img-home.png" width="300px" alt="Banner Produk Cemal Cemil ala Teh Lilis">
        </div>
    </section>
    <!-- Akhir Home -->

    <!-- Awal Benefit -->
    <section class="benefit-section mt-5 mb-5 ps-3 pe-3">
        <div class="benefit-one text-center">
            <div class="icon-benefit">
                <img src="assets/img/icon-benefit-1.png" alt="icon-benefit-1" width="50px" height="50px">
            </div>
            <h2 class="title-benefit pt-2">Rasa Khas</h2>
            <h3 class="subTitle-benefit fs-6">Dibuat dari resep pilihan dengan cita rasa autentik yang bikin nagih di setiap gigitan.</h3>
        </div>
        <div class="benefit-two text-center">
            <div class="icon-benefit">
                <img src="assets/img/icon-benefit-2.png" alt="icon-benefit-2" width="50px" height="50px">
            </div>
            <h2 class="title-benefit pt-2">Bahan Berkualitas</h2>
            <h3 class="subTitle-benefit fs-6">Menggunakan bahan terbaik dan diproses dengan higienis untuk menjaga kualitas rasa.</h3>
        </div>
        <div class="benefit-three text-center">
            <div class="icon-benefit">
                <img src="assets/img/icon-benefit-3.png" alt="icon-benefit-3" width="50px" height="50px">
            </div>
            <h2 class="title-benefit pt-2">Harga Terjangkau</h2>
            <h3 class="subTitle-benefit fs-6">Nikmati camilan enak dengan harga ramah di kantong untuk semua kalangan.</h3>
        </div>
    </section>
    <!-- Akhir Benefit -->

    <!-- Awal About -->
    <section class="about-section" id="">
        <div class="text-about">
            <h2 class="title-about p-3 border border-white d-inline-block fs-5 text-white fw-light rounded-3">Cerita & Perjalanan Kami</h2>
            <h1 class="headline-about">Dari <span>Bahan</span> Terbaik Untuk <span>Rasa</span> Terbaik</h1>
            <h4 class="subTitle-about text-white">Usaha kami adalah bisnis kuliner keluarga turun-temurun yang berkembang dari skala kecil menjadi lebih luas. Dengan komitmen pada kualitas, setiap produk diolah mulai dari pemilihan bahan hingga pengemasan agar rasa dan mutunya tetap terjaga.</h4>
            <a class="btn btn-about" href="pages/tentang-kami.php">Selengkapnya</a>
        </div>
        <div class="img-about">
            <img src="assets/img/img-about.png" alt="image produk about" width="480px" height="529px">
        </div>
    </section>
    <!-- Akhir About -->

    <!-- Awal Produk Favorite -->
    <section class="produk-favorite-section">
        <div class="header-produk-favorite">
            <div class="title-favorite">
                <h1>Favorite <span>Pelanggan</span></h1>
            </div>
            <a class="btn btn-lihatProduk fs-6" href="pages/produk.php">Lihat Produk ></a>
        </div>
<<<<<<< HEAD
        <div class="produk-favorite">
=======
        <div class="produk-favorite" data-favorite-slider>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
            <?php if ($favoriteProducts && mysqli_num_rows($favoriteProducts) > 0) : ?>
                <?php while ($product = mysqli_fetch_assoc($favoriteProducts)) : ?>
                    <?php
                    $image = !empty($product['gambar_produk'])
                        ? 'uploads/produk/' . $product['gambar_produk']
                        : 'assets/img/img-produk/produk (1).png';
                    $variants = [];
                    foreach (explode('|', $product['varian_data'] ?? '') as $variantRaw) {
                        if ($variantRaw === '') {
                            continue;
                        }

                        [$idVarian, $berat, $harga] = array_pad(explode(':', $variantRaw), 3, 0);
                        $variants[] = [
                            'id_varian' => (int) $idVarian,
                            'berat' => (int) $berat,
                            'harga' => (float) $harga,
                        ];
                    }
                    $firstVariant = $variants[0] ?? null;
                    ?>
                    <div class="card-produk favorite-db-card" style="width: 15rem;">
                        <a class="product-image-link" href="pages/detail_produk.php?id=<?= e_user($product['id_produk']); ?>">
                            <img src="<?= e_user($image); ?>" class="card-img-top" alt="<?= e_user($product['nama_produk']); ?>">
                        </a>
                        <div class="card-body text-center">
                            <h5 class="card-title pb-2"><?= e_user($product['nama_produk']); ?></h5>
                            <h6 class="card-price" data-product-price><?= rupiah_user($firstVariant['harga'] ?? $product['harga']); ?></h6>
                            <p class="card-desc"><?= e_user($product['deskripsi'] ?: 'Camilan gurih-manis pedas, renyah dan bikin nagih.'); ?></p>
                            <form class="weight-addCart d-flex justify-content-around" action="process/keranjang.php" method="post">
                                <input type="hidden" name="action" value="add">
                                <select class="favorite-weight-select" name="id_varian" aria-label="Berat produk" data-variant-select>
                                    <?php foreach ($variants as $variant) : ?>
                                        <option value="<?= e_user($variant['id_varian']); ?>" data-price="<?= e_user(rupiah_user($variant['harga'])); ?>">
                                            <?= e_user($variant['berat']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn add-cart" <?= !$firstVariant ? 'disabled' : ''; ?>>+ Keranjang</button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="empty-favorite-note">Belum ada produk favorit.</div>
            <?php endif; ?>
        </div>
    </section>
    <!-- Akhir Produk Favorite -->

    <!-- Awal Ulasan -->
    <section class="ulasan">
        <div class="header-ulasan">
            <h1><span>Ulasan</span> Pelanggan</h1>
            <div>
                <a class="btn add-ulasan" href="users/login.php">+ Ulasan Anda</a>
            </div>
        </div>
        <div class="ulasan-pelanggan">
<<<<<<< HEAD
            <div class="row">
                <?php if ($visibleReviews && mysqli_num_rows($visibleReviews) > 0) : ?>
                    <?php while ($review = mysqli_fetch_assoc($visibleReviews)) : ?>
                <div class="col-md-3">
                    <div class="card" style="width: 20rem;">
                        <div class="card-ulasan">
                            <h5 class="nama-ulasan"><?= e_user($review['nama_pelanggan']); ?></h5>
                            <p class="desc-ulasan fst-italic">"<?= e_user($review['isi_ulasan']); ?>"</p>
                        </div>
                    </div>
                </div>
                    <?php endwhile; ?>
                <?php else : ?>
                    <div class="col-12">
                        <div class="empty-favorite-note">Belum ada ulasan yang ditampilkan.</div>
                    </div>
                <?php endif; ?>
            </div>
=======
            <?php if (count($visibleReviews) > 0) : ?>
                <div class="ulasan-marquee">
                    <div class="ulasan-track">
                        <?php for ($loop = 0; $loop < 2; $loop++) : ?>
                            <?php foreach ($visibleReviews as $review) : ?>
                                <div class="review-slide">
                                    <div class="card" style="width: 20rem;">
                                        <div class="card-ulasan">
                                            <h5 class="nama-ulasan"><?= e_user($review['nama_pelanggan']); ?></h5>
                                            <p class="desc-ulasan fst-italic">"<?= e_user($review['isi_ulasan']); ?>"</p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endfor; ?>
                    </div>
                </div>
                <?php else : ?>
                <div class="empty-favorite-note">Belum ada ulasan yang ditampilkan.</div>
                <?php endif; ?>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
        </div>
    </section>
    <!-- Akhir Ulasan -->

    <!-- Awal Footer -->
    <footer>
        <div class="nav-footer d-flex justify-content-evenly align-items-start">
            <div class="logo-footer">
                <img src="assets/img/logo-web.png" alt="logo-footer" width="100px">
            </div>
            <div class="text-footer text-white">
                <h3>Butuh Cemilan?</h3>
                <li class="pt-3">Temukan berbagai pilihan makanan dan lakukan pemesanan dengan mudah.</li>
            </div>
            <div class="kontak-footer text-white">
                <h3>Kontak</h3>
<<<<<<< HEAD
                <li class="pt-3">083896066373</li>
                <li class="pt-2">cemalcemiltehlilis@mail.com</li>
                <li class="pt-2">Jl. Juragan sinda 3 Rt06/01 No.17, <br> Kota Depok, Jawa Barat 16425, Indonesia</li>
=======
                <li class="pt-3"><a href="tel:+6285210577818">+62 852-1057-7818</a></li>
                <li class="pt-2"><a href="mailto:Lilisrohayahati1066@gmail.com">Lilisrohayahati1066@gmail.com</a></li>
                <li class="pt-2"><a href="https://www.google.com/maps/search/?api=1&query=Jl.%20Juragan%20Sinda%203%20Rt06%2F01%20No.17%2C%20Kota%20Depok%2C%20Jawa%20Barat%2016425%2C%20Indonesia" target="_blank" rel="noopener">Jl. Juragan Sinda 3 Rt06/01 No.17, <br> Kota Depok, Jawa Barat 16425, Indonesia</a></li>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
            </div>
            <div class="jam-footer text-white">
                <h3>Jam Operasional</h3>
                <li class="pt-3">Setiap Hari</li>
                <li class="pt-2">Pukul 07.30 - 21.00</li>
            </div>
        </div>
        <div class="batas"></div>
        <div class="copyright text-center p-3 text-white">
            <h6>All Rights Reserved • Copyright Cemal Cemil ala Teh Lilis by KP-08</h6>
        </div>
    </footer>
    <!-- Akhir Footer -->

    <script src="assets\js\popper.min.js"></script>
    <script src="assets\js\bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('[data-variant-select]').forEach((select) => {
            const price = select.closest('.card-body')?.querySelector('[data-product-price]');
            const syncPrice = () => {
                const selected = select.options[select.selectedIndex];
                if (price && selected?.dataset.price) {
                    price.textContent = selected.dataset.price;
                }
            };

            select.addEventListener('change', syncPrice);
            syncPrice();
        });
<<<<<<< HEAD
=======

>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
    </script>
</body>

</html>
