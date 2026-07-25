<?php
/**
 * The Happy Oven - Shop Page
 */
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Shop';

$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$minPrice = isset($_GET['min']) ? (float)$_GET['min'] : 0;
$maxPrice = isset($_GET['max']) ? (float)$_GET['max'] : 0;
$sort = $_GET['sort'] ?? 'newest';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

$where = ['p.status = 1'];
$params = [];

if ($categoryId > 0) {
    $where[] = 'p.category_id = ?';
    $params[] = $categoryId;
}
if ($search !== '') {
    $where[] = '(p.name LIKE ? OR p.description LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($minPrice > 0) {
    $where[] = 'COALESCE(p.discount_price, p.price) >= ?';
    $params[] = $minPrice;
}
if ($maxPrice > 0) {
    $where[] = 'COALESCE(p.discount_price, p.price) <= ?';
    $params[] = $maxPrice;
}

$whereSql = implode(' AND ', $where);

$orderBy = match ($sort) {
    'price_asc'  => 'COALESCE(p.discount_price, p.price) ASC',
    'price_desc' => 'COALESCE(p.discount_price, p.price) DESC',
    'name'       => 'p.name ASC',
    'oldest'     => 'p.created_at ASC',
    default      => 'p.created_at DESC',
};

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products p WHERE $whereSql");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$sql = "SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE $whereSql ORDER BY $orderBy LIMIT $perPage OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $pdo->query("SELECT c.*, COUNT(p.id) AS product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id AND p.status = 1 WHERE c.status = 1 GROUP BY c.id ORDER BY c.name")->fetchAll();

$priceMax = (float)$pdo->query("SELECT MAX(price) FROM products WHERE status = 1")->fetchColumn();

require_once __DIR__ . '/includes/header.php';
?>
<script>window.SITE_URL = '<?= SITE_URL ?>';</script>

<div class="page-banner">
    <div class="container">
        <h1>Our Bakery Shop</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Shop</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <div class="shop-sidebar">
                    <form method="GET" action="<?= SITE_URL ?>/shop.php" id="filterForm">
                        <h5><i class="bi bi-search me-2"></i>Search</h5>
                        <div class="mb-4">
                            <input type="text" name="q" class="form-control" placeholder="Search products..." value="<?= clean($search) ?>">
                        </div>

                        <h5><i class="bi bi-grid me-2"></i>Categories</h5>
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="category" value="0" id="cat0" <?= $categoryId === 0 ? 'checked' : '' ?> onchange="this.form.submit()">
                                <label class="form-check-label" for="cat0">All Categories</label>
                            </div>
                            <?php foreach ($categories as $cat): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="category" value="<?= $cat['id'] ?>" id="cat<?= $cat['id'] ?>" <?= $categoryId === (int)$cat['id'] ? 'checked' : '' ?> onchange="this.form.submit()">
                                <label class="form-check-label" for="cat<?= $cat['id'] ?>"><?= clean($cat['name']) ?> (<?= $cat['product_count'] ?>)</label>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <h5><i class="bi bi-currency-rupee me-2"></i>Price Range</h5>
                        <div class="mb-4">
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" name="min" class="form-control form-control-sm" placeholder="Min" value="<?= $minPrice > 0 ? $minPrice : '' ?>" min="0">
                                </div>
                                <div class="col-6">
                                    <input type="number" name="max" class="form-control form-control-sm" placeholder="Max" value="<?= $maxPrice > 0 ? $maxPrice : '' ?>" min="0">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-bakery btn-sm w-100 mt-2">Apply</button>
                        </div>

                        <input type="hidden" name="sort" value="<?= clean($sort) ?>">
                    </form>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <p class="mb-0 text-muted" style="font-family:var(--font-ui);"><?= $total ?> product<?= $total !== 1 ? 's' : '' ?> found</p>
                    <form method="GET" class="d-flex align-items-center gap-2">
                        <?php if ($categoryId): ?><input type="hidden" name="category" value="<?= $categoryId ?>"><?php endif; ?>
                        <?php if ($search): ?><input type="hidden" name="q" value="<?= clean($search) ?>"><?php endif; ?>
                        <?php if ($minPrice): ?><input type="hidden" name="min" value="<?= $minPrice ?>"><?php endif; ?>
                        <?php if ($maxPrice): ?><input type="hidden" name="max" value="<?= $maxPrice ?>"><?php endif; ?>
                        <label class="mb-0" style="font-family:var(--font-ui);font-weight:600;">Sort:</label>
                        <select name="sort" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
                            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                            <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name A–Z</option>
                        </select>
                    </form>
                </div>

                <?php if (empty($products)): ?>
                <div class="empty-state">
                    <i class="bi bi-bag-x"></i>
                    <h3>No products found</h3>
                    <p>Try adjusting your filters or search terms.</p>
                    <a href="<?= SITE_URL ?>/shop.php" class="btn btn-bakery">Clear Filters</a>
                </div>
                <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                    <div class="col-6 col-md-4">
                        <?php include __DIR__ . '/includes/product-card.php'; ?>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($totalPages > 1): ?>
                <nav class="mt-5">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&category=<?= $categoryId ?>&q=<?= urlencode($search) ?>&sort=<?= urlencode($sort) ?>&min=<?= $minPrice ?>&max=<?= $maxPrice ?>"><?= $i ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
