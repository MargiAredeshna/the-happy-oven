<?php
/**
 * Admin - Orders List
 */
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Orders';

$statusFilter = $_GET['status'] ?? '';
$where = '1=1';
$params = [];
if ($statusFilter && in_array($statusFilter, ['pending','confirmed','processing','shipped','delivered','cancelled','completed'])) {
    $where = 'o.status = ?';
    $params[] = $statusFilter;
}

$stmt = $pdo->prepare("SELECT o.*, c.name AS customer_name, c.email AS customer_email FROM orders o JOIN customers c ON o.customer_id = c.id WHERE $where ORDER BY o.created_at DESC");
$stmt->execute($params);
$orders = $stmt->fetchAll();

$statuses = ['pending','confirmed','processing','shipped','delivered','completed','cancelled'];

require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div class="btn-group">
        <a href="?" class="btn btn-sm <?= $statusFilter === '' ? 'btn-admin' : 'btn-admin-outline' ?>">All</a>
        <?php foreach ($statuses as $s): ?>
        <a href="?status=<?= $s ?>" class="btn btn-sm <?= $statusFilter === $s ? 'btn-admin' : 'btn-admin-outline' ?>"><?= ucfirst($s) ?></a>
        <?php endforeach; ?>
    </div>
    <span class="text-muted small"><?= count($orders) ?> orders</span>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-admin table-hover mb-0">
            <thead>
                <tr><th>Order #</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($orders)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No orders found.</td></tr>
            <?php else: foreach ($orders as $o): ?>
                <tr>
                    <td><strong><?= clean($o['order_number']) ?></strong></td>
                    <td><?= clean($o['customer_name']) ?><br><small class="text-muted"><?= clean($o['customer_email']) ?></small></td>
                    <td><?= formatPrice($o['total']) ?></td>
                    <td><?= clean($o['payment_method']) ?></td>
                    <td><span class="badge-status badge-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                    <td><?= date('d M Y, h:i A', strtotime($o['created_at'])) ?></td>
                    <td><a href="<?= SITE_URL ?>/admin/order-detail.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-admin-outline">View</a></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
