<?php
/**
 * Admin - Add/Edit Product
 */
require_once __DIR__ . '/../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$product = null;
$pageTitle = $id ? 'Edit Product' : 'Add Product';
$errors = [];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    if (!$product) {
        setFlash('error', 'Product not found.');
        redirect(SITE_URL . '/admin/products.php');
    }
}

$categories = $pdo->query('SELECT id, name FROM categories WHERE status = 1 ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $shortDesc = trim($_POST['short_description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $discount = $_POST['discount_price'] !== '' ? (float)$_POST['discount_price'] : null;
    $stock = (int)($_POST['stock'] ?? 0);
    $featured = isset($_POST['is_featured']) ? 1 : 0;
    $bestseller = isset($_POST['is_bestseller']) ? 1 : 0;
    $status = isset($_POST['status']) ? 1 : 0;
    $slug = slugify($name);

    if ($name === '') $errors[] = 'Name is required.';
    if ($categoryId <= 0) $errors[] = 'Category is required.';
    if ($price <= 0) $errors[] = 'Valid price is required.';

    $slugCheck = $pdo->prepare('SELECT id FROM products WHERE slug = ? AND id != ?');
    $slugCheck->execute([$slug, $id]);
    if ($slugCheck->fetch()) $slug .= '-' . time();

    $image = $product['image'] ?? null;
    $image2 = $product['image2'] ?? null;
    $image3 = $product['image3'] ?? null;

    foreach (['image' => &$image, 'image2' => &$image2, 'image3' => &$image3] as $field => &$ref) {
        if (!empty($_FILES[$field]['name'])) {
            $upload = uploadImage($_FILES[$field], 'products');
            if ($upload['success']) {
                if ($ref && file_exists(PRODUCT_UPLOAD . $ref)) unlink(PRODUCT_UPLOAD . $ref);
                $ref = $upload['filename'];
            } else {
                $errors[] = $field . ': ' . $upload['message'];
            }
        }
    }
    unset($ref);

    if (empty($errors)) {
        if ($id) {
            $pdo->prepare('UPDATE products SET category_id=?, name=?, slug=?, description=?, short_description=?, price=?, discount_price=?, stock=?, image=?, image2=?, image3=?, is_featured=?, is_bestseller=?, status=? WHERE id=?')
                ->execute([$categoryId, $name, $slug, $description, $shortDesc, $price, $discount, $stock, $image, $image2, $image3, $featured, $bestseller, $status, $id]);
            setFlash('success', 'Product updated.');
        } else {
            $pdo->prepare('INSERT INTO products (category_id, name, slug, description, short_description, price, discount_price, stock, image, image2, image3, is_featured, is_bestseller, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
                ->execute([$categoryId, $name, $slug, $description, $shortDesc, $price, $discount, $stock, $image, $image2, $image3, $featured, $bestseller, $status]);
            setFlash('success', 'Product added.');
        }
        redirect(SITE_URL . '/admin/products.php');
    }
}

$v = function ($key, $default = '') use ($product) {
    return clean($_POST[$key] ?? $product[$key] ?? $default);
};

require_once __DIR__ . '/includes/header.php';
?>

<div class="admin-card">
    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><?php foreach ($errors as $e): ?><div><?= clean($e) ?></div><?php endforeach; ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold">Product Name *</label>
                <input type="text" name="name" class="form-control" required value="<?= $v('name') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Category *</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Select...</option>
                    <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= (int)($_POST['category_id'] ?? $product['category_id'] ?? 0) === (int)$c['id'] ? 'selected' : '' ?>><?= clean($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Short Description</label>
                <input type="text" name="short_description" class="form-control" maxlength="500" value="<?= $v('short_description') ?>">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Full Description</label>
                <textarea name="description" class="form-control" rows="4"><?= $v('description') ?></textarea>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Price (₹) *</label>
                <input type="number" name="price" class="form-control" step="0.01" min="0" required value="<?= $v('price') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Discount Price (₹)</label>
                <input type="number" name="discount_price" class="form-control" step="0.01" min="0" value="<?= $v('discount_price') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Stock *</label>
                <input type="number" name="stock" class="form-control" min="0" required value="<?= $v('stock', '0') ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end gap-3 pb-2">
                <div class="form-check">
                    <input type="checkbox" name="is_featured" class="form-check-input" id="feat" <?= ($_POST['is_featured'] ?? $product['is_featured'] ?? 0) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="feat">Featured</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="is_bestseller" class="form-check-input" id="best" <?= ($_POST['is_bestseller'] ?? $product['is_bestseller'] ?? 0) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="best">Bestseller</label>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Main Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <?php if (!empty($product['image'])): ?><img src="<?= productImage($product['image']) ?>" class="mt-2" style="width:70px;height:70px;object-fit:cover;border-radius:8px;"><?php endif; ?>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Image 2</label>
                <input type="file" name="image2" class="form-control" accept="image/*">
                <?php if (!empty($product['image2'])): ?><img src="<?= productImage($product['image2']) ?>" class="mt-2" style="width:70px;height:70px;object-fit:cover;border-radius:8px;"><?php endif; ?>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Image 3</label>
                <input type="file" name="image3" class="form-control" accept="image/*">
                <?php if (!empty($product['image3'])): ?><img src="<?= productImage($product['image3']) ?>" class="mt-2" style="width:70px;height:70px;object-fit:cover;border-radius:8px;"><?php endif; ?>
            </div>
            <div class="col-12 form-check ms-2">
                <input type="checkbox" name="status" class="form-check-input" id="status" <?= ($_POST['status'] ?? $product['status'] ?? 1) ? 'checked' : '' ?>>
                <label class="form-check-label" for="status">Active</label>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-admin"><?= $id ? 'Update' : 'Add' ?> Product</button>
                <a href="<?= SITE_URL ?>/admin/products.php" class="btn btn-admin-outline">Cancel</a>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
