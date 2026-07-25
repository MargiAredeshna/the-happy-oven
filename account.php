<?php
/**
 * My Account
 */
require_once __DIR__ . '/includes/functions.php';
requireCustomer();
$pageTitle = 'My Account';

$customerId = $_SESSION['customer_id'];
$tab = $_GET['tab'] ?? 'profile';
$errors = [];
$success = '';

$customer = $pdo->prepare('SELECT * FROM customers WHERE id = ?');
$customer->execute([$customerId]);
$customer = $customer->fetch();

// Profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'profile') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        if ($name === '') {
            $errors[] = 'Name is required.';
        } else {
            $pdo->prepare('UPDATE customers SET name = ?, phone = ? WHERE id = ?')->execute([$name, $phone, $customerId]);
            $_SESSION['customer_name'] = $name;
            $customer['name'] = $name;
            $customer['phone'] = $phone;
            $success = 'Profile updated successfully.';
            $tab = 'profile';
        }
    }
}

// Change password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'password') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request.';
    } else {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        if (!password_verify($current, $customer['password'])) {
            $errors[] = 'Current password is incorrect.';
        } elseif (strlen($new) < 6) {
            $errors[] = 'New password must be at least 6 characters.';
        } elseif ($new !== $confirm) {
            $errors[] = 'Passwords do not match.';
        } else {
            $pdo->prepare('UPDATE customers SET password = ? WHERE id = ?')
                ->execute([password_hash($new, PASSWORD_DEFAULT), $customerId]);
            $success = 'Password changed successfully.';
            $tab = 'password';
        }
    }
}

