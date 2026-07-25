<?php
/**
 * Admin Registration
 */
require_once __DIR__ . '/../includes/functions.php';

if (isAdmin()) {
    redirect(SITE_URL . '/admin/index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        $check = $pdo->prepare('SELECT id FROM admins WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'Email already registered.';
        } else {
            $pdo->prepare('INSERT INTO admins (name, email, password, phone) VALUES (?,?,?,?)')
                ->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone]);
            setFlash('success', 'Admin registered. Please login.');
            redirect(SITE_URL . '/admin/login.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Register | <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= SITE_URL ?>/admin/css/admin.css" rel="stylesheet">
</head>
<body>
<div class="admin-login-page">
    <div class="admin-login-card">
        <h2>Register Admin</h2>
        <p class="sub">Create a new admin account</p>
        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= clean($e) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3"><label class="form-label fw-semibold">Name</label><input type="text" name="name" class="form-control" required value="<?= clean($_POST['name'] ?? '') ?>"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Email</label><input type="email" name="email" class="form-control" required value="<?= clean($_POST['email'] ?? '') ?>"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Phone</label><input type="text" name="phone" class="form-control" value="<?= clean($_POST['phone'] ?? '') ?>"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Password</label><input type="password" name="password" class="form-control" required minlength="6"></div>
            <div class="mb-4"><label class="form-label fw-semibold">Confirm Password</label><input type="password" name="confirm_password" class="form-control" required></div>
            <button type="submit" class="btn btn-admin w-100 py-2">Register</button>
        </form>
        <p class="text-center mt-3 mb-0 small"><a href="<?= SITE_URL ?>/admin/login.php">Back to Login</a></p>
    </div>
</div>
</body>
</html>
