<?php
require_once __DIR__ . '/includes/auth.php';

if (pelanggan_is_logged_in()) {
    header('Location: index.php');
    exit;
}

$loginError = pelanggan_flash('login_error');
$loginSuccess = pelanggan_flash('login_success');
<<<<<<< HEAD
=======
$redirect = $_GET['redirect'] ?? '../users/index.php';
$backUrl = pelanggan_is_logged_in() ? 'index.php' : '../index.php';
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cemal-Cemil</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/login.css">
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

    <div class="login-wrapper">
<<<<<<< HEAD
        <div class="login-card">

=======
        <a class="login-back-button" href="<?= e_user($backUrl); ?>" aria-label="Kembali ke beranda">
            <img src="../assets/img/icon-back.png" alt="icon back" width="15">
        </a>
        <div class="login-card">
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
            <!-- Logo -->
            <div class="text-center">
                <img
                    src="../assets/img/logo-web.png"
                    alt="Logo Cemal Cemil Ala Teh Lilis"
                    class="logo">
            </div>

            <!-- Title -->
            <h3 class="login-title text-center">
                Selamat Datang <span>Kembali!</span>
            </h3>

            <?php if ($loginError !== '') : ?>
                <div class="auth-alert auth-alert-error"><?= e_user($loginError); ?></div>
            <?php endif; ?>

            <?php if ($loginSuccess !== '') : ?>
                <div class="auth-alert auth-alert-success"><?= e_user($loginSuccess); ?></div>
            <?php endif; ?>

            <!-- Form Login -->
            <form action="../process/proses_login.php" method="POST">
<<<<<<< HEAD
=======
                <input type="hidden" name="redirect" value="<?= e_user($redirect); ?>">
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e

                <div class="mb-3">
                    <label for="username" class="form-label">Username atau Email</label>
                    <input
                        type="text"
                        class="form-control custom-input"
                        id="username"
                        name="username"
                        placeholder="Masukan Username atau Email"
                        required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-field">
                        <input
                            type="password"
                            class="form-control custom-input"
                            id="password"
                            name="password"
                            placeholder="Masukan Password"
                            autocomplete="current-password"
                            required>
                        <button class="password-toggle" type="button" data-password-toggle data-target="password" aria-label="Lihat password">
                            <svg class="icon-eye" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 5C7 5 3.1 8.1 1.5 12c1.6 3.9 5.5 7 10.5 7s8.9-3.1 10.5-7C20.9 8.1 17 5 12 5Zm0 11.5A4.5 4.5 0 1 1 12 7a4.5 4.5 0 0 1 0 9.5Zm0-2A2.5 2.5 0 1 0 12 9a2.5 2.5 0 0 0 0 5.5Z" />
                            </svg>
                            <svg class="icon-eye-off" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M3.3 2 22 20.7 20.7 22l-3.1-3.1A11.7 11.7 0 0 1 12 20C7 20 3.1 16.9 1.5 13c.8-1.9 2.1-3.6 3.8-4.9L2 4.7 3.3 2Zm4.1 8.3A4.5 4.5 0 0 0 12 17c1 0 1.9-.3 2.6-.8l-1.7-1.7a2.5 2.5 0 0 1-3.4-3.4l-2.1-2.1Zm4.6-5.3c5 0 8.9 3.1 10.5 7-.5 1.2-1.3 2.4-2.2 3.4l-3-3A4.5 4.5 0 0 0 11.6 7l-2-2A12 12 0 0 1 12 5Z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    Login
                </button>

            </form>

            <!-- Register Link -->
            <div class="register-text text-center mt-4">
                Belum punya akun?
                <a href="register.php">Daftar</a>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="../assets/js/popper.min.js"></script>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((button) => {
            const input = document.getElementById(button.dataset.target);

            button.addEventListener('click', () => {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                button.classList.toggle('is-hidden', !isHidden);
                button.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Lihat password');
            });
        });
    </script>
</body>

</html>
