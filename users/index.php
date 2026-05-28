<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cemal-Cemil</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/index.css">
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
                <img src="../assets/img/logo-web.png" alt="Cemal-Cemil ala Teh Lilis" width="30" height="24">
            </a>
            <div class="navbar-actions">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-auto gap-5">
                    <li class="nav-item fs-5">
                        <a class="nav-link" href="../index.php">Beranda</a>
                    </li>
                    <li class="nav-item fs-5">
                        <a class="nav-link" href="produk.php">Produk</a>
                    </li>
                    <li class="nav-item fs-5">
                        <a class="nav-link" href="#">Tentang Kami</a>
                    </li>
                    <li class="nav-item fs-5">
                        <a class="nav-link" href="kontak.php">Kontak</a>
                    </li>
                </ul>
                <div class="user-cart">
                    <ul class="d-flex gap-4 sm:flex-column">
                        <li><a href="../users/profile.php">
                                <svg width="25" height="25" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15 16.875C19.6582 16.875 23.4375 13.0957 23.4375 8.4375C23.4375 3.7793 19.6582 0 15 0C10.3418 0 6.5625 3.7793 6.5625 8.4375C6.5625 13.0957 10.3418 16.875 15 16.875ZM22.5 18.75H19.2715C17.9707 19.3477 16.5234 19.6875 15 19.6875C13.4766 19.6875 12.0352 19.3477 10.7285 18.75H7.5C3.35742 18.75 0 22.1074 0 26.25V27.1875C0 28.7402 1.25977 30 2.8125 30H27.1875C28.7402 30 30 28.7402 30 27.1875V26.25C30 22.1074 26.6426 18.75 22.5 18.75Z" fill="white" />
                                </svg>
                            </a></li>
                        <li> <a href="#" data-bs-toggle="modal" data-bs-target="#modalKeranjang">
                                <svg width="25" height="25" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M26.2873 18.75H11.0194L11.3603 20.625H25.3404C26.1425 20.625 26.737 21.4629 26.5593 22.3429L26.2719 23.7653C27.2454 24.2969 27.9167 25.4196 27.9167 26.7187C27.9167 28.547 26.5876 30.026 24.9571 29.9996C23.4038 29.9745 22.1264 28.5564 22.0844 26.8094C22.0615 25.8551 22.4014 24.9901 22.9596 24.3749H12.0404C12.5809 24.9706 12.9167 25.8003 12.9167 26.7187C12.9167 28.5828 11.535 30.0838 9.86094 29.9964C8.37448 29.9187 7.16557 28.5676 7.08745 26.8958C7.02714 25.6047 7.63099 24.4668 8.54844 23.8731L4.88974 3.75H1.25C0.559636 3.75 0 3.12041 0 2.34375V1.40625C0 0.62959 0.559636 0 1.25 0H6.59005C7.18386 0 7.69568 0.46998 7.81469 1.12441L8.29208 3.75H28.7495C29.5516 3.75 30.1462 4.58795 29.9684 5.46791L27.5063 17.6554C27.3769 18.2957 26.871 18.75 26.2873 18.75ZM21.25 9.84375H18.75V7.5C18.75 6.98221 18.3769 6.5625 17.9167 6.5625H17.0833C16.6231 6.5625 16.25 6.98221 16.25 7.5V9.84375H13.75C13.2897 9.84375 12.9167 10.2635 12.9167 10.7812V11.7187C12.9167 12.2365 13.2897 12.6562 13.75 12.6562H16.25V15C16.25 15.5178 16.6231 15.9375 17.0833 15.9375H17.9167C18.3769 15.9375 18.75 15.5178 18.75 15V12.6562H21.25C21.7103 12.6562 22.0833 12.2365 22.0833 11.7187V10.7812C22.0833 10.2635 21.7103 9.84375 21.25 9.84375Z" fill="white" />
                                </svg>
                            </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <!-- Akhir Navbar -->

    <!-- Awal Popup Keranjang -->

    <div class="modal fade" id="modalKeranjang" tabindex="-1" aria-labelledby="modalKeranjangLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-keranjang">
            <div class="modal-content keranjang-content">

                <div class="keranjang-header">
                    <h5 id="modalKeranjangLabel">Keranjang Saya</h5>
                    <button type="button" class="btn-close-keranjang" data-bs-dismiss="modal" aria-label="Close">
                        x
                    </button>
                </div>

                <div class="keranjang-body">

                    <!-- Item Keranjang 1 -->
                    <div class="keranjang-item">
                        <div>
                            <h6>Kacang Thailand</h6>
                            <p>Berat : 200</p>
                            <h5>Rp 30.000</h5>
                        </div>

                        <div class="qty-box">
                            <button type="button">−</button>
                            <span>1</span>
                            <button type="button">+</button>
                        </div>
                    </div>
                </div>

                <div class="keranjang-footer">
                    <div class="total-keranjang">
                        <span>Total</span>
                        <strong>Rp 30.000</strong>
                    </div>

                    <a href="#" class="btn btn-pesan-sekarang w-100">
                        Pesan Sekarang
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- Akhir Popup Keranjang -->

    <!-- Awal Home -->
    <section class="home-section d-flex justify-content-between align-items-center">
        <div class="text-home">
            <span class="text-lit p-2 text-white rounded-2">Butuh Cemilan ?</span>
            <h2 class="title-home text-white pt-3">Dari Dapur Ibu Lilis, Untuk <span>Kenikmatan</span> Anda</h2>
            <h5 class="subTitle-home text-white">Nikmati kelezatan camilan rumahan ala Ibu Lilis yang hadir untuk menemani setiap momen santai Anda.</h5>
            <a class="btn btn-home text-white mt-2" href="#" role="button">Pesan Sekarang</a>
        </div>
        <div class="img-home">
            <img class="img-fluid" src="../assets/img/img-home.png" width="300" alt="Banner Produk Cemal Cemil ala Teh Lilis">
        </div>
    </section>
    <!-- Akhir Home -->

    <!-- Awal Benefit -->
    <section class="benefit-section mt-5 mb-5 ps-3 pe-3">
        <div class="benefit-one text-center">
            <div class="icon-benefit">
                <img src="../assets/img/icon-benefit-1.png" alt="icon-benefit-1" width="50px" height="50px">
            </div>
            <h2 class="title-benefit pt-2">Rasa Khas</h2>
            <h3 class="subTitle-benefit fs-6">Dibuat dari resep pilihan dengan cita rasa autentik yang bikin nagih di setiap gigitan.</h3>
        </div>
        <div class="benefit-two text-center">
            <div class="icon-benefit">
                <img src="../assets/img/icon-benefit-2.png" alt="icon-benefit-2" width="50px" height="50px">
            </div>
            <h2 class="title-benefit pt-2">Bahan Berkualitas</h2>
            <h3 class="subTitle-benefit fs-6">Menggunakan bahan terbaik dan diproses dengan higienis untuk menjaga kualitas rasa.</h3>
        </div>
        <div class="benefit-three text-center">
            <div class="icon-benefit">
                <img src="../assets/img/icon-benefit-3.png" alt="icon-benefit-3" width="50px" height="50px">
            </div>
            <h2 class="title-benefit pt-2">Harga Terjangkau</h2>
            <h3 class="subTitle-benefit fs-6">Nikmati camilan enak dengan harga ramah di kantong untuk semua kalangan.</h3>
        </div>
    </section>
    <!-- Akhir Benefit -->

    <!-- Awal About -->
    <section class="about-section">
        <div class="text-about">
            <h2 class="title-about p-3 border border-white d-inline-block fs-5 text-white fw-light rounded-3">Cerita & Perjalanan Kami</h2>
            <h1 class="headline-about">Dari <span>Bahan</span> Terbaik Untuk <span>Rasa</span> Terbaik</h1>
            <h4 class="subTitle-about text-white">Usaha kami adalah bisnis kuliner keluarga turun-temurun yang berkembang dari skala kecil menjadi lebih luas. Dengan komitmen pada kualitas, setiap produk diolah mulai dari pemilihan bahan hingga pengemasan agar rasa dan mutunya tetap terjaga.</h4>
            <a class="btn btn-about" href="#">Selengkapnya</a>
        </div>
        <div class="img-about">
            <img class="img-fluid" src="../assets/img/img-about.png" alt="image produk about" width="480" height="529">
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
                        <img src="../assets/img/img-produk/produk (1).png" class="card-img-top" alt="Produk Favorite">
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
                        <img src="../assets/img/img-produk/produk (1).png" class="card-img-top" alt="Produk Favorite">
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
            </div>
        </div>
    </section>
    <!-- Awal Ulasan -->

    <!-- Awal Footer -->
    <footer>
        <div class="nav-footer d-flex justify-content-evenly">
            <div class="logo-footer">
                <img src="../assets/img/logo-web.png" alt="logo-footer" width="100px">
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




    <script src="../assets/js/popper.min.js"></script>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>

</body>

</html>