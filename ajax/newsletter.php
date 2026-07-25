<?php
/**
 * AJAX Newsletter Subscribe
 */
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
if (!$email) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email.']);
    exit;
}

try {
    $stmt = $pdo->prepare('INSERT INTO newsletter (email) VALUES (?)');
    $stmt->execute([$email]);
    echo json_encode(['success' => true, 'message' => 'Thank you for subscribing!']);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo json_encode(['success' => false, 'message' => 'You are already subscribed.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Subscription failed.']);
    }
}