// Add address
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'address') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request.';
    } else {
        $label = trim($_POST['label'] ?? 'Home');
        $line1 = trim($_POST['address_line1'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $pincode = trim($_POST['pincode'] ?? '');
        if ($line1 && $city && $state && $pincode) {
            $pdo->prepare('INSERT INTO addresses (customer_id, label, address_line1, city, state, pincode) VALUES (?,?,?,?,?,?)')
                ->execute([$customerId, $label, $line1, $city, $state, $pincode]);
            $success = 'Address saved.';
            $tab = 'addresses';
        } else {
            $errors[] = 'Please fill all address fields.';
            $tab = 'addresses';
        }
    }
}

// Delete address
if (isset($_GET['delete_address'])) {
    $pdo->prepare('DELETE FROM addresses WHERE id = ? AND customer_id = ?')
        ->execute([(int)$_GET['delete_address'], $customerId]);
    setFlash('success', 'Address deleted.');
    redirect(SITE_URL . '/account.php?tab=addresses');
}

$orders = $pdo->prepare('SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC');
$orders->execute([$customerId]);
$orders = $orders->fetchAll();

$addresses = $pdo->prepare('SELECT * FROM addresses WHERE customer_id = ? ORDER BY is_default DESC, id DESC');
$addresses->execute([$customerId]);
$addresses = $addresses->fetchAll();

// Order detail view
$orderDetail = null;
$orderItems = [];
if ($tab === 'order' && isset($_GET['id'])) {
    $os = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND customer_id = ?');
    $os->execute([(int)$_GET['id'], $customerId]);
    $orderDetail = $os->fetch();
    if ($orderDetail) {
        $ois = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ?');
        $ois->execute([$orderDetail['id']]);
        $orderItems = $ois->fetchAll();
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>My Account</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Account</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <?php if ($success): ?>
        <div class="alert alert-success alert-bakery"><?= clean($success) ?></div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-bakery">
            <?php foreach ($errors as $e): ?><div><?= clean($e) ?></div><?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-3">
                <div class="account-sidebar">
                    <p class="mb-3" style="font-family:var(--font-ui);font-weight:700;color:var(--brown);">Hello, <?= clean($customer['name']) ?></p>
                    <nav class="nav flex-column">
                        <a class="nav-link <?= $tab === 'profile' ? 'active' : '' ?>" href="?tab=profile"><i class="bi bi-person me-2"></i>Profile</a>
                        <a class="nav-link <?= in_array($tab, ['orders', 'order']) ? 'active' : '' ?>" href="?tab=orders"><i class="bi bi-bag me-2"></i>Orders</a>
                        <a class="nav-link <?= $tab === 'addresses' ? 'active' : '' ?>" href="?tab=addresses"><i class="bi bi-geo-alt me-2"></i>Addresses</a>
                        <a class="nav-link <?= $tab === 'password' ? 'active' : '' ?>" href="?tab=password"><i class="bi bi-lock me-2"></i>Change Password</a>
                        <a class="nav-link" href="<?= SITE_URL ?>/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
                    </nav>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="account-content form-bakery">
                    <?php if ($tab === 'profile'): ?>
                    <h4 class="mb-4">Profile Information</h4>
                    <form method="POST">
                        <?= csrfField() ?>
                        <input type="hidden" name="form" value="profile">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" value="<?= clean($customer['name']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?= clean($customer['email']) ?>" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?= clean($customer['phone'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-bakery">Update Profile</button>
                            </div>
                        </div>
                    </form>

                    <?php elseif ($tab === 'orders'): ?>
                    <h4 class="mb-4">Order History</h4>
                    <?php if (empty($orders)): ?>
                    <p class="text-muted">You haven't placed any orders yet.</p>
                    <a href="<?= SITE_URL ?>/shop.php" class="btn btn-bakery">Start Shopping</a>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td><?= clean($o['order_number']) ?></td>
                                    <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                                    <td><?= formatPrice($o['total']) ?></td>
                                    <td><span class="badge bg-<?= $o['status'] === 'cancelled' ? 'danger' : ($o['status'] === 'delivered' || $o['status'] === 'completed' ? 'success' : 'warning') ?>"><?= ucfirst($o['status']) ?></span></td>
                                    <td><a href="?tab=order&id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-bakery">View</a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>

                    <?php elseif ($tab === 'order' && $orderDetail): ?>
                    <h4 class="mb-4">Order <?= clean($orderDetail['order_number']) ?></h4>
                    <p><strong>Status:</strong> <?= ucfirst($orderDetail['status']) ?> &nbsp;|&nbsp; <strong>Date:</strong> <?= date('d M Y, h:i A', strtotime($orderDetail['created_at'])) ?></p>
                    <p><strong>Shipping:</strong> <?= clean($orderDetail['shipping_name']) ?>, <?= clean($orderDetail['shipping_address']) ?>, <?= clean($orderDetail['shipping_city']) ?>, <?= clean($orderDetail['shipping_state']) ?> - <?= clean($orderDetail['shipping_pincode']) ?></p>
                    <table class="table mt-3">
                        <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead>
                        <tbody>
                            <?php foreach ($orderItems as $oi): ?>
                            <tr>
                                <td><?= clean($oi['product_name']) ?></td>
                                <td><?= formatPrice($oi['price']) ?></td>
                                <td><?= $oi['quantity'] ?></td>
                                <td><?= formatPrice($oi['total']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr><td colspan="3" class="text-end">Subtotal</td><td><?= formatPrice($orderDetail['subtotal']) ?></td></tr>
                            <tr><td colspan="3" class="text-end">Shipping</td><td><?= formatPrice($orderDetail['shipping_cost']) ?></td></tr>
                            <tr><td colspan="3" class="text-end"><strong>Total</strong></td><td><strong><?= formatPrice($orderDetail['total']) ?></strong></td></tr>
                        </tfoot>
                    </table>
                    <a href="?tab=orders" class="btn btn-outline-bakery">Back to Orders</a>

                    <?php elseif ($tab === 'addresses'): ?>
                    <h4 class="mb-4">Saved Addresses</h4>
                    <?php foreach ($addresses as $addr): ?>
                    <div class="border rounded p-3 mb-3 d-flex justify-content-between align-items-start">
                        <div>
                            <strong><?= clean($addr['label']) ?></strong><br>
                            <?= clean($addr['address_line1']) ?><br>
                            <?= clean($addr['city']) ?>, <?= clean($addr['state']) ?> - <?= clean($addr['pincode']) ?>
                        </div>
                        <a href="?tab=addresses&delete_address=<?= $addr['id'] ?>" class="btn btn-sm text-danger" data-confirm="Delete this address?"><i class="bi bi-trash"></i></a>
                    </div>
                    <?php endforeach; ?>
                    <hr>
                    <h5 class="mb-3">Add New Address</h5>
                    <form method="POST">
                        <?= csrfField() ?>
                        <input type="hidden" name="form" value="address">
                        <div class="row g-3">
                            <div class="col-md-4"><label class="form-label">Label</label><input type="text" name="label" class="form-control" value="Home"></div>
                            <div class="col-md-8"><label class="form-label">Address</label><input type="text" name="address_line1" class="form-control" required></div>
                            <div class="col-md-4"><label class="form-label">City</label><input type="text" name="city" class="form-control" required></div>
                            <div class="col-md-4"><label class="form-label">State</label><input type="text" name="state" class="form-control" required></div>
                            <div class="col-md-4"><label class="form-label">Pincode</label><input type="text" name="pincode" class="form-control" required></div>
                            <div class="col-12"><button type="submit" class="btn btn-bakery">Save Address</button></div>
                        </div>
                    </form>

                    <?php elseif ($tab === 'password'): ?>
                    <h4 class="mb-4">Change Password</h4>
                    <form method="POST">
                        <?= csrfField() ?>
                        <input type="hidden" name="form" value="password">
                        <div class="mb-3"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">New Password</label><input type="password" name="new_password" class="form-control" required minlength="6"></div>
                        <div class="mb-3"><label class="form-label">Confirm New Password</label><input type="password" name="confirm_password" class="form-control" required></div>
                        <button type="submit" class="btn btn-bakery">Change Password</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
