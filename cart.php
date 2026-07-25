<?php
/**
 * The Happy Oven - Shopping Cart
 */
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Shopping Cart';

$customerId = $_SESSION['customer_id'] ?? null;
$sessionId = session_id();

// Handle form actions (non-AJAX fallback)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $cartId = (int)($_POST['cart_id'] ?? 0);

    if ($action === 'update' && $cartId) {
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        if ($customerId) {
            $pdo->prepare('UPDATE cart SET quantity = ? WHERE id = ? AND customer_id = ?')->execute([$qty, $cartId, $customerId]);
        } else {
            $pdo->prepare('UPDATE cart SET quantity = ? WHERE id = ? AND session_id = ? AND customer_id IS NULL')->execute([$qty, $cartId, $sessionId]);
        }
        setFlash('success', 'Cart updated.');
    } elseif ($action === 'remove' && $cartId) {
        if ($customerId) {
            $pdo->prepare('DELETE FROM cart WHERE id = ? AND customer_id = ?')->execute([$cartId, $customerId]);
        } else {
            $pdo->prepare('DELETE FROM cart WHERE id = ? AND session_id = ? AND customer_id IS NULL')->execute([$cartId, $sessionId]);
        }
        setFlash('success', 'Item removed from cart.');
    }
    redirect(SITE_URL . '/cart.php');
}

if ($customerId) {
    $stmt = $pdo->prepare("SELECT c.*, p.name, p.slug, p.price, p.discount_price, p.image, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.customer_id = ?");
    $stmt->execute([$customerId]);
} else {
    $stmt = $pdo->prepare("SELECT c.*, p.name, p.slug, p.price, p.discount_price, p.image, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.session_id = ? AND c.customer_id IS NULL");
    $stmt->execute([$sessionId]);
}
$items = $stmt->fetchAll();

$subtotal = 0;
foreach ($items as &$item) {
    $item['unit_price'] = getDisplayPrice($item);
    $item['line_total'] = $item['unit_price'] * $item['quantity'];
    $subtotal += $item['line_total'];
}
unset($item);

$shipping = $subtotal >= FREE_SHIPPING_MIN ? 0 : ($subtotal > 0 ? SHIPPING_COST : 0);
$total = $subtotal + $shipping;

require_once __DIR__ . '/includes/header.php';
?>
<script>window.SITE_URL = '<?= SITE_URL ?>';</script>

<div class="page-banner">
    <div class="container">
        <h1>Shopping Cart</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Cart</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <?php if (empty($items)): ?>
        <div class="empty-state">
            <i class="bi bi-bag"></i>
            <h3>Your cart is empty</h3>
            <p>Looks like you haven't added any treats yet.</p>
            <a href="<?= SITE_URL ?>/shop.php" class="btn btn-bakery">Continue Shopping</a>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="table-responsive cart-table">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?= productImage($item['image']) ?>" alt="" style="width:70px;height:70px;object-fit:cover;border-radius:8px;">
                                        <div>
                                            <a href="<?= SITE_URL ?>/product.php?slug=<?= urlencode($item['slug']) ?>" style="font-family:var(--font-display);font-weight:600;color:var(--brown-dark);"><?= clean($item['name']) ?></a>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-family:var(--font-ui);font-weight:600;"><?= formatPrice($item['unit_price']) ?></td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
                                        <div class="qty-control">
                                            <button type="button" class="qty-minus">−</button>
                                            <input type="number" name="quantity" class="qty-input" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>">
                                            <button type="button" class="qty-plus">+</button>
                                        </div>
                                        <button type="submit" class="btn btn-sm btn-outline-bakery mt-1">Update</button>
                                    </form>
                                </td>
                                <td style="font-family:var(--font-ui);font-weight:700;"><?= formatPrice($item['line_total']) ?></td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
                                        <button type="submit" class="btn btn-sm text-danger" data-confirm="Remove this item?"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="order-summary">
                    <h4>Order Summary</h4>
                    <div class="summary-row"><span>Subtotal</span><span><?= formatPrice($subtotal) ?></span></div>
                    <div class="summary-row"><span>Shipping</span><span><?= $shipping > 0 ? formatPrice($shipping) : 'FREE' ?></span></div>
                    <?php if ($subtotal < FREE_SHIPPING_MIN && $subtotal > 0): ?>
                    <p class="small text-muted mt-2">Add <?= formatPrice(FREE_SHIPPING_MIN - $subtotal) ?> more for free shipping!</p>
                    <?php endif; ?>
                    <div class="summary-row summary-total"><span>Total</span><span><?= formatPrice($total) ?></span></div>
                    <a href="<?= SITE_URL ?>/checkout.php" class="btn btn-bakery w-100 mt-3">Proceed to Checkout</a>
                    <a href="<?= SITE_URL ?>/shop.php" class="btn btn-outline-bakery w-100 mt-2">Continue Shopping</a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
