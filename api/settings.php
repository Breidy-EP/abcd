<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

$rawBody = file_get_contents('php://input');
$jsonPayload = json_decode($rawBody, true);
$requestAction = $_POST['action'] ?? ($jsonPayload['action'] ?? null);

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) NOT NULL UNIQUE,
        setting_value TEXT
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'No se pudo asegurar la tabla de configuración', 'detail' => $e->getMessage()]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->query('SELECT setting_key, setting_value FROM settings');
    $rows = $stmt->fetchAll();
    $settings = [];
    foreach ($rows as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    echo json_encode(['success' => true, 'settings' => $settings]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $requestAction;

    if ($action === 'set') {
        $payload = $jsonPayload;
        if (!$payload || !isset($payload['action'], $payload['key'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Solicitud inválida']);
            exit;
        }

        $key = trim($payload['key']);
        $value = trim($payload['value'] ?? '');

        if ($key === '') {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Clave de configuración inválida']);
            exit;
        }

        try {
            $stmt = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value) ON DUPLICATE KEY UPDATE setting_value = :value');
            $stmt->execute(['key' => $key, 'value' => $value]);
            echo json_encode(['success' => true]);
            exit;
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error al guardar la configuración', 'detail' => $e->getMessage()]);
            exit;
        }
    }

    if ($action === 'upload_qr') {
        if (!isset($_FILES['qr_image']) || $_FILES['qr_image']['error'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'No se recibió una imagen válida']);
            exit;
        }

        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $fileType = $_FILES['qr_image']['type'];
        if (!in_array($fileType, $allowed, true)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Formato de imagen no soportado']);
            exit;
        }

        $tmpName = $_FILES['qr_image']['tmp_name'];
        $extension = pathinfo($_FILES['qr_image']['name'], PATHINFO_EXTENSION);
        $extension = strtolower($extension);
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $extension = $fileType === 'image/png' ? 'png' : ($fileType === 'image/webp' ? 'webp' : 'jpg');
        }

        $baseDir = __DIR__ . '/../uploads/qr';
        if (!is_dir($baseDir)) {
            if (!mkdir($baseDir, 0755, true) && !is_dir($baseDir)) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'No se pudo crear el directorio de carga', 'detail' => error_get_last()]);
                exit;
            }
        }
        if (!is_writable($baseDir)) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'El directorio de carga no es escribible', 'detail' => $baseDir]);
            exit;
        }

        $fileName = 'qr_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $extension;
        $destination = $baseDir . DIRECTORY_SEPARATOR . $fileName;

        if (!move_uploaded_file($tmpName, $destination)) {
            $error = error_get_last();
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'No se pudo guardar la imagen', 'detail' => $error ? $error['message'] : 'unknown']);
            exit;
        }

        $publicPath = 'uploads/qr/' . $fileName;

        try {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM settings WHERE setting_key = :key');
            $stmt->execute(['key' => 'qr_image']);
            $exists = $stmt->fetchColumn() > 0;

            if ($exists) {
                $stmt = $pdo->prepare('UPDATE settings SET setting_value = :value WHERE setting_key = :key');
            } else {
                $stmt = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value)');
            }
            $stmt->execute(['key' => 'qr_image', 'value' => $publicPath]);
            echo json_encode(['success' => true, 'url' => $publicPath]);
            exit;
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error al guardar la configuración del QR', 'detail' => $e->getMessage()]);
            exit;
        }
    }
}

http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Método no permitido']);
