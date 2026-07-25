<?php
/**
 * One-time database installer for The Happy Oven
 * Run: http://localhost/the-happy-oven/install.php
 * DELETE this file after successful installation.
 */

require_once __DIR__ . '/config/config.php';

$host = DB_HOST;
$port = defined('DB_PORT') ? DB_PORT : '3306';
$user = DB_USER;
$pass = DB_PASS;

try {
    $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $sqlFile = __DIR__ . '/database/happy_oven.sql';
    if (!file_exists($sqlFile)) {
        throw new Exception('SQL file not found: database/happy_oven.sql');
    }

    $sql = file_get_contents($sqlFile);

    // Remove SQL comments
    $sql = preg_replace('/--.*$/m', '', $sql);

    // Split on semicolons
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($statements as $statement) {
        if ($statement !== '') {
            $pdo->exec($statement);
        }
    }

    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Install Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head><body style="background:#FBF6EE;font-family:system-ui;">
    <div class="container py-5" style="max-width:600px;">
    <div class="card shadow border-0 p-4">
    <h2 style="color:#5C3A21;">Installation Successful</h2>
    <p>Database <strong>happy_oven</strong> has been created with sample categories, products, and testimonials.</p>
    <hr>
    <p><strong>Admin login:</strong><br>admin@happyoven.com / admin123</p>
    <p><strong>Demo customer:</strong><br>customer@example.com / customer123</p>
    <hr>
    <a href="index.php" class="btn me-2" style="background:#E89B5C;color:#fff;">Open Store</a>
    <a href="admin/login.php" class="btn btn-dark">Admin Panel</a>
    <p class="text-danger mt-4 mb-0 small"><strong>Security:</strong> Delete <code>install.php</code> after setup.</p>
    </div></div></body></html>';
} catch (Exception $e) {
    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Install Failed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head><body style="background:#FBF6EE;"><div class="container py-5" style="max-width:640px;">
    <div class="card border-danger p-4">
    <h2 class="text-danger">Installation Failed</h2>
    <pre class="bg-light p-3 rounded">' . htmlspecialchars($e->getMessage()) . '</pre>
    <p>Checklist:</p>
    <ol>
      <li>Start <strong>Apache</strong> and <strong>MySQL</strong> in XAMPP Control Panel</li>
      <li>Update DB credentials in <code>config/config.php</code> if root has a password</li>
      <li>Or import <code>database/happy_oven.sql</code> manually via phpMyAdmin</li>
    </ol>
    </div></div></body></html>';
}
