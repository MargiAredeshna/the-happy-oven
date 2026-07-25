<?php
/**
 * The Happy Oven - Site Header
 */
if (!isset($pdo)) {
    require_once __DIR__ . '/functions.php';
}
$cartCount = getCartCount();
$flash = getFlash();
$pageTitle = $pageTitle ?? SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="The Happy Oven - Freshly baked cakes, breads, pastries, cookies, cupcakes and donuts. Order online for delivery.">
    <title><?= clean($pageTitle) ?> | <?= SITE_NAME ?></title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lora:ital,wght@0,400;0,600;1,400&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= SITE_URL ?>/css/style.css" rel="stylesheet">
    <script>window.SITE_URL = '<?= SITE_URL ?>';</script>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-telephone me-1"></i> <?= SITE_PHONE ?>
                <span class="mx-2">|</span>
                <i class="bi bi-envelope me-1"></i> <?= SITE_EMAIL ?>
            </div>
            <div class="social">
                <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-bakery">
        <div class="container">
            <a class="navbar-brand" href="<?= SITE_URL ?>/index.php">
                <span class="brand-icon"><i class="bi bi-cup-hot-fill"></i></span>
                The Happy Oven
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link <?= isActive('index.php') ?>" href="<?= SITE_URL ?>/index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link <?= isActive('shop.php') ?>" href="<?= SITE_URL ?>/shop.php">Shop</a></li>
                    <li class="nav-item"><a class="nav-link <?= isActive('about.php') ?>" href="<?= SITE_URL ?>/about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link <?= isActive('contact.php') ?>" href="<?= SITE_URL ?>/contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link <?= isActive('faq.php') ?>" href="<?= SITE_URL ?>/faq.php">FAQ</a></li>
                </ul>
                <div class="nav-icons d-flex align-items-center">
                    <a href="<?= SITE_URL ?>/shop.php" class="nav-icon" title="Search"><i class="bi bi-search"></i></a>
                    <?php if (isCustomer()): ?>
                        <a href="<?= SITE_URL ?>/account.php" class="nav-icon" title="My Account"><i class="bi bi-person-fill"></i></a>
                    <?php else: ?>
                        <a href="<?= SITE_URL ?>/login.php" class="nav-icon" title="Login"><i class="bi bi-person"></i></a>
                    <?php endif; ?>
                    <a href="<?= SITE_URL ?>/cart.php" class="nav-icon" title="Cart">
                        <i class="bi bi-bag"></i>
                        <?php if ($cartCount > 0): ?>
                            <span class="cart-badge"><?= $cartCount ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <?php if ($flash): ?>
    <div class="container mt-3">
        <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : clean($flash['type']) ?> alert-bakery alert-dismissible fade show" role="alert">
            <?= clean($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>
