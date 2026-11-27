<?php
session_start();

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard/index.php');
    exit;
}

$loginError = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Cemal Cemil</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
    <main class="login-page simple-login">
<<<<<<< HEAD
=======
        <a class="admin-login-back-button" href="../index.php" aria-label="Kembali ke beranda">
            <img src="../assets/img/icon-back.png" alt="icon back" width="15">
        </a>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
        <form class="login-card" action="../process/login_admin.php" method="post">
            <img class="login-logo" src="../assets/img/logo-web.png" alt="Cemal Cemil ala Teh Lilis">
            <h1 class="login-greeting">
                <span>Halo,</span> Admin!
            </h1>
            <?php if ($loginError !== '') : ?>
                <div class="login-alert"><?= htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <div class="mb-3">
                <label class="login-label" for="nama_admin">Username atau Email</label>
                <input class="login-input" id="nama_admin" name="nama_admin" type="text" placeholder="Masukan Username atau Email" autocomplete="username" required>
            </div>
            <div class="mb-4">
                <label class="login-label" for="password">Password</label>
                <div class="admin-password-field">
                    <input class="login-input" id="password" name="password" type="password" placeholder="Masukan Password" autocomplete="current-password" required>
                    <button class="admin-password-toggle" type="button" data-password-toggle data-target="password" aria-label="Lihat password">
                        <svg class="icon-eye" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 5C7 5 3.1 8.1 1.5 12c1.6 3.9 5.5 7 10.5 7s8.9-3.1 10.5-7C20.9 8.1 17 5 12 5Zm0 11.5A4.5 4.5 0 1 1 12 7a4.5 4.5 0 0 1 0 9.5Zm0-2A2.5 2.5 0 1 0 12 9a2.5 2.5 0 0 0 0 5.5Z" />
                        </svg>
                        <svg class="icon-eye-off" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M3.3 2 22 20.7 20.7 22l-3.1-3.1A11.7 11.7 0 0 1 12 20C7 20 3.1 16.9 1.5 13c.8-1.9 2.1-3.6 3.8-4.9L2 4.7 3.3 2Zm4.1 8.3A4.5 4.5 0 0 0 12 17c1 0 1.9-.3 2.6-.8l-1.7-1.7a2.5 2.5 0 0 1-3.4-3.4l-2.1-2.1Zm4.6-5.3c5 0 8.9 3.1 10.5 7-.5 1.2-1.3 2.4-2.2 3.4l-3-3A4.5 4.5 0 0 0 11.6 7l-2-2A12 12 0 0 1 12 5Z" />
                        </svg>
                    </button>
                </div>
            </div>
            <button class="login-button" type="submit">Login</button>
        </form>
    </main>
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
