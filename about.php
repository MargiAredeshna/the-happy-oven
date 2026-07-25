<?php
/**
 * About Us
 */
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'About Us';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>About The Happy Oven</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">About</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="about-story">
            <div class="about-image d-flex align-items-center justify-content-center">
                <div class="text-center p-4">
                    <i class="bi bi-cup-hot-fill" style="font-size:5rem;color:var(--brown);"></i>
                    <h3 class="mt-3" style="color:var(--brown);">Baking Since Day One</h3>
                </div>
            </div>
            <div>
                <div class="eyebrow" style="font-family:var(--font-ui);font-size:0.85rem;font-weight:700;text-transform:uppercase;letter-spacing:0.15em;color:var(--orange);">Our Story</div>
                <h2 class="mb-3">Warmth in Every Bite</h2>
                <p style="color:var(--text-muted);">The Happy Oven began with a simple belief: great bakery starts with honest ingredients, patient craft, and a little joy. What started as a neighbourhood oven has grown into a beloved bakery where cakes rise for celebrations, breads feed daily tables, and pastries brighten ordinary mornings.</p>
                <p style="color:var(--text-muted);">Every morning our bakers arrive before dawn to mix, knead, proof, and bake — so when you open our doors (or open our online shop), everything is as fresh as it should be.</p>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-title">
            <div class="eyebrow">What Drives Us</div>
            <h2>Mission & Commitment</h2>
            <div class="divider"></div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="mission-card">
                    <div class="icon"><i class="bi bi-heart-fill"></i></div>
                    <h4>Made with Love</h4>
                    <p style="color:var(--text-muted);">We treat every cake, loaf, and cookie as if it were for our own family — with care from start to finish.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mission-card">
                    <div class="icon"><i class="bi bi-egg-fried"></i></div>
                    <h4>Finest Ingredients</h4>
                    <p style="color:var(--text-muted);">Premium flour, real butter, fresh eggs, and quality chocolate — never shortcuts, always flavour.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mission-card">
                    <div class="icon"><i class="bi bi-sunrise"></i></div>
                    <h4>Fresh Every Day</h4>
                    <p style="color:var(--text-muted);">Our ovens run daily. What you order is baked to be enjoyed at its peak — warm, fragrant, and delicious.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container text-center">
        <h2 class="mb-3">Come Taste the Difference</h2>
        <p class="mb-4" style="color:var(--text-muted);max-width:500px;margin:0 auto;">Visit us in-store or order online for delivery. Either way, happiness is just a bite away.</p>
        <a href="<?= SITE_URL ?>/shop.php" class="btn btn-bakery btn-lg me-2">Shop Now</a>
        <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline-bakery btn-lg">Find Us</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
