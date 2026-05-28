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
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item fs-5">
                        <a class="nav-link" href="pages/produk.php">Produk</a>
                    </li>
                    <li class="nav-item fs-5">
                        <a class="nav-link" href="pages/tentangKami.php">Tentang Kami</a>
                    </li>
                    <li class="nav-item fs-5">
                        <a class="nav-link" href="pages/kontak.php">Kontak</a>
                    </li>
                </ul>
                <div class="btn-login-homePage">
                    <a class="btn text-white" href="users/login.php">Masuk</a>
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
            <a class="btn btn-home text-white mt-2" href="#" role="button">Pesan Sekarang</a>
        </div>
        <div class="img-home">
            <img class="img-fluid" src="assets/img/img-home.png" width="300" alt="Banner Produk Cemal Cemil ala Teh Lilis">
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
            <a class="btn btn-about" href="#">Selengkapnya</a>
        </div>
        <div class="img-about">
            <img class="img-fluid" src="assets/img/img-about.png" alt="image produk about" width="480" height="529">
        </div>
    </section>
    <!-- Akhir About -->

    <!-- Awal Produk Favorite -->
    <section class="produk-favorite-section">
        <div class="header-produk-favorite">
            <div class="title-favorite">
                <h1>Favorite <span>Pelanggan</span></h1>
            </div>
            <a class="btn btn-lihatProduk fs-6" href="#">Lihat Produk ></a>
        </div>
        <div class="produk-favorite">
            <div class="row">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card-produk mx-auto" style="width: 15rem;">
                        <img src="assets/img/img-produk/produk (1).png" class="card-img-top" alt="Produk Favorite">
                        <div class="card-body text-center">
                            <h5 class="card-title pb-2">Kacang Thailand</h5>
                            <h6 class="card-price">Rp 30.000</h6>
                            <p class="card-desc">Kacang Thailand gurih-manis pedas, renyah dan bikin nagih.</p>
                            <div class="weight-addCart d-flex justify-content-around">
                                <div class="dropdown">
                                    <a class="btn dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Berat
                                    </a>

                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#">200 Gram</a></li>
                                        <li><a class="dropdown-item" href="#">400 Gram</a></li>
                                        <li><a class="dropdown-item" href="#">600 Gram</a></li>
                                    </ul>
                                </div>
                                <a href="#" class="btn add-cart">+ Keranjang</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card-produk mx-auto" style="width: 15rem;">
                        <img src="assets/img/img-produk/produk (1).png" class="card-img-top" alt="Produk Favorite">
                        <div class="card-body text-center">
                            <h5 class="card-title pb-2">Kacang Thailand</h5>
                            <h6 class="card-price">Rp 30.000</h6>
                            <p class="card-desc">Kacang Thailand gurih-manis pedas, renyah dan bikin nagih.</p>
                            <div class="weight-addCart d-flex justify-content-around">
                                <div class="dropdown">
                                    <a class="btn dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Berat
                                    </a>

                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#">200 Gram</a></li>
                                        <li><a class="dropdown-item" href="#">400 Gram</a></li>
                                        <li><a class="dropdown-item" href="#">600 Gram</a></li>
                                    </ul>
                                </div>
                                <a href="#" class="btn add-cart">+ Keranjang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Akhir Produk Favorite -->

    <!-- Awal Ulasan -->
    <section class="ulasan">
        <div class="header-ulasan">
            <h1><span>Ulasan</span> Pelanggan</h1>
            <div>
                <button class="btn add-ulasan">+ Ulasan Anda</button>
            </div>
        </div>
        <div class="ulasan-pelanggan">
            <div class="row">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card mx-auto" style="width: 20rem;">
                        <div class="card-ulasan">
                            <h5 class="nama-ulasan">Noval Ilyas</h5>
                            <p class="desc-ulasan fst-italic">"Some quick example text to build on the card title and make up the bulk of the card’s content."</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card mx-auto" style="width: 20rem;">
                        <div class="card-ulasan">
                            <h5 class="nama-ulasan">Noval Ilyas</h5>
                            <p class="desc-ulasan fst-italic">"Some quick example text to build on the card title and make up the bulk of the card’s content."</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Awal Ulasan -->

    <!-- Awal Footer -->
    <footer>
        <div class="nav-footer d-flex justify-content-evenly align-items-center">
            <div class="logo-footer">
                <img src="assets/img/logo-web.png" alt="logo-footer" width="100px">
            </div>
            <div class="text-footer text-white">
                <h3>Butuh Cemilan?</h3>
                <li class="pt-3">Temukan berbagai pilihan makanan dan lakukan pemesanan dengan mudah.
                    Navigasi cepat</li>
            </div>
            <div class="menu-footer text-white">
                <h3>Menu</h3>
                <li class="pt-3"><a href="">Beranda</a></li>
                <li class="pt-2"><a href="">Produk</a></li>
                <li class="pt-2"><a href="">Tentang Kami</a></li>
                <li class=" pt-2"><a href="">Kontak</a></li>
            </div>
            <div class="kontak-footer text-white">
                <h3>Kontak</h3>
                <li class="pt-3">083896066373 </li>
                <li class="pt-2">cemalcemiltehlilis@mail.com</li>
                <li class="pt-2">Jl. Juragan sinda 3 Rt06/01 No.17, <br> Kota Depok, Jawa Barat 16425, Indonesia</li>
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
</body>

</html>