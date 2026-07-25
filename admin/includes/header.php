<?php
/**
 * Admin Header / Layout Start
 */
requireAdmin();
$adminName = $_SESSION['admin_name'] ?? 'Admin';
$currentPage = basename($_SERVER['PHP_SELF']);
$adminFlash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= clean($pageTitle ?? 'Admin') ?> | <?= SITE_NAME ?> Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= SITE_URL ?>/admin/css/admin.css" rel="stylesheet">
</head>
<body class="admin-body">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="brand"><i class="bi bi-cup-hot-fill"></i> Happy Oven</div>
        <div class="nav-section">Main</div>
        <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="<?= SITE_URL ?>/admin/index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>

        <div class="nav-section">Catalog</div>
        <a class="nav-link <?= str_starts_with($currentPage, 'categor') ? 'active' : '' ?>" href="<?= SITE_URL ?>/admin/categories.php"><i class="bi bi-grid"></i> Categories</a>
        <a class="nav-link <?= str_starts_with($currentPage, 'product') ? 'active' : '' ?>" href="<?= SITE_URL ?>/admin/products.php"><i class="bi bi-box-seam"></i> Products</a>

        <div class="nav-section">Sales</div>
        <a class="nav-link <?= str_starts_with($currentPage, 'order') ? 'active' : '' ?>" href="<?= SITE_URL ?>/admin/orders.php"><i class="bi bi-receipt"></i> Orders</a>
        <a class="nav-link <?= $currentPage === 'sales.php' ? 'active' : '' ?>" href="<?= SITE_URL ?>/admin/sales.php"><i class="bi bi-graph-up"></i> Sales Report</a>
        <a class="nav-link <?= $currentPage === 'customers.php' ? 'active' : '' ?>" href="<?= SITE_URL ?>/admin/customers.php"><i class="bi bi-people"></i> Customers</a>

        <div class="nav-section">Communication</div>
        <a class="nav-link <?= $currentPage === 'messages.php' ? 'active' : '' ?>" href="<?= SITE_URL ?>/admin/messages.php"><i class="bi bi-envelope"></i> Messages</a>

        <div class="nav-section">Account</div>
        <a class="nav-link <?= $currentPage === 'profile.php' ? 'active' : '' ?>" href="<?= SITE_URL ?>/admin/profile.php"><i class="bi bi-person-gear"></i> Profile</a>
        <a class="nav-link" href="<?= SITE_URL ?>/admin/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
        <a class="nav-link" href="<?= SITE_URL ?>/index.php" target="_blank"><i class="bi bi-globe"></i> View Website</a>
    </aside>

    <div class="admin-main">
        <div class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm d-lg-none" id="sidebarToggle"><i class="bi bi-list fs-4"></i></button>
                <h5 class="mb-0" style="font-family:var(--font-display);"><?= clean($pageTitle ?? 'Dashboard') ?></h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small">Welcome, <strong><?= clean($adminName) ?></strong></span>
            </div>
        </div>
        <div class="admin-content">
            <?php if ($adminFlash): ?>
            <div class="alert alert-<?= $adminFlash['type'] === 'error' ? 'danger' : clean($adminFlash['type']) ?> alert-dismissible fade show">
                <?= clean($adminFlash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
