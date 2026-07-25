<?php
/**
 * Admin Dashboard
 */
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Dashboard';

$totalProducts = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalCategories = (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$totalOrders = (int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$totalCustomers = (int)$pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn();
$totalSales = (float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status NOT IN ('cancelled')")->fetchColumn();
$pendingOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$unreadMessages = (int)$pdo->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();

$recentOrders = $pdo->query("SELECT o.*, c.name AS customer_name FROM orders o JOIN customers c ON o.customer_id = c.id ORDER BY o.created_at DESC LIMIT 8")->fetchAll();

// Sales last 7 days for chart
$salesChart = $pdo->query("SELECT DATE(created_at) AS day, COALESCE(SUM(total),0) AS total FROM orders WHERE status NOT IN ('cancelled') AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(created_at) ORDER BY day")->fetchAll();
$chartLabels = [];
$chartData = [];
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $chartLabels[] = date('D', strtotime($d));
    $found = 0;
    foreach ($salesChart as $row) {
        if ($row['day'] === $d) { $found = (float)$row['total']; break; }
    }
    $chartData[] = $found;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-4 col-xl">
        <div class="stat-card"><div class="stat-icon"><i class="bi bi-box-seam"></i></div><div><div class="stat-value"><?= $totalProducts ?></div><div class="stat-label">Products</div></div></div>
    </div>
    <div class="col-6 col-lg-4 col-xl">
        <div class="stat-card" style="border-color:#8B5E3C;"><div class="stat-icon" style="color:#8B5E3C;"><i class="bi bi-grid"></i></div><div><div class="stat-value"><?= $totalCategories ?></div><div class="stat-label">Categories</div></div></div>
    </div>
    <div class="col-6 col-lg-4 col-xl">
        <div class="stat-card" style="border-color:#4A7C59;"><div class="stat-icon" style="color:#4A7C59;"><i class="bi bi-receipt"></i></div><div><div class="stat-value"><?= $totalOrders ?></div><div class="stat-label">Orders</div></div></div>
    </div>
    <div class="col-6 col-lg-4 col-xl">
        <div class="stat-card" style="border-color:#5C3A21;"><div class="stat-icon" style="color:#5C3A21;"><i class="bi bi-people"></i></div><div><div class="stat-value"><?= $totalCustomers ?></div><div class="stat-label">Customers</div></div></div>
    </div>
    <div class="col-6 col-lg-4 col-xl">
        <div class="stat-card" style="border-color:#D4803A;"><div class="stat-icon" style="color:#D4803A;"><i class="bi bi-currency-rupee"></i></div><div><div class="stat-value"><?= formatPrice($totalSales) ?></div><div class="stat-label">Total Sales</div></div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card">
            <h5>Sales (Last 7 Days)</h5>
            <canvas id="salesChart" height="120"></canvas>
        </div>
        <div class="admin-card">
            <h5>Recent Orders <?php if ($pendingOrders): ?><span class="badge bg-warning text-dark"><?= $pendingOrders ?> pending</span><?php endif; ?></h5>
            <div class="table-responsive">
                <table class="table table-admin table-hover mb-0">
                    <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr></thead>
                    <tbody>
                    <?php if (empty($recentOrders)): ?>
                        <tr><td colspan="6" class="text-center text-muted">No orders yet</td></tr>
                    <?php else: foreach ($recentOrders as $o): ?>
                        <tr>
                            <td><?= clean($o['order_number']) ?></td>
                            <td><?= clean($o['customer_name']) ?></td>
                            <td><?= formatPrice($o['total']) ?></td>
                            <td><span class="badge-status badge-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                            <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                            <td><a href="<?= SITE_URL ?>/admin/order-detail.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-admin-outline">View</a></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card">
            <h5>Quick Actions</h5>
            <div class="d-grid gap-2">
                <a href="<?= SITE_URL ?>/admin/product-form.php" class="btn btn-admin"><i class="bi bi-plus-lg me-1"></i> Add Product</a>
                <a href="<?= SITE_URL ?>/admin/category-form.php" class="btn btn-admin-outline"><i class="bi bi-plus-lg me-1"></i> Add Category</a>
                <a href="<?= SITE_URL ?>/admin/orders.php" class="btn btn-admin-outline"><i class="bi bi-receipt me-1"></i> Manage Orders</a>
                <a href="<?= SITE_URL ?>/admin/messages.php" class="btn btn-admin-outline"><i class="bi bi-envelope me-1"></i> Messages <?php if ($unreadMessages): ?><span class="badge bg-danger"><?= $unreadMessages ?></span><?php endif; ?></a>
            </div>
        </div>
        <div class="admin-card">
            <h5>Low Stock Alert</h5>
            <?php
            $lowStock = $pdo->query('SELECT name, stock FROM products WHERE stock <= 10 AND status = 1 ORDER BY stock ASC LIMIT 5')->fetchAll();
            if (empty($lowStock)): ?>
                <p class="text-muted mb-0 small">All products have sufficient stock.</p>
            <?php else: foreach ($lowStock as $ls): ?>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="small"><?= clean($ls['name']) ?></span>
                    <span class="badge bg-<?= $ls['stock'] <= 5 ? 'danger' : 'warning' ?>"><?= $ls['stock'] ?></span>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode($chartLabels) ?>,
            datasets: [{
                label: 'Sales (₹)',
                data: <?= json_encode($chartData) ?>,
                borderColor: '#E89B5C',
                backgroundColor: 'rgba(232,155,92,0.15)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#E89B5C'
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
