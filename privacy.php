<?php
/**
 * Privacy Policy
 */
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Privacy Policy';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Privacy Policy</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Privacy Policy</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="policy-content">
            <p>Last updated: <?= date('F Y') ?></p>
            <p>At <?= SITE_NAME ?>, we respect your privacy and are committed to protecting your personal information.</p>

            <h3>Information We Collect</h3>
            <p>We collect information you provide when registering, placing orders, or contacting us — including name, email, phone number, and delivery address.</p>

            <h3>How We Use Your Information</h3>
            <ul>
                <li>To process and deliver your orders</li>
                <li>To communicate order updates and respond to inquiries</li>
                <li>To improve our website and services</li>
                <li>To send promotional offers (only if you subscribe)</li>
            </ul>

            <h3>Data Security</h3>
            <p>We use secure practices including password hashing and prepared statements to protect your data. Payment is currently Cash on Delivery only.</p>

            <h3>Cookies</h3>
            <p>We use session cookies to keep you logged in and maintain your shopping cart.</p>

            <h3>Contact</h3>
            <p>For privacy-related questions, email us at <?= SITE_EMAIL ?>.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
