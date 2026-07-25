<?php
/**
 * Admin - Order Detail & Status Update
 */
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Order Detail';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT o.*, c.name AS customer_name, c.email AS customer_email, c.phone AS customer_phone FROM orders o JOIN customers c ON o.customer_id = c.id WHERE o.id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    setFlash('error', 'Order not found.');
    redirect(SITE_URL . '/admin/orders.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newStatus = $_POST['status'] ?? '';
    $allowed = ['pending','confirmed','processing','shipped','delivered','cancelled','completed'];
    if (in_array($newStatus, $allowed)) {
        // Restore stock if cancelling
        if ($newStatus === 'cancelled' && $order['status'] !== 'cancelled') {
            $items = $pdo->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = ?');
            $items->execute([$id]);
            foreach ($items->fetchAll() as $item) {
                $pdo->prepare('UPDATE products SET stock = stock + ? WHERE id = ?')->execute([$item['quantity'], $item['product_id']]);
            }
        }
        $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$newStatus, $id]);
        setFlash('success', 'Order status updated to ' . ucfirst($newStatus));
        redirect(SITE_URL . '/admin/order-detail.php?id=' . $id);
    }
}

$items = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ?');
$items->execute([$id]);
$items = $items->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card">
            <h5>Order <?= clean($order['order_number']) ?></h5>
            <div class="table-responsive">
                <table class="table table-admin">
                    <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= clean($item['product_name']) ?></td>
                            <td><?= formatPrice($item['price']) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= formatPrice($item['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="text-end">Subtotal</td><td><?= formatPrice($order['subtotal']) ?></td></tr>
                        <tr><td colspan="3" class="text-end">Shipping</td><td><?= formatPrice($order['shipping_cost']) ?></td></tr>
                        <tr><td colspan="3" class="text-end"><strong>Total</strong></td><td><strong><?= formatPrice($order['total']) ?></strong></td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="admin-card">
            <h5>Shipping Address</h5>
            <p class="mb-1"><strong><?= clean($order['shipping_name']) ?></strong></p>
            <p class="mb-1"><?= clean($order['shipping_address']) ?></p>
            <p class="mb-1"><?= clean($order['shipping_city']) ?>, <?= clean($order['shipping_state']) ?> - <?= clean($order['shipping_pincode']) ?></p>
            <p class="mb-1">Phone: <?= clean($order['shipping_phone']) ?></p>
            <p class="mb-0">Email: <?= clean($order['shipping_email']) ?></p>
            <?php if ($order['notes']): ?>
            <hr><p class="mb-0"><strong>Notes:</strong> <?= clean($order['notes']) ?></p>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card">
            <h5>Order Info</h5>
            <p><strong>Status:</strong> <span class="badge-status badge-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></p>
            <p><strong>Payment:</strong> <?= clean($order['payment_method']) ?></p>
            <p><strong>Date:</strong> <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></p>
            <p><strong>Customer:</strong> <?= clean($order['customer_name']) ?></p>
            <hr>
            <form method="POST">
                <label class="form-label fw-semibold">Update Status</label>
                <select name="status" class="form-select mb-3">
                    <?php foreach (['pending','confirmed','processing','shipped','delivered','completed','cancelled'] as $s): ?>
                    <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-admin w-100">Update Status</button>
            </form>
            <a href="<?= SITE_URL ?>/admin/orders.php" class="btn btn-admin-outline w-100 mt-2">Back to Orders</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
