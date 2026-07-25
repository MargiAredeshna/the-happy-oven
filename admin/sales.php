<?php
/**
 * Admin - Sales Reports
 */
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Sales Report';

$period = $_GET['period'] ?? 'daily';
$date = $_GET['date'] ?? date('Y-m-d');
$month = $_GET['month'] ?? date('Y-m');
$year = $_GET['year'] ?? date('Y');

$sales = [];
$summary = ['orders' => 0, 'revenue' => 0, 'avg' => 0];

if ($period === 'daily') {
    $stmt = $pdo->prepare("SELECT o.*, c.name AS customer_name FROM orders o JOIN customers c ON o.customer_id = c.id WHERE DATE(o.created_at) = ? AND o.status NOT IN ('cancelled') ORDER BY o.created_at DESC");
    $stmt->execute([$date]);
    $sales = $stmt->fetchAll();
    $title = 'Daily Sales — ' . date('d M Y', strtotime($date));
} elseif ($period === 'monthly') {
    $stmt = $pdo->prepare("SELECT DATE(created_at) AS day, COUNT(*) AS orders, SUM(total) AS revenue FROM orders WHERE DATE_FORMAT(created_at, '%Y-%m') = ? AND status NOT IN ('cancelled') GROUP BY DATE(created_at) ORDER BY day");
    $stmt->execute([$month]);
    $sales = $stmt->fetchAll();
    $title = 'Monthly Sales — ' . date('F Y', strtotime($month . '-01'));
} else {
    $stmt = $pdo->prepare("SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COUNT(*) AS orders, SUM(total) AS revenue FROM orders WHERE YEAR(created_at) = ? AND status NOT IN ('cancelled') GROUP BY DATE_FORMAT(created_at, '%Y-%m') ORDER BY month");
    $stmt->execute([$year]);
    $sales = $stmt->fetchAll();
    $title = 'Yearly Sales — ' . $year;
}

foreach ($sales as $row) {
    if ($period === 'daily') {
        $summary['orders']++;
        $summary['revenue'] += $row['total'];
    } else {
        $summary['orders'] += $row['orders'];
        $summary['revenue'] += $row['revenue'];
    }
}
$summary['avg'] = $summary['orders'] > 0 ? $summary['revenue'] / $summary['orders'] : 0;

require_once __DIR__ . '/includes/header.php';
?>

<div class="btn-group mb-3">
    <a href="?period=daily" class="btn <?= $period === 'daily' ? 'btn-admin' : 'btn-admin-outline' ?>">Daily</a>
    <a href="?period=monthly" class="btn <?= $period === 'monthly' ? 'btn-admin' : 'btn-admin-outline' ?>">Monthly</a>
    <a href="?period=yearly" class="btn <?= $period === 'yearly' ? 'btn-admin' : 'btn-admin-outline' ?>">Yearly</a>
</div>

<div class="admin-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <input type="hidden" name="period" value="<?= clean($period) ?>">
        <?php if ($period === 'daily'): ?>
        <div class="col-auto"><label class="form-label fw-semibold">Date</label><input type="date" name="date" class="form-control" value="<?= clean($date) ?>"></div>
        <?php elseif ($period === 'monthly'): ?>
        <div class="col-auto"><label class="form-label fw-semibold">Month</label><input type="month" name="month" class="form-control" value="<?= clean($month) ?>"></div>
        <?php else: ?>
        <div class="col-auto"><label class="form-label fw-semibold">Year</label><input type="number" name="year" class="form-control" value="<?= clean($year) ?>" min="2020" max="2099"></div>
        <?php endif; ?>
        <div class="col-auto"><button class="btn btn-admin">Filter</button></div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="stat-card"><div class="stat-icon"><i class="bi bi-receipt"></i></div><div><div class="stat-value"><?= $summary['orders'] ?></div><div class="stat-label">Orders</div></div></div></div>
    <div class="col-md-4"><div class="stat-card" style="border-color:#4A7C59;"><div class="stat-icon" style="color:#4A7C59;"><i class="bi bi-currency-rupee"></i></div><div><div class="stat-value"><?= formatPrice($summary['revenue']) ?></div><div class="stat-label">Revenue</div></div></div></div>
    <div class="col-md-4"><div class="stat-card" style="border-color:#8B5E3C;"><div class="stat-icon" style="color:#8B5E3C;"><i class="bi bi-graph-up"></i></div><div><div class="stat-value"><?= formatPrice($summary['avg']) ?></div><div class="stat-label">Avg Order</div></div></div></div>
</div>

<div class="admin-card">
    <h5><?= $title ?></h5>
    <div class="table-responsive">
        <table class="table table-admin mb-0">
            <?php if ($period === 'daily'): ?>
            <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Time</th></tr></thead>
            <tbody>
            <?php foreach ($sales as $o): ?>
                <tr>
                    <td><a href="<?= SITE_URL ?>/admin/order-detail.php?id=<?= $o['id'] ?>"><?= clean($o['order_number']) ?></a></td>
                    <td><?= clean($o['customer_name']) ?></td>
                    <td><?= formatPrice($o['total']) ?></td>
                    <td><span class="badge-status badge-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                    <td><?= date('h:i A', strtotime($o['created_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php elseif ($period === 'monthly'): ?>
            <thead><tr><th>Date</th><th>Orders</th><th>Revenue</th></tr></thead>
            <tbody>
            <?php foreach ($sales as $row): ?>
                <tr>
                    <td><?= date('d M Y', strtotime($row['day'])) ?></td>
                    <td><?= $row['orders'] ?></td>
                    <td><?= formatPrice($row['revenue']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php else: ?>
            <thead><tr><th>Month</th><th>Orders</th><th>Revenue</th></tr></thead>
            <tbody>
            <?php foreach ($sales as $row): ?>
                <tr>
                    <td><?= date('F Y', strtotime($row['month'] . '-01')) ?></td>
                    <td><?= $row['orders'] ?></td>
                    <td><?= formatPrice($row['revenue']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            <?php if (empty($sales)): ?><tr><td colspan="5" class="text-center text-muted py-4">No sales data for this period.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
