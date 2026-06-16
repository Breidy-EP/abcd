<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$payload = json_decode(file_get_contents('php://input'), true);
if (!$payload || !isset($payload['customer_name'], $payload['payment_method'], $payload['total'], $payload['items'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Solicitud incompleta']);
    exit;
}

$customerName = trim($payload['customer_name']);
$paymentMethod = trim($payload['payment_method']);
$total = floatval($payload['total']);
$items = $payload['items'];

if ($customerName === '' || $paymentMethod === '' || $total <= 0 || !is_array($items) || count($items) === 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Datos de pedido inválidos']);
    exit;
}

$pdo->beginTransaction();

try {
    $stmt = $pdo->prepare('INSERT INTO orders (customer_name, payment_method, total) VALUES (:customer_name, :payment_method, :total)');
    $stmt->execute(['customer_name' => $customerName, 'payment_method' => $paymentMethod, 'total' => $total]);
    $orderId = $pdo->lastInsertId();

    $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (:order_id, :product_id, :quantity, :unit_price)');
    $stockStmt = $pdo->prepare('UPDATE products SET stock = stock - :decrement_qty WHERE id = :product_id AND stock >= :available_qty');

    foreach ($items as $item) {
        $itemId = intval($item['id'] ?? 0);
        $quantity = intval($item['qty'] ?? 0);
        $unitPrice = floatval($item['price'] ?? 0);

        if ($itemId <= 0 || $quantity <= 0 || $unitPrice <= 0) {
            throw new Exception('Item inválido');
        }

        $stockStmt->execute([
            'decrement_qty' => $quantity,
            'available_qty' => $quantity,
            'product_id' => $itemId
        ]);
        if ($stockStmt->rowCount() === 0) {
            throw new Exception('Stock insuficiente para el producto ' . $itemId);
        }

        $itemStmt->execute(['order_id' => $orderId, 'product_id' => $itemId, 'quantity' => $quantity, 'unit_price' => $unitPrice]);
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'order_id' => $orderId]);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
