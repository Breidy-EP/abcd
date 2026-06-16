<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->query('SELECT id, name, description, price, market_price, category, stock, img, img_1, img_2, img_3, img_4 FROM products ORDER BY id');
    $products = $stmt->fetchAll();
    $products = array_map(function ($product) {
        $product['images'] = array_values(array_filter([
            $product['img'] ?? '',
            $product['img_1'] ?? '',
            $product['img_2'] ?? '',
            $product['img_3'] ?? '',
            $product['img_4'] ?? '',
        ]));
        return $product;
    }, $products);
    echo json_encode(['success' => true, 'products' => $products]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = json_decode(file_get_contents('php://input'), true);
    if (!$payload || !isset($payload['action'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Solicitud inválida']);
        exit;
    }

    $action = $payload['action'];
    if ($action === 'update-stock') {
        $productId = intval($payload['product_id'] ?? 0);
        $stock = intval($payload['stock'] ?? 0);
        if ($productId <= 0 || $stock < 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Datos de producto inválidos']);
            exit;
        }

        $stmt = $pdo->prepare('UPDATE products SET stock = :stock WHERE id = :id');
        $stmt->execute(['stock' => $stock, 'id' => $productId]);
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'create') {
        $name = trim($payload['name'] ?? '');
        $description = trim($payload['description'] ?? '');
        $price = floatval($payload['price'] ?? 0);
        $marketPrice = isset($payload['market_price']) && $payload['market_price'] !== '' ? floatval($payload['market_price']) : null;
        $category = trim($payload['category'] ?? '');
        $stock = intval($payload['stock'] ?? 0);
        $img = trim($payload['img'] ?? '');
        $img1 = trim($payload['img_1'] ?? ($payload['images'][0] ?? ''));
        $img2 = trim($payload['img_2'] ?? ($payload['images'][1] ?? ''));
        $img3 = trim($payload['img_3'] ?? ($payload['images'][2] ?? ''));
        $img4 = trim($payload['img_4'] ?? ($payload['images'][3] ?? ''));

        if ($name === '' || $category === '' || $price <= 0 || $stock < 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Datos de producto inválidos']);
            exit;
        }

        try {
            $stmt = $pdo->prepare('INSERT INTO products (name, description, price, market_price, category, stock, img, img_1, img_2, img_3, img_4) VALUES (:name, :description, :price, :market_price, :category, :stock, :img, :img_1, :img_2, :img_3, :img_4)');
            $stmt->execute([
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'market_price' => $marketPrice,
                'category' => $category,
                'stock' => $stock,
                'img' => $img,
                'img_1' => $img1,
                'img_2' => $img2,
                'img_3' => $img3,
                'img_4' => $img4
            ]);

            $productId = $pdo->lastInsertId();
            echo json_encode(['success' => true, 'product' => [
                'id' => intval($productId),
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'market_price' => $marketPrice,
                'category' => $category,
                'stock' => $stock,
                'img' => $img,
                'img_1' => $img1,
                'img_2' => $img2,
                'img_3' => $img3,
                'img_4' => $img4,
                'images' => array_values(array_filter([$img, $img1, $img2, $img3, $img4]))
            ]]);
            exit;
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error al guardar el producto', 'detail' => $e->getMessage()]);
            exit;
        }
    }

    if ($action === 'update') {
        $productId = intval($payload['product_id'] ?? 0);
        $name = trim($payload['name'] ?? '');
        $description = trim($payload['description'] ?? '');
        $price = floatval($payload['price'] ?? 0);
        $marketPrice = isset($payload['market_price']) && $payload['market_price'] !== '' ? floatval($payload['market_price']) : null;
        $category = trim($payload['category'] ?? '');
        $stock = intval($payload['stock'] ?? 0);
        $img = trim($payload['img'] ?? '');
        $img1 = trim($payload['img_1'] ?? ($payload['images'][0] ?? ''));
        $img2 = trim($payload['img_2'] ?? ($payload['images'][1] ?? ''));
        $img3 = trim($payload['img_3'] ?? ($payload['images'][2] ?? ''));
        $img4 = trim($payload['img_4'] ?? ($payload['images'][3] ?? ''));

        if ($productId <= 0 || $name === '' || $category === '' || $price <= 0 || $stock < 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Datos de producto inválidos']);
            exit;
        }

        try {
            $stmt = $pdo->prepare('UPDATE products SET name = :name, description = :description, price = :price, market_price = :market_price, category = :category, stock = :stock, img = :img, img_1 = :img_1, img_2 = :img_2, img_3 = :img_3, img_4 = :img_4 WHERE id = :id');
            $stmt->execute([
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'market_price' => $marketPrice,
                'category' => $category,
                'stock' => $stock,
                'img' => $img,
                'img_1' => $img1,
                'img_2' => $img2,
                'img_3' => $img3,
                'img_4' => $img4,
                'id' => $productId
            ]);

            echo json_encode(['success' => true]);
            exit;
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error al actualizar el producto', 'detail' => $e->getMessage()]);
            exit;
        }
    }

    if ($action === 'delete') {
        $productId = intval($payload['product_id'] ?? 0);
        if ($productId <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID de producto inválido']);
            exit;
        }

        try {
            $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
            $stmt->execute(['id' => $productId]);
            echo json_encode(['success' => true]);
            exit;
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error al eliminar el producto', 'detail' => $e->getMessage()]);
            exit;
        }
    }

    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Acción no soportada']);
    exit;
}

http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Método no permitido']);
