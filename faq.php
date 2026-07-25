<?php
/**
 * FAQ Page
 */
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'FAQ';
require_once __DIR__ . '/includes/header.php';

$faqs = [
    ['How do I place an order?', 'Browse our Shop, add items to your cart, and proceed to checkout. You will need an account to complete your order. We currently accept Cash on Delivery.'],
    ['Do you offer same-day delivery?', 'Yes, for orders placed before 12 PM within our delivery area. Orders after that are typically delivered the next day.'],
    ['Can I customise a cake?', 'Absolutely! Contact us with your design idea, flavour preference, and date — our bakers love creating custom celebration cakes.'],
    ['What is your free shipping policy?', 'Orders of ₹' . number_format(FREE_SHIPPING_MIN) . ' or more qualify for free shipping. Below that, a flat shipping fee of ₹' . number_format(SHIPPING_COST) . ' applies.'],
    ['How fresh are your products?', 'Everything is baked daily in small batches. We never sell day-old bread or stale pastries.'],
    ['What payment methods do you accept?', 'Currently we offer Cash on Delivery (COD). Online payment options will be added soon.'],
    ['Can I cancel my order?', 'Yes, you can cancel before the order is confirmed/processing. Contact us or check your order status in My Account.'],
    ['Do you cater for events?', 'Yes! We cater birthdays, weddings, corporate events, and more. Reach out via our Contact page for a custom quote.'],
];
?>

<div class="page-banner">
    <div class="container">
        <h1>Frequently Asked Questions</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">FAQ</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion accordion-bakery" id="faqAccordion">
                    <?php foreach ($faqs as $i => $faq): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>">
                                <?= clean($faq[0]) ?>
                            </button>
                        </h2>
                        <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color:var(--text-muted);"><?= clean($faq[1]) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <p class="text-center mt-4" style="font-family:var(--font-ui);">Still have questions? <a href="<?= SITE_URL ?>/contact.php">Contact us</a></p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
