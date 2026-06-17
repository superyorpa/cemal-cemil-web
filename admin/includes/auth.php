<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function admin_is_logged_in()
{
    return isset($_SESSION['admin_id']);
}

function require_admin_login()
{
    if (admin_is_logged_in()) {
        return;
    }

    header('Location: ' . admin_login_url());
    exit;
}

function current_admin_name()
{
    return $_SESSION['admin_name'] ?? 'Admin';
}

function current_admin_email()
{
    if (!empty($_SESSION['admin_email'])) {
        return $_SESSION['admin_email'];
    }

    global $conn;

    if (!$conn || empty($_SESSION['admin_id'])) {
        return 'admin@cemalcemil.local';
    }

    $idAdmin = (int) $_SESSION['admin_id'];
    $stmt = mysqli_prepare($conn, 'SELECT email FROM admin WHERE id_admin = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $idAdmin);
    mysqli_stmt_execute($stmt);
    $admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!empty($admin['email'])) {
        $_SESSION['admin_email'] = $admin['email'];
        return $admin['email'];
    }

    return 'admin@cemalcemil.local';
}

function admin_login_url()
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/admin/login.php');
    $adminPosition = strpos($scriptName, '/admin/');

    if ($adminPosition === false) {
        return 'login.php';
    }

    return substr($scriptName, 0, $adminPosition) . '/admin/login.php';
}
