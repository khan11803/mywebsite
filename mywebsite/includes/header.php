<?php
/**
 * includes/header.php — Shared page head and navigation.
 *
 * Pages set $page_title before including this file. Public portfolio pages
 * set $public_page to avoid requiring the demo database just to render.
 */
require_once __DIR__ . '/auth.php';
if (empty($public_page)) {
    require_once __DIR__ . '/config.php';
}

$flash = get_flash();
$user  = isset($conn) && is_logged_in() ? current_user($conn) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($page_description ?? 'Aamir Muhammad — junior web developer portfolio.') ?>">
    <meta name="theme-color" content="#2c3e50">
    <title><?= e($page_title ?? 'Portfolio') ?> | Aamir Muhammad</title>
    <!-- Bootstrap 5 theme: Bootswatch "Flatly" (free theme), stored locally -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">◆ Aamir Muhammad</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNav" aria-controls="mainNav"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Portfolio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#projects">Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="app.php">PHP Demo</a>
                </li>
                <?php if ($user): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">Profile</a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link">Hi, <?= e($user['name']) ?></span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="logout.php" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <button type="submit" class="btn btn-outline-light btn-sm mt-1 ms-lg-2">Logout</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm mt-1 ms-lg-2" href="register.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
            <?= e($flash['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
