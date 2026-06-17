<?php
require_once __DIR__ . '/includes/auth.php';

if (pelanggan_is_logged_in()) {
    header('Location: index.php');
    exit;
}

$registerError = pelanggan_flash('register_error');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cemal-Cemil</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/register.css">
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

    <div class="register-wrapper">
        <div class="register-card">

            <!-- Logo -->
            <div class="text-center">
                <img
                    src="../assets/img/logo-web.png"
                    alt="Logo Cemal Cemil Ala Teh Lilis"
                    class="logo">
            </div>

            <!-- Title -->
            <div class="text-center">
                <h3 class="register-title">
                    Daftar <span>Sekarang!</span>
                </h3>
                <p class="register-subtitle">
                    Daftar untuk mulai melihat dan mengakses<br>
                    katalog produk kami.
                </p>
            </div>

            <?php if ($registerError !== '') : ?>
                <div class="auth-alert auth-alert-error"><?= e_user($registerError); ?></div>
            <?php endif; ?>

            <!-- Form Register -->
            <form action="../process/proses_daftar.php" method="POST">

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input
                        type="text"
                        class="form-control custom-input"
                        id="nama"
                        name="nama"
                        placeholder="Masukan Nama"
                        required>
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input
                        type="text"
                        class="form-control custom-input"
                        id="username"
                        name="username"
                        placeholder="Masukan Username"
                        required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control custom-input"
                        id="email"
                        name="email"
                        placeholder="Masukan Email"
                        required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control custom-input"
                        id="password"
                        name="password"
                        placeholder="Masukan Password"
                        required>
                </div>

                <button type="submit" class="btn btn-register w-100">
                    Daftar
                </button>

            </form>

            <!-- Login Link -->
            <div class="login-text text-center mt-3">
                Kembali ke
                <a href="login.php">Login</a>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="../assets/js/popper.min.js"></script>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>

</body>

</html>
