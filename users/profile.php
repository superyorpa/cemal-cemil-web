<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cemal-Cemil</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/profile.css">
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

    <div class="profile-page">

        <!-- Tombol Back -->

        <a href="index.php" class="btn-back">
            <img src="../assets/img/icon-back.png" alt="icon back" width="15px">
        </a>
        <!-- Form Profile -->
        <div class="profile-wrapper">

            <!-- Foto Profile -->
            <div class="profile-img mb-3">
                <img src="../assets/img/icon-user.png" alt="icon user" width="150px">
            </div>

            <form action="" method="POST" class="profile-form">

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="nama" name="nama">
                </div>

                <div class="mb-3">
                    <label for="telepon" class="form-label">No. Telepon</label>
                    <input type="text" class="form-control" id="telepon" name="telepon">
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <input type="text" class="form-control" id="alamat" name="alamat">
                </div>

                <button type="submit" class="btn btn-simpan w-100">
                    Simpan
                </button>

                <a href="logout.php" class="btn btn-logout w-100 mt-2">
                    Logout
                </a>

            </form>
        </div>

    </div>


    <script src="../assets/js/popper.min.js"></script>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>
