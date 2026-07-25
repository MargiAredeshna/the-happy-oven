<?php
/**
 * The Happy Oven - Checkout
 */
require_once __DIR__ . '/includes/functions.php';
requireCustomer();
$pageTitle = 'Checkout';

$customerId = $_SESSION['customer_id'];

$stmt = $pdo->prepare("SELECT c.*, p.name, p.price, p.discount_price, p.stock, p.id AS pid FROM cart c JOIN products p ON c.product_id = p.id WHERE c.customer_id = ?");
$stmt->execute([$customerId]);
$items = $stmt->fetchAll();

if (empty($items)) {
    setFlash('warning', 'Your cart is empty.');
    redirect(SITE_URL . '/cart.php');
}

$subtotal = 0;
foreach ($items as &$item) {
    $item['unit_price'] = getDisplayPrice($item);
    $item['line_total'] = $item['unit_price'] * $item['quantity'];
    $subtotal += $item['line_total'];
}
unset($item);
$shipping = $subtotal >= FREE_SHIPPING_MIN ? 0 : SHIPPING_COST;
$total = $subtotal + $shipping;

$customer = $pdo->prepare('SELECT * FROM customers WHERE id = ?');
$customer->execute([$customerId]);
$customer = $customer->fetch();

$addresses = $pdo->prepare('SELECT * FROM addresses WHERE customer_id = ? ORDER BY is_default DESC');
$addresses->execute([$customerId]);
$addresses = $addresses->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    }

    $name = trim($_POST['shipping_name'] ?? '');
    $phone = trim($_POST['shipping_phone'] ?? '');
    $email = trim($_POST['shipping_email'] ?? '');
    $address = trim($_POST['shipping_address'] ?? '');
    $city = trim($_POST['shipping_city'] ?? '');
    $state = trim($_POST['shipping_state'] ?? '');
    $pincode = trim($_POST['shipping_pincode'] ?? '');
    $payment = $_POST['payment_method'] ?? 'COD';
    $notes = trim($_POST['notes'] ?? '');
    $saveAddress = isset($_POST['save_address']);

    if ($name === '') $errors[] = 'Name is required.';
    if ($phone === '') $errors[] = 'Phone is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($address === '') $errors[] = 'Address is required.';
    if ($city === '') $errors[] = 'City is required.';
    if ($state === '') $errors[] = 'State is required.';
    if ($pincode === '') $errors[] = 'Pincode is required.';

    // Re-check stock
    foreach ($items as $item) {
        if ($item['quantity'] > $item['stock']) {
            $errors[] = clean($item['name']) . ' does not have enough stock.';
        }
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $orderNumber = generateOrderNumber();
            $pdo->prepare("INSERT INTO orders (order_number, customer_id, shipping_name, shipping_phone, shipping_email, shipping_address, shipping_city, shipping_state, shipping_pincode, subtotal, shipping_cost, total, payment_method, status, notes) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,'pending',?)")
                ->execute([$orderNumber, $customerId, $name, $phone, $email, $address, $city, $state, $pincode, $subtotal, $shipping, $total, $payment, $notes]);

            $orderId = $pdo->lastInsertId();

            $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, price, quantity, total) VALUES (?,?,?,?,?,?)');
            $stockStmt = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');

            foreach ($items as $item) {
                $itemStmt->execute([$orderId, $item['pid'], $item['name'], $item['unit_price'], $item['quantity'], $item['line_total']]);
                $stockStmt->execute([$item['quantity'], $item['pid']]);
            }

            $pdo->prepare('DELETE FROM cart WHERE customer_id = ?')->execute([$customerId]);

            if ($saveAddress) {
                $pdo->prepare('INSERT INTO addresses (customer_id, label, address_line1, city, state, pincode, is_default) VALUES (?, ?, ?, ?, ?, ?, 0)')
                    ->execute([$customerId, 'Shipping', $address, $city, $state, $pincode]);
            }

            $pdo->commit();
            setFlash('success', 'Order placed successfully! Order #' . $orderNumber);
            redirect(SITE_URL . '/account.php?tab=orders');
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Could not place order. Please try again.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Checkout</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/cart.php">Cart</a></li>
                <li class="breadcrumb-item active">Checkout</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-bakery">
            <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= clean($e) ?></li><?php endforeach; ?></ul>
        </div>
        <?php endif; ?>

        <form method="POST" class="form-bakery needs-validation" novalidate>
            <?= csrfField() ?>
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="account-content">
                        <h4 class="mb-4">Shipping Details</h4>
                        <?php if (!empty($addresses)): ?>
                        <div class="mb-3">
                            <label class="form-label">Saved Addresses</label>
                            <select class="form-select" id="savedAddress" onchange="fillAddress(this)">
                                <option value="">— Select saved address —</option>
                                <?php foreach ($addresses as $addr): ?>
                                <option value="<?= $addr['id'] ?>"
                                    data-line="<?= clean($addr['address_line1']) ?>"
                                    data-city="<?= clean($addr['city']) ?>"
                                    data-state="<?= clean($addr['state']) ?>"
                                    data-pin="<?= clean($addr['pincode']) ?>">
                                    <?= clean($addr['label']) ?>: <?= clean($addr['address_line1']) ?>, <?= clean($addr['city']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="shipping_name" class="form-control" required value="<?= clean($_POST['shipping_name'] ?? $customer['name']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone *</label>
                                <input type="text" name="shipping_phone" class="form-control" required value="<?= clean($_POST['shipping_phone'] ?? $customer['phone'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Email *</label>
                                <input type="email" name="shipping_email" class="form-control" required value="<?= clean($_POST['shipping_email'] ?? $customer['email']) ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address *</label>
                                <textarea name="shipping_address" id="shipping_address" class="form-control" rows="2" required><?= clean($_POST['shipping_address'] ?? '') ?></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">City *</label>
                                <input type="text" name="shipping_city" id="shipping_city" class="form-control" required value="<?= clean($_POST['shipping_city'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">State *</label>
                                <input type="text" name="shipping_state" id="shipping_state" class="form-control" required value="<?= clean($_POST['shipping_state'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Pincode *</label>
                                <input type="text" name="shipping_pincode" id="shipping_pincode" class="form-control" required value="<?= clean($_POST['shipping_pincode'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Order Notes</label>
                                <textarea name="notes" class="form-control" rows="2" placeholder="Any special instructions?"><?= clean($_POST['notes'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="save_address" id="saveAddr">
                                    <label class="form-check-label" for="saveAddr">Save this address for future orders</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Payment Method</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" value="COD" id="cod" checked>
                                    <label class="form-check-label" for="cod">Cash on Delivery (COD)</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="order-summary">
                        <h4>Order Summary</h4>
                        <?php foreach ($items as $item): ?>
                        <div class="summary-row">
                            <span><?= clean($item['name']) ?> × <?= $item['quantity'] ?></span>
                            <span><?= formatPrice($item['line_total']) ?></span>
                        </div>
                        <?php endforeach; ?>
                        <hr>
                        <div class="summary-row"><span>Subtotal</span><span><?= formatPrice($subtotal) ?></span></div>
                        <div class="summary-row"><span>Shipping</span><span><?= $shipping > 0 ? formatPrice($shipping) : 'FREE' ?></span></div>
                        <div class="summary-row summary-total"><span>Total</span><span><?= formatPrice($total) ?></span></div>
                        <button type="submit" class="btn btn-bakery w-100 mt-3 btn-lg">Place Order</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
function fillAddress(sel) {
    var opt = sel.options[sel.selectedIndex];
    if (!opt.value) return;
    document.getElementById('shipping_address').value = opt.dataset.line || '';
    document.getElementById('shipping_city').value = opt.dataset.city || '';
    document.getElementById('shipping_state').value = opt.dataset.state || '';
    document.getElementById('shipping_pincode').value = opt.dataset.pin || '';
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
