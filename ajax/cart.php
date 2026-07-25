<?php
/**
 * AJAX Cart Handler
 */
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$customerId = $_SESSION['customer_id'] ?? null;
$sessionId = session_id();

function cartWhere($customerId, $sessionId) {
    if ($customerId) {
        return ['customer_id = ?', [$customerId]];
    }
    return ['session_id = ? AND customer_id IS NULL', [$sessionId]];
}

switch ($action) {
    case 'add':
        $productId = (int)($_POST['product_id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));

        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? AND status = 1');
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Product not found.']);
            exit;
        }
        if ($product['stock'] < $qty) {
            echo json_encode(['success' => false, 'message' => 'Insufficient stock.']);
            exit;
        }

        // Check existing cart item
        if ($customerId) {
            $check = $pdo->prepare('SELECT id, quantity FROM cart WHERE customer_id = ? AND product_id = ?');
            $check->execute([$customerId, $productId]);
        } else {
            $check = $pdo->prepare('SELECT id, quantity FROM cart WHERE session_id = ? AND customer_id IS NULL AND product_id = ?');
            $check->execute([$sessionId, $productId]);
        }
        $existing = $check->fetch();

        if ($existing) {
            $newQty = $existing['quantity'] + $qty;
            if ($newQty > $product['stock']) {
                echo json_encode(['success' => false, 'message' => 'Cannot add more than available stock.']);
                exit;
            }
            $pdo->prepare('UPDATE cart SET quantity = ? WHERE id = ?')->execute([$newQty, $existing['id']]);
        } else {
            $pdo->prepare('INSERT INTO cart (customer_id, session_id, product_id, quantity) VALUES (?, ?, ?, ?)')
                ->execute([$customerId, $customerId ? null : $sessionId, $productId, $qty]);
        }

        echo json_encode(['success' => true, 'message' => 'Added to cart!', 'cart_count' => getCartCount()]);
        break;

    case 'update':
        $cartId = (int)($_POST['cart_id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));

        [$where, $params] = cartWhere($customerId, $sessionId);
        $stmt = $pdo->prepare("SELECT c.*, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id = ? AND $where");
        $stmt->execute(array_merge([$cartId], $params));
        $item = $stmt->fetch();

        if (!$item) {
            echo json_encode(['success' => false, 'message' => 'Cart item not found.']);
            exit;
        }
        if ($qty > $item['stock']) {
            echo json_encode(['success' => false, 'message' => 'Insufficient stock.']);
            exit;
        }

        $pdo->prepare('UPDATE cart SET quantity = ? WHERE id = ?')->execute([$qty, $cartId]);
        echo json_encode(['success' => true, 'message' => 'Cart updated.', 'cart_count' => getCartCount()]);
        break;

    case 'remove':
        $cartId = (int)($_POST['cart_id'] ?? 0);
        [$where, $params] = cartWhere($customerId, $sessionId);
        $pdo->prepare("DELETE FROM cart WHERE id = ? AND $where")->execute(array_merge([$cartId], $params));
        echo json_encode(['success' => true, 'message' => 'Item removed.', 'cart_count' => getCartCount()]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
}
