<?php
/**
 * Admin - Add/Edit Category
 */
require_once __DIR__ . '/../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$category = null;
$pageTitle = $id ? 'Edit Category' : 'Add Category';
$errors = [];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    $category = $stmt->fetch();
    if (!$category) {
        setFlash('error', 'Category not found.');
        redirect(SITE_URL . '/admin/categories.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = isset($_POST['status']) ? 1 : 0;
    $slug = slugify($name);

    if ($name === '') $errors[] = 'Name is required.';

    // Unique slug
    $slugCheck = $pdo->prepare('SELECT id FROM categories WHERE slug = ? AND id != ?');
    $slugCheck->execute([$slug, $id]);
    if ($slugCheck->fetch()) $slug .= '-' . time();

    $imageName = $category['image'] ?? null;
    if (!empty($_FILES['image']['name'])) {
        $upload = uploadImage($_FILES['image'], 'categories');
        if ($upload['success']) {
            if ($imageName && file_exists(UPLOAD_PATH . 'categories/' . $imageName)) {
                unlink(UPLOAD_PATH . 'categories/' . $imageName);
            }
            $imageName = $upload['filename'];
        } else {
            $errors[] = $upload['message'];
        }
    }

    if (empty($errors)) {
        if ($id) {
            $pdo->prepare('UPDATE categories SET name=?, slug=?, description=?, image=?, status=? WHERE id=?')
                ->execute([$name, $slug, $description, $imageName, $status, $id]);
            setFlash('success', 'Category updated.');
        } else {
            $pdo->prepare('INSERT INTO categories (name, slug, description, image, status) VALUES (?,?,?,?,?)')
                ->execute([$name, $slug, $description, $imageName, $status]);
            setFlash('success', 'Category added.');
        }
        redirect(SITE_URL . '/admin/categories.php');
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="admin-card" style="max-width:700px;">
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label fw-semibold">Category Name *</label>
            <input type="text" name="name" class="form-control" required value="<?= clean($_POST['name'] ?? $category['name'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="3"><?= clean($_POST['description'] ?? $category['description'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <?php if (!empty($category['image'])): ?>
            <img src="<?= categoryImage($category['image']) ?>" alt="" class="mt-2" style="width:80px;height:80px;object-fit:cover;border-radius:8px;">
            <?php endif; ?>
        </div>
        <div class="mb-4 form-check">
            <input type="checkbox" name="status" class="form-check-input" id="status" <?= ($_POST['status'] ?? $category['status'] ?? 1) ? 'checked' : '' ?>>
            <label class="form-check-label" for="status">Active</label>
        </div>
        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><?php foreach ($errors as $e): ?><div><?= clean($e) ?></div><?php endforeach; ?></div>
        <?php endif; ?>
        <button type="submit" class="btn btn-admin"><?= $id ? 'Update' : 'Add' ?> Category</button>
        <a href="<?= SITE_URL ?>/admin/categories.php" class="btn btn-admin-outline">Cancel</a>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
