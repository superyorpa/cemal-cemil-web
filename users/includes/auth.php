<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function pelanggan_is_logged_in()
{
    return isset($_SESSION['pelanggan_id']);
}

function require_pelanggan_login()
{
    if (pelanggan_is_logged_in()) {
        return;
    }

    header('Location: ../users/login.php');
    exit;
}

function current_pelanggan_name()
{
    return $_SESSION['pelanggan_name'] ?? 'Pelanggan';
}

function current_pelanggan_username()
{
    return $_SESSION['pelanggan_username'] ?? '';
}

function current_pelanggan_email()
{
    return $_SESSION['pelanggan_email'] ?? '';
}

function current_pelanggan_id()
{
    return (int) ($_SESSION['pelanggan_id'] ?? 0);
}

function pelanggan_flash($key)
{
    $message = $_SESSION[$key] ?? '';
    unset($_SESSION[$key]);

    return $message;
}

function e_user($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function rupiah_user($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}
