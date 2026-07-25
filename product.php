<?php
/**
 * The Happy Oven - Single Product Page
 */
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
if (!$slug) {
    redirect(SITE_URL . '/shop.php');
}

$stmt = $pdo->prepare("SELECT p.*, c.name AS category_name, c.id AS cat_id FROM products p JOIN categories c ON p.category_id = c.id WHERE p.slug = ? AND p.status = 1");
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'Product not found.');
    redirect(SITE_URL . '/shop.php');
}

$pageTitle = $product['name'];
$price = getDisplayPrice($product);
$onSale = isOnSale($product);

// Related products
$relStmt = $pdo->prepare("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? AND p.id != ? AND p.status = 1 LIMIT 4");
$relStmt->execute([$product['category_id'], $product['id']]);
$related = $relStmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<script>window.SITE_URL = '<?= SITE_URL ?>';</script>

<div class="page-banner">
    <div class="container">
        <h1><?= clean($product['name']) ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/shop.php">Shop</a></li>
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/shop.php?category=<?= $product['cat_id'] ?>"><?= clean($product['category_name']) ?></a></li>
                <li class="breadcrumb-item active"><?= clean($product['name']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="product-gallery">
                    <img src="<?= productImage($product['image']) ?>" alt="<?= clean($product['name']) ?>" class="main-image" id="mainProductImage">
                </div>
                <?php
                $thumbs = array_filter([$product['image'], $product['image2'], $product['image3']]);
                if (count($thumbs) > 1):
                ?>
                <div class="d-flex gap-2 mt-3">
                    <?php foreach ($thumbs as $thumb): ?>
                    <img src="<?= productImage($thumb) ?>" alt="" class="rounded" style="width:80px;height:80px;object-fit:cover;cursor:pointer;border:2px solid var(--border);" onclick="document.getElementById('mainProductImage').src=this.src">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <div class="col-lg-6 product-detail-info">
                <div class="category-label mb-2" style="font-family:var(--font-ui);font-size:0.85rem;font-weight:600;color:var(--orange);text-transform:uppercase;letter-spacing:0.08em;"><?= clean($product['category_name']) ?></div>
                <h1><?= clean($product['name']) ?></h1>
                <div class="price-large">
                    <?php if ($onSale): ?>
                        <span style="font-size:1.1rem;color:var(--text-muted);text-decoration:line-through;margin-right:0.5rem;"><?= formatPrice($product['price']) ?></span>
                    <?php endif; ?>
                    <?= formatPrice($price) ?>
                    <?php if ($onSale): ?>
                        <?php $pct = round((($product['price'] - $product['discount_price']) / $product['price']) * 100); ?>
                        <span class="badge bg-danger ms-2" style="font-size:0.75rem;"><?= $pct ?>% OFF</span>
                    <?php endif; ?>
                </div>
                <p class="stock-status <?= $product['stock'] > 0 ? 'in-stock' : 'out-of-stock' ?>">
                    <i class="bi bi-<?= $product['stock'] > 0 ? 'check-circle' : 'x-circle' ?> me-1"></i>
                    <?= $product['stock'] > 0 ? 'In Stock (' . $product['stock'] . ' available)' : 'Out of Stock' ?>
                </p>
                <p class="mt-3" style="color:var(--text-muted);"><?= nl2br(clean($product['description'] ?: $product['short_description'])) ?></p>

                <?php if ($product['stock'] > 0): ?>
                <form class="mt-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <label class="mb-0" style="font-family:var(--font-ui);font-weight:600;">Quantity:</label>
                        <div class="qty-control">
                            <button type="button" class="qty-minus">−</button>
                            <input type="number" class="qty-input" value="1" min="1" max="<?= (int)$product['stock'] ?>" readonly>
                            <button type="button" class="qty-plus">+</button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-bakery btn-lg btn-add-cart" data-id="<?= (int)$product['id'] ?>">
                        <i class="bi bi-bag-plus me-1"></i> Add to Cart
                    </button>
                    <a href="<?= SITE_URL ?>/cart.php" class="btn btn-outline-bakery btn-lg ms-2">View Cart</a>
                </form>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($related)): ?>
        <div class="mt-5 pt-5" style="border-top:1px solid var(--border);">
            <div class="section-title">
                <h2>Related Products</h2>
                <div class="divider"></div>
            </div>
            <div class="row g-4">
                <?php foreach ($related as $product): ?>
                <div class="col-6 col-md-3">
                    <?php include __DIR__ . '/includes/product-card.php'; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
