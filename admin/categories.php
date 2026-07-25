<?php
/**
 * Admin - Categories List
 */
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Categories';

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $cat = $pdo->prepare('SELECT image FROM categories WHERE id = ?');
    $cat->execute([$id]);
    $cat = $cat->fetch();
    if ($cat) {
        $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
        if ($cat['image'] && file_exists(UPLOAD_PATH . 'categories/' . $cat['image'])) {
            unlink(UPLOAD_PATH . 'categories/' . $cat['image']);
        }
        setFlash('success', 'Category deleted.');
    }
    redirect(SITE_URL . '/admin/categories.php');
}

$categories = $pdo->query("SELECT c.*, COUNT(p.id) AS product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY c.name")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="mb-0 text-muted"><?= count($categories) ?> categories</p>
    <a href="<?= SITE_URL ?>/admin/category-form.php" class="btn btn-admin"><i class="bi bi-plus-lg me-1"></i> Add Category</a>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-admin table-hover mb-0">
            <thead>
                <tr><th>#</th><th>Image</th><th>Name</th><th>Slug</th><th>Products</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($categories)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No categories yet.</td></tr>
            <?php else: foreach ($categories as $i => $cat): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><img src="<?= categoryImage($cat['image']) ?>" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:8px;"></td>
                    <td><strong><?= clean($cat['name']) ?></strong></td>
                    <td><code><?= clean($cat['slug']) ?></code></td>
                    <td><?= $cat['product_count'] ?></td>
                    <td><?= $cat['status'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></td>
                    <td>
                        <a href="<?= SITE_URL ?>/admin/category-form.php?id=<?= $cat['id'] ?>" class="btn btn-sm btn-admin-outline"><i class="bi bi-pencil"></i></a>
                        <a href="?delete=<?= $cat['id'] ?>" class="btn btn-sm btn-outline-danger" data-confirm="Delete this category and its products?"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
