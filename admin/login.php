<?php
/**
 * Admin Login
 */
require_once __DIR__ . '/../includes/functions.php';

if (isAdmin()) {
    redirect(SITE_URL . '/admin/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = ?');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            redirect(SITE_URL . '/admin/index.php');
        } else {
            $error = 'Invalid email or password.';
        }
    } else {
        $error = 'Please enter email and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= SITE_URL ?>/admin/css/admin.css" rel="stylesheet">
</head>
<body>
<div class="admin-login-page">
    <div class="admin-login-card">
        <h2><i class="bi bi-cup-hot-fill" style="color:#E89B5C;"></i> The Happy Oven</h2>
        <p class="sub">Admin Panel Login</p>
        <?php if ($error): ?>
        <div class="alert alert-danger"><?= clean($error) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" required value="<?= clean($_POST['email'] ?? '') ?>">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-admin w-100 py-2">Login</button>
        </form>
        <p class="text-center mt-3 mb-0 small">
            <a href="<?= SITE_URL ?>/admin/register.php">Register Admin</a>
            &nbsp;·&nbsp;
            <a href="<?= SITE_URL ?>/index.php">Back to Site</a>
        </p>
        <p class="text-center mt-2 mb-0 text-muted" style="font-size:0.75rem;">Default: admin@happyoven.com / admin123</p>
    </div>
</div>
</body>
</html>
