<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_pelanggan_login();

$profileError = pelanggan_flash('profile_error');
$profileSuccess = pelanggan_flash('profile_success');
$pelanggan = [
    'nama_pelanggan' => current_pelanggan_name(),
    'email' => current_pelanggan_email(),
    'no_hp' => '',
    'alamat' => '',
];

if ($conn) {
    $idPelanggan = current_pelanggan_id();
    $stmt = mysqli_prepare($conn, 'SELECT nama_pelanggan, email, no_hp, alamat FROM pelanggan WHERE id_pelanggan = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $idPelanggan);
    mysqli_stmt_execute($stmt);
    $result = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($result) {
        $pelanggan = $result;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Pelanggan - Cemal-Cemil</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/profile.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
</head>

<body>
    <div class="profile-page">
        <a href="index.php" class="btn-back">
            <img src="../assets/img/icon-back.png" alt="icon back" width="15">
        </a>

        <div class="profile-wrapper">
            <div class="profile-img mb-3">
                <img src="../assets/img/icon-user.png" alt="icon user" width="125">
            </div>

            <?php if ($profileError !== '') : ?>
                <div class="profile-alert profile-alert-error"><?= e_user($profileError); ?></div>
            <?php endif; ?>

            <?php if ($profileSuccess !== '') : ?>
                <div class="profile-alert profile-alert-success"><?= e_user($profileSuccess); ?></div>
            <?php endif; ?>

            <form action="../process/profile_pelanggan.php" method="POST" class="profile-form">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?= e_user($pelanggan['nama_pelanggan']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= e_user($pelanggan['email']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="no_hp" class="form-label">No. Telepon</label>
                    <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= e_user($pelanggan['no_hp']); ?>">
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea class="form-control profile-textarea" id="alamat" name="alamat"><?= e_user($pelanggan['alamat']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password Baru</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Kosongkan jika tidak diubah">
                </div>

                <div class="mb-3">
                    <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="Ulangi password baru">
                </div>

                <button type="submit" class="btn btn-simpan w-100">Simpan</button>

<<<<<<< HEAD
                <a href="../process/logout_pelanggan.php" class="btn btn-logout w-100 mt-2">Logout</a>
=======
                <a href="../process/logout_pelanggan.php" class="btn btn-logout w-100 mt-2" onclick="return confirm('Yakin ingin logout?');">Logout</a>
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
            </form>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>
