<?php
/**
 * Product Card Partial
 * Expects $product array with category_name optional
 */
$img = productImage($product['image']);
$price = getDisplayPrice($product);
$onSale = isOnSale($product);
?>
<div class="product-card">
    <div class="product-img">
        <?php if ($onSale): ?>
            <span class="product-badge sale">Sale</span>
        <?php elseif (!empty($product['is_bestseller'])): ?>
            <span class="product-badge bestseller">Bestseller</span>
        <?php elseif (!empty($product['is_featured'])): ?>
            <span class="product-badge">Featured</span>
        <?php endif; ?>
        <a href="<?= SITE_URL ?>/product.php?slug=<?= urlencode($product['slug']) ?>">
            <img src="<?= $img ?>" alt="<?= clean($product['name']) ?>" loading="lazy">
        </a>
    </div>
    <div class="product-info">
        <?php if (!empty($product['category_name'])): ?>
            <div class="category-label"><?= clean($product['category_name']) ?></div>
        <?php endif; ?>
        <h5><a href="<?= SITE_URL ?>/product.php?slug=<?= urlencode($product['slug']) ?>"><?= clean($product['name']) ?></a></h5>
        <div class="product-price">
            <?php if ($onSale): ?>
                <span class="old"><?= formatPrice($product['price']) ?></span>
            <?php endif; ?>
            <?= formatPrice($price) ?>
        </div>
        <div class="product-actions">
            <button type="button" class="btn btn-bakery btn-add-cart" data-id="<?= (int)$product['id'] ?>">
                <i class="bi bi-bag-plus me-1"></i> Add to Cart
            </button>
        </div>
    </div>
</div>
