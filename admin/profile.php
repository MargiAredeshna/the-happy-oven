<?php
/**
 * Admin - Profile & Change Password
 */
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'My Profile';

$adminId = $_SESSION['admin_id'];
$stmt = $pdo->prepare('SELECT * FROM admins WHERE id = ?');
$stmt->execute([$adminId]);
$admin = $stmt->fetch();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = $_POST['form'] ?? '';

    if ($form === 'profile') {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($name === '') $errors[] = 'Name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';

        if (empty($errors)) {
            $check = $pdo->prepare('SELECT id FROM admins WHERE email = ? AND id != ?');
            $check->execute([$email, $adminId]);
            if ($check->fetch()) {
                $errors[] = 'Email already in use.';
            } else {
                $pdo->prepare('UPDATE admins SET name=?, email=?, phone=? WHERE id=?')
                    ->execute([$name, $email, $phone, $adminId]);
                $_SESSION['admin_name'] = $name;
                $admin['name'] = $name;
                $admin['email'] = $email;
                $admin['phone'] = $phone;
                $success = 'Profile updated.';
            }
        }
    }

    if ($form === 'password') {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (!password_verify($current, $admin['password'])) {
            $errors[] = 'Current password is incorrect.';
        } elseif (strlen($new) < 6) {
            $errors[] = 'New password must be at least 6 characters.';
        } elseif ($new !== $confirm) {
            $errors[] = 'Passwords do not match.';
        } else {
            $pdo->prepare('UPDATE admins SET password = ? WHERE id = ?')
                ->execute([password_hash($new, PASSWORD_DEFAULT), $adminId]);
            $success = 'Password changed successfully.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<?php if ($success): ?><div class="alert alert-success"><?= clean($success) ?></div><?php endif; ?>
<?php if (!empty($errors)): ?><div class="alert alert-danger"><?php foreach ($errors as $e): ?><div><?= clean($e) ?></div><?php endforeach; ?></div><?php endif; ?>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="admin-card">
            <h5>Update Profile</h5>
            <form method="POST">
                <input type="hidden" name="form" value="profile">
                <div class="mb-3"><label class="form-label fw-semibold">Name</label><input type="text" name="name" class="form-control" required value="<?= clean($admin['name']) ?>"></div>
                <div class="mb-3"><label class="form-label fw-semibold">Email</label><input type="email" name="email" class="form-control" required value="<?= clean($admin['email']) ?>"></div>
                <div class="mb-3"><label class="form-label fw-semibold">Phone</label><input type="text" name="phone" class="form-control" value="<?= clean($admin['phone'] ?? '') ?>"></div>
                <button type="submit" class="btn btn-admin">Save Profile</button>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="admin-card">
            <h5>Change Password</h5>
            <form method="POST">
                <input type="hidden" name="form" value="password">
                <div class="mb-3"><label class="form-label fw-semibold">Current Password</label><input type="password" name="current_password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label fw-semibold">New Password</label><input type="password" name="new_password" class="form-control" required minlength="6"></div>
                <div class="mb-3"><label class="form-label fw-semibold">Confirm Password</label><input type="password" name="confirm_password" class="form-control" required></div>
                <button type="submit" class="btn btn-admin">Change Password</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
