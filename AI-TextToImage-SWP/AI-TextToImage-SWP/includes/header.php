<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($siteName) ?> | <?= htmlspecialchars($tagline) ?></title>
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
    <link rel="icon" href="<?= url('assets/img/favicon.svg') ?>">
</head>
<body>
<div class="noise"></div>

<header class="site-header">
    <a class="brand" href="<?= url('index.php') ?>">
        <span class="brand-icon">✦</span>
        <span>
            <strong><?= htmlspecialchars($siteName) ?></strong>
            <small><?= htmlspecialchars($tagline) ?></small>
        </span>
    </a>

    <button class="menu-toggle" id="menuToggle" aria-label="Open menu">☰</button>

    <nav class="main-nav" id="mainNav">
        <a class="<?= activePage('index.php') ?>" href="<?= url('index.php') ?>">Home</a>
        <a class="<?= activePage('generate.php') ?>" href="<?= url('generate.php') ?>">Generate</a>
        <a class="<?= activePage('gallery.php') ?>" href="<?= url('gallery.php') ?>">Gallery</a>
        <a class="<?= activePage('pricing.php') ?>" href="<?= url('pricing.php') ?>">Pricing</a>
        <a class="<?= activePage('about.php') ?>" href="<?= url('about.php') ?>">About</a>
        <?php if (isset($_SESSION["user"])): ?>
            <a class="nav-pill" href="<?= url('auth/logout.php') ?>">Logout</a>
        <?php else: ?>
            <a class="nav-pill" href="<?= url('auth/login.php') ?>">Login</a>
        <?php endif; ?>
    </nav>
</header>

<main>
