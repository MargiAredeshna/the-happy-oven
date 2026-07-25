<?php
/**
 * Terms & Conditions
 */
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Terms & Conditions';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Terms &amp; Conditions</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Terms</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="policy-content">
            <p>By using <?= SITE_NAME ?>'s website and services, you agree to the following terms.</p>

            <h3>Orders & Pricing</h3>
            <p>All prices are listed in Indian Rupees (₹) and include applicable taxes unless stated otherwise. We reserve the right to update prices without prior notice. Orders are confirmed subject to product availability.</p>

            <h3>Delivery</h3>
            <p>Delivery times are estimates. Shipping charges apply as displayed at checkout. Free shipping is available on orders above <?= formatPrice(FREE_SHIPPING_MIN) ?>.</p>

            <h3>Product Availability</h3>
            <p>Bakery items are perishable and made fresh. Stock quantities shown online are indicative and may change.</p>

            <h3>Account Responsibility</h3>
            <p>You are responsible for maintaining the confidentiality of your account credentials and for all activities under your account.</p>

            <h3>Limitation of Liability</h3>
            <p><?= SITE_NAME ?> is not liable for delays caused by circumstances beyond our control, including weather or courier issues.</p>

            <h3>Contact</h3>
            <p>Questions about these terms? Reach us at <?= SITE_EMAIL ?> or <?= SITE_PHONE ?>.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
