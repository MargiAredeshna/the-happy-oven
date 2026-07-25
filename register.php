<?php
/**
 * Customer Registration
 */
require_once __DIR__ . '/includes/functions.php';

if (isCustomer()) {
    redirect(SITE_URL . '/account.php');
}

$pageTitle = 'Register';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request.';
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        $check = $pdo->prepare('SELECT id FROM customers WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'Email already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare('INSERT INTO customers (name, email, password, phone) VALUES (?, ?, ?, ?)')
                ->execute([$name, $email, $hash, $phone]);

            $customerId = $pdo->lastInsertId();

            // Merge guest cart
            $sessionId = session_id();
            $pdo->prepare('UPDATE cart SET customer_id = ?, session_id = NULL WHERE session_id = ? AND customer_id IS NULL')
                ->execute([$customerId, $sessionId]);

            $_SESSION['customer_id'] = $customerId;
            $_SESSION['customer_name'] = $name;
            setFlash('success', 'Welcome to The Happy Oven!');
            redirect(SITE_URL . '/account.php');
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Create Account</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Register</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="auth-card form-bakery">
            <h2>Join Us</h2>
            <p class="auth-sub">Create your Happy Oven account</p>
            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-bakery">
                <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= clean($e) ?></li><?php endforeach; ?></ul>
            </div>
            <?php endif; ?>
            <form method="POST" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <div class="mb-3">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" class="form-control" required value="<?= clean($_POST['name'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required value="<?= clean($_POST['email'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?= clean($_POST['phone'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password *</label>
                    <input type="password" name="password" class="form-control" required minlength="6">
                </div>
                <div class="mb-4">
                    <label class="form-label">Confirm Password *</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-bakery w-100">Register</button>
            </form>
            <p class="text-center mt-3 mb-0" style="font-family:var(--font-ui);">Already have an account? <a href="<?= SITE_URL ?>/login.php">Login</a></p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
