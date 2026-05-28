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
        <div class="login-card">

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

            <!-- Form Login -->
            <form action="proses_login.php" method="POST">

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
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control custom-input"
                        id="password"
                        name="password"
                        placeholder="Masukan Password"
                        required>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    Masuk
                </button>

            </form>

            <!-- Register Link -->
            <div class="register-text text-center mt-4">
                Sudah Punya Akun?
                <a href="register.php">Daftar</a>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="../assets/js/popper.min.js"></script>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>