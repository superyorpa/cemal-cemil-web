<?php

session_start();
unset(
    $_SESSION['pelanggan_id'],
    $_SESSION['pelanggan_name'],
    $_SESSION['pelanggan_username'],
    $_SESSION['pelanggan_email'],
    $_SESSION['cart']
);

header('Location: ../users/login.php');
exit;
