<?php
/**
 * The Happy Oven - Home Page
 */
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Home';

// Featured products
$featured = $pdo->query("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_featured = 1 AND p.status = 1 ORDER BY p.id DESC LIMIT 8")->fetchAll();

// Bestsellers
$bestsellers = $pdo->query("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_bestseller = 1 AND p.status = 1 ORDER BY p.id DESC LIMIT 4")->fetchAll();

// Latest products
$latest = $pdo->query("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.status = 1 ORDER BY p.created_at DESC LIMIT 4")->fetchAll();

// Special offers (products with discount)
$offers = $pdo->query("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.discount_price IS NOT NULL AND p.discount_price < p.price AND p.status = 1 ORDER BY (p.price - p.discount_price) DESC LIMIT 4")->fetchAll();

// Categories
$categories = $pdo->query("SELECT * FROM categories WHERE status = 1 ORDER BY name")->fetchAll();

// Testimonials
$testimonials = $pdo->query("SELECT * FROM testimonials WHERE status = 1 ORDER BY id DESC LIMIT 4")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<script>window.SITE_URL = '<?= SITE_URL ?>';</script>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-brand">The Happy <span>Oven</span></h1>
            <p class="hero-tagline">Freshly baked cakes, breads, and pastries made with love every morning. Taste the warmth of homemade goodness.</p>
            <div class="hero-ctas">
                <a href="<?= SITE_URL ?>/shop.php" class="btn btn-bakery btn-lg">Shop Now</a>
                <a href="<?= SITE_URL ?>/about.php" class="btn btn-outline-bakery btn-lg" style="border-color:#fff;color:#fff;">Our Story</a>
            </div>
        </div>
    </div>
    <a href="#featured" class="hero-scroll"><i class="bi bi-chevron-down fs-3"></i></a>
</section>

<!-- Popular Categories -->
<section class="section" id="categories">
    <div class="container">
        <div class="section-title">
            <div class="eyebrow">Browse</div>
            <h2>Popular Categories</h2>
            <p>From celebration cakes to daily bread — find your favourite bake.</p>
            <div class="divider"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($categories as $cat): ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="<?= SITE_URL ?>/shop.php?category=<?= $cat['id'] ?>" class="category-card d-block">
                    <img src="<?= categoryImage($cat['image']) ?>" alt="<?= clean($cat['name']) ?>">
                    <div class="overlay"><h4><?= clean($cat['name']) ?></h4></div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="section section-alt" id="featured">
    <div class="container">
        <div class="section-title">
            <div class="eyebrow">Handpicked</div>
            <h2>Featured Products</h2>
            <p>Our bakers' favourites — made fresh and ready to delight.</p>
            <div class="divider"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($featured as $product): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <?php include __DIR__ . '/includes/product-card.php'; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= SITE_URL ?>/shop.php" class="btn btn-outline-bakery">View All Products</a>
        </div>
    </div>
</section>

<!-- Best Sellers -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <div class="eyebrow">Customer Favourites</div>
            <h2>Best Sellers</h2>
            <p>The treats everyone keeps coming back for.</p>
            <div class="divider"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($bestsellers as $product): ?>
            <div class="col-6 col-md-3">
                <?php include __DIR__ . '/includes/product-card.php'; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Special Offers -->
<?php if (!empty($offers)): ?>
<section class="section section-alt">
    <div class="container">
        <div class="section-title">
            <div class="eyebrow">Limited Time</div>
            <h2>Special Offers</h2>
            <p>Sweet savings on some of our most loved bakes.</p>
            <div class="divider"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($offers as $product): ?>
            <div class="col-6 col-md-3">
                <?php include __DIR__ . '/includes/product-card.php'; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Latest Products -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <div class="eyebrow">Just Out of the Oven</div>
            <h2>Latest Products</h2>
            <p>New additions to our bakery menu.</p>
            <div class="divider"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($latest as $product): ?>
            <div class="col-6 col-md-3">
                <?php include __DIR__ . '/includes/product-card.php'; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section section-alt">
    <div class="container">
        <div class="section-title">
            <div class="eyebrow">Reviews</div>
            <h2>What Our Customers Say</h2>
            <p>Real smiles from happy customers.</p>
            <div class="divider"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($testimonials as $t): ?>
            <div class="col-md-6 col-lg-3">
                <div class="testimonial-card">
                    <div class="stars">
                        <?php for ($i = 0; $i < (int)$t['rating']; $i++): ?>
                            <i class="bi bi-star-fill"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="quote">"<?= clean($t['message']) ?>"</p>
                    <div class="author">— <?= clean($t['customer_name']) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="newsletter-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-6">
                <h2 class="mb-3">Stay Sweet</h2>
                <p class="mb-4 opacity-75">Subscribe for fresh offers, seasonal specials, and baking news from The Happy Oven.</p>
                <form id="newsletterForm" class="newsletter-form">
                    <div class="input-group">
                        <input type="email" name="email" class="form-control" placeholder="Your email address" required>
                        <button type="submit" class="btn btn-bakery">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
