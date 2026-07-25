<?php
/**
 * Customer Login
 */
require_once __DIR__ . '/includes/functions.php';

if (isCustomer()) {
    redirect(SITE_URL . '/account.php');
}

$pageTitle = 'Login';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request.';
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $errors[] = 'Email and password are required.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM customers WHERE email = ? AND status = 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['customer_id'] = $user['id'];
            $_SESSION['customer_name'] = $user['name'];

            // Merge guest cart
            $sessionId = session_id();
            $guestItems = $pdo->prepare('SELECT * FROM cart WHERE session_id = ? AND customer_id IS NULL');
            $guestItems->execute([$sessionId]);
            foreach ($guestItems->fetchAll() as $g) {
                $exist = $pdo->prepare('SELECT id, quantity FROM cart WHERE customer_id = ? AND product_id = ?');
                $exist->execute([$user['id'], $g['product_id']]);
                $ex = $exist->fetch();
                if ($ex) {
                    $pdo->prepare('UPDATE cart SET quantity = quantity + ? WHERE id = ?')->execute([$g['quantity'], $ex['id']]);
                    $pdo->prepare('DELETE FROM cart WHERE id = ?')->execute([$g['id']]);
                } else {
                    $pdo->prepare('UPDATE cart SET customer_id = ?, session_id = NULL WHERE id = ?')->execute([$user['id'], $g['id']]);
                }
            }

            setFlash('success', 'Welcome back, ' . $user['name'] . '!');
            $redirect = $_GET['redirect'] ?? SITE_URL . '/account.php';
            redirect($redirect);
        } else {
            $errors[] = 'Invalid email or password.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Login</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Login</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="auth-card form-bakery">
            <h2>Welcome Back</h2>
            <p class="auth-sub">Sign in to your account</p>
            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-bakery">
                <?php foreach ($errors as $e): ?><div><?= clean($e) ?></div><?php endforeach; ?>
            </div>
            <?php endif; ?>
            <form method="POST" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required value="<?= clean($_POST['email'] ?? '') ?>">
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-bakery w-100">Login</button>
            </form>
            <p class="text-center mt-3 mb-0" style="font-family:var(--font-ui);">Don't have an account? <a href="<?= SITE_URL ?>/register.php">Register</a></p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
