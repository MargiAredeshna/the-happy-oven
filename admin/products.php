<?php
/**
 * Admin - Products List
 */
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Products';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $p = $pdo->prepare('SELECT image, image2, image3 FROM products WHERE id = ?');
    $p->execute([$id]);
    $p = $p->fetch();
    if ($p) {
        $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
        foreach (['image', 'image2', 'image3'] as $imgField) {
            if ($p[$imgField] && file_exists(PRODUCT_UPLOAD . $p[$imgField])) {
                unlink(PRODUCT_UPLOAD . $p[$imgField]);
            }
        }
        setFlash('success', 'Product deleted.');
    }
    redirect(SITE_URL . '/admin/products.php');
}

$search = trim($_GET['q'] ?? '');
$catFilter = (int)($_GET['category'] ?? 0);
$where = ['1=1'];
$params = [];
if ($search) { $where[] = 'p.name LIKE ?'; $params[] = "%$search%"; }
if ($catFilter) { $where[] = 'p.category_id = ?'; $params[] = $catFilter; }
$whereSql = implode(' AND ', $where);

$stmt = $pdo->prepare("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE $whereSql ORDER BY p.id DESC");
$stmt->execute($params);
$products = $stmt->fetchAll();
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form class="d-flex gap-2" method="GET">
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Search..." value="<?= clean($search) ?>" style="width:180px;">
        <select name="category" class="form-select form-select-sm" style="width:160px;" onchange="this.form.submit()">
            <option value="0">All Categories</option>
            <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $catFilter === (int)$c['id'] ? 'selected' : '' ?>><?= clean($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-sm btn-admin">Filter</button>
    </form>
    <a href="<?= SITE_URL ?>/admin/product-form.php" class="btn btn-admin"><i class="bi bi-plus-lg me-1"></i> Add Product</a>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-admin table-hover mb-0">
            <thead>
                <tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Flags</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($products)): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">No products found.</td></tr>
            <?php else: foreach ($products as $p): ?>
                <tr>
                    <td><img src="<?= productImage($p['image']) ?>" alt="" style="width:50px;height:50px;object-fit:cover;border-radius:8px;"></td>
                    <td><strong><?= clean($p['name']) ?></strong></td>
                    <td><?= clean($p['category_name']) ?></td>
                    <td>
                        <?php if (isOnSale($p)): ?>
                            <span class="text-decoration-line-through text-muted small"><?= formatPrice($p['price']) ?></span><br>
                            <?= formatPrice($p['discount_price']) ?>
                        <?php else: ?>
                            <?= formatPrice($p['price']) ?>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge bg-<?= $p['stock'] <= 5 ? 'danger' : ($p['stock'] <= 15 ? 'warning' : 'success') ?>"><?= $p['stock'] ?></span></td>
                    <td>
                        <?php if ($p['is_featured']): ?><span class="badge bg-info">Featured</span><?php endif; ?>
                        <?php if ($p['is_bestseller']): ?><span class="badge bg-dark">Bestseller</span><?php endif; ?>
                    </td>
                    <td><?= $p['status'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></td>
                    <td>
                        <a href="<?= SITE_URL ?>/admin/product-form.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-admin-outline"><i class="bi bi-pencil"></i></a>
                        <a href="?delete=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" data-confirm="Delete this product?"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
