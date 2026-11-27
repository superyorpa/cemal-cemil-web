<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';

require_admin_login();

$pageTitle = $pageTitle ?? 'Admin';
$activeMenu = $activeMenu ?? 'dashboard';
$baseUrl = $baseUrl ?? '../..';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle); ?> - Cemal Cemil Admin</title>
    <link rel="stylesheet" href="<?= $baseUrl; ?>/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= $baseUrl; ?>/assets/css/admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="admin-body <?= $bodyClass ?? ''; ?>">
    <div class="admin-shell">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <main class="admin-main">
            <?php if (($hideTopbar ?? false) === false) : ?>
            <header class="admin-topbar">
                <button class="menu-toggle" type="button" aria-label="Buka menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <div>
                    <p class="eyebrow mb-1">Cemal Cemil ala Teh Lilis</p>
                    <h1><?= e($pageTitle); ?></h1>
                </div>
                <div class="admin-profile">
                    <div class="avatar">A</div>
                    <div>
                        <strong><?= e(current_admin_name()); ?></strong>
                        <span>Pengelola toko</span>
                    </div>
                </div>
            </header>
            <?php endif; ?>
