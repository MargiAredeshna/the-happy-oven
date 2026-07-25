<?php
/**
 * Admin - Customers
 */
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Customers';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare('DELETE FROM customers WHERE id = ?')->execute([$id]);
    setFlash('success', 'Customer deleted.');
    redirect(SITE_URL . '/admin/customers.php');
}

$id = (int)($_GET['id'] ?? 0);

if ($id) {
    $pageTitle = 'Customer Details';
    $customer = $pdo->prepare('SELECT * FROM customers WHERE id = ?');
    $customer->execute([$id]);
    $customer = $customer->fetch();
    if (!$customer) {
        setFlash('error', 'Customer not found.');
        redirect(SITE_URL . '/admin/customers.php');
    }
    $orders = $pdo->prepare('SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC');
    $orders->execute([$id]);
    $orders = $orders->fetchAll();
    $addresses = $pdo->prepare('SELECT * FROM addresses WHERE customer_id = ?');
    $addresses->execute([$id]);
    $addresses = $addresses->fetchAll();

    require_once __DIR__ . '/includes/header.php';
    ?>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="admin-card">
                <h5>Customer Info</h5>
                <p><strong>Name:</strong> <?= clean($customer['name']) ?></p>
                <p><strong>Email:</strong> <?= clean($customer['email']) ?></p>
                <p><strong>Phone:</strong> <?= clean($customer['phone'] ?? '—') ?></p>
                <p><strong>Joined:</strong> <?= date('d M Y', strtotime($customer['created_at'])) ?></p>
                <p><strong>Status:</strong> <?= $customer['status'] ? 'Active' : 'Inactive' ?></p>
                <a href="<?= SITE_URL ?>/admin/customers.php" class="btn btn-admin-outline btn-sm">Back</a>
                <a href="?delete=<?= $customer['id'] ?>" class="btn btn-outline-danger btn-sm" data-confirm="Delete this customer and all their data?">Delete</a>
            </div>
            <?php if (!empty($addresses)): ?>
            <div class="admin-card">
                <h5>Addresses</h5>
                <?php foreach ($addresses as $a): ?>
                <p class="small mb-2"><?= clean($a['label']) ?>: <?= clean($a['address_line1']) ?>, <?= clean($a['city']) ?>, <?= clean($a['state']) ?> - <?= clean($a['pincode']) ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <div class="col-lg-8">
            <div class="admin-card">
                <h5>Orders (<?= count($orders) ?>)</h5>
                <table class="table table-admin">
                    <thead><tr><th>Order #</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td><?= clean($o['order_number']) ?></td>
                            <td><?= formatPrice($o['total']) ?></td>
                            <td><span class="badge-status badge-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                            <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                            <td><a href="<?= SITE_URL ?>/admin/order-detail.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-admin-outline">View</a></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($orders)): ?><tr><td colspan="5" class="text-muted text-center">No orders</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$customers = $pdo->query("SELECT c.*, COUNT(o.id) AS order_count, COALESCE(SUM(CASE WHEN o.status != 'cancelled' THEN o.total ELSE 0 END),0) AS total_spent FROM customers c LEFT JOIN orders o ON c.id = o.customer_id GROUP BY c.id ORDER BY c.created_at DESC")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-admin table-hover mb-0">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Spent</th><th>Joined</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($customers as $c): ?>
                <tr>
                    <td><strong><?= clean($c['name']) ?></strong></td>
                    <td><?= clean($c['email']) ?></td>
                    <td><?= clean($c['phone'] ?? '—') ?></td>
                    <td><?= $c['order_count'] ?></td>
                    <td><?= formatPrice($c['total_spent']) ?></td>
                    <td><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                    <td>
                        <a href="?id=<?= $c['id'] ?>" class="btn btn-sm btn-admin-outline">View</a>
                        <a href="?delete=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger" data-confirm="Delete this customer?"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($customers)): ?><tr><td colspan="7" class="text-center text-muted py-4">No customers yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
