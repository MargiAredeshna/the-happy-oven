<?php
/**
 * Return & Refund Policy
 */
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Return & Refund Policy';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Return &amp; Refund Policy</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Returns</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="policy-content">
            <p>Because our products are fresh, perishable bakery items, our return policy is carefully designed for fairness and food safety.</p>

            <h3>Eligible Cases</h3>
            <ul>
                <li>Wrong item delivered</li>
                <li>Damaged or spoiled product upon delivery</li>
                <li>Missing items from your order</li>
            </ul>

            <h3>How to Request</h3>
            <p>Contact us within 2 hours of delivery at <?= SITE_PHONE ?> or <?= SITE_EMAIL ?> with your order number and photos of the issue. We will arrange a replacement or refund as appropriate.</p>

            <h3>Non-Returnable</h3>
            <ul>
                <li>Customised cakes once preparation has begun</li>
                <li>Products consumed partially (unless quality issue proven)</li>
                <li>Orders cancelled after dispatch</li>
            </ul>

            <h3>Refunds</h3>
            <p>Approved refunds for COD orders are processed as store credit or cash refund within 5–7 business days, depending on the situation.</p>

            <h3>Cancellations</h3>
            <p>You may cancel an order while it is still in "Pending" or "Confirmed" status from your account or by contacting us. Once processing or baking has started, cancellation may not be possible.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
