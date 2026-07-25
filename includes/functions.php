<?php
/**
 * The Happy Oven - Helper Functions
 */
require_once __DIR__ . '/../config/database.php';

/**
 * Sanitize input
 */
function clean($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect helper
 */
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

/**
 * Flash message set/get
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Generate slug from string
 */
function slugify($text) {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9-]+/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

/**
 * Format price
 */
function formatPrice($price) {
    return CURRENCY . number_format((float)$price, 2);
}

/**
 * Get product display price (discount if available)
 */
function getDisplayPrice($product) {
    if (!empty($product['discount_price']) && $product['discount_price'] < $product['price']) {
        return $product['discount_price'];
    }
    return $product['price'];
}

/**
 * Check if product is on sale
 */
function isOnSale($product) {
    return !empty($product['discount_price']) && $product['discount_price'] < $product['price'];
}

/**
 * Generate unique order number
 */
function generateOrderNumber() {
    return 'HO' . date('Ymd') . strtoupper(substr(uniqid(), -6));
}

/**
 * Upload image helper
 */
function uploadImage($file, $folder = 'products') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'No file uploaded or upload error.'];
    }

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        return ['success' => false, 'message' => 'Invalid file type. Allowed: ' . implode(', ', $allowed)];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'File size must be under 5MB.'];
    }

    $dir = UPLOAD_PATH . $folder . '/';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $filename = uniqid('img_') . '.' . $ext;
    $destination = $dir . $filename;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $filename];
    }

    return ['success' => false, 'message' => 'Failed to move uploaded file.'];
}

/**
 * Product image URL
 */
function productImage($image) {
    if ($image && file_exists(PRODUCT_UPLOAD . $image)) {
        return SITE_URL . '/uploads/products/' . $image;
    }
    // Placeholder SVG data URI for bakery products
    return SITE_URL . '/assets/images/placeholder-product.svg';
}

/**
 * Category image URL
 */
function categoryImage($image) {
    if ($image && file_exists(UPLOAD_PATH . 'categories/' . $image)) {
        return SITE_URL . '/uploads/categories/' . $image;
    }
    return SITE_URL . '/assets/images/placeholder-category.svg';
}

/**
 * Cart count for header badge
 */
function getCartCount() {
    global $pdo;
    try {
        if (isset($_SESSION['customer_id'])) {
            $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity), 0) FROM cart WHERE customer_id = ?');
            $stmt->execute([$_SESSION['customer_id']]);
            return (int)$stmt->fetchColumn();
        }
        $sessionId = session_id();
        $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity), 0) FROM cart WHERE session_id = ? AND customer_id IS NULL');
        $stmt->execute([$sessionId]);
        return (int)$stmt->fetchColumn();
    } catch (Exception $e) {
        return 0;
    }
}

/**
 * Admin auth check
 */
function requireAdmin() {
    if (!isset($_SESSION['admin_id'])) {
        redirect(SITE_URL . '/admin/login.php');
    }
}

/**
 * Customer auth check
 */
function requireCustomer() {
    if (!isset($_SESSION['customer_id'])) {
        setFlash('warning', 'Please login to continue.');
        redirect(SITE_URL . '/login.php');
    }
}

/**
 * Is admin logged in
 */
function isAdmin() {
    return isset($_SESSION['admin_id']);
}

/**
 * Is customer logged in
 */
function isCustomer() {
    return isset($_SESSION['customer_id']);
}

/**
 * CSRF token
 */
function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

function verifyCsrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Truncate text
 */
function truncate($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

/**
 * Active nav helper
 */
function isActive($page) {
    $current = basename($_SERVER['PHP_SELF']);
    return $current === $page ? 'active' : '';
}
