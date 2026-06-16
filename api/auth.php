<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

$payload = json_decode(file_get_contents('php://input'), true);
if (!$payload || !isset($payload['action'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Solicitud inválida']);
    exit;
}

$action = $payload['action'];

if ($action === 'login') {
    $username = trim($payload['username'] ?? '');
    $password = trim($payload['password'] ?? '');

    if ($username === '' || $password === '') {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Usuario o contraseña faltante']);
        exit;
    }

    $stmt = $pdo->prepare('SELECT id, username, password, role FROM users WHERE username = :username');
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Credenciales inválidas']);
        exit;
    }

    echo json_encode(['success' => true, 'user' => ['id' => $user['id'], 'username' => $user['username'], 'role' => $user['role']]]);
    exit;
}

if ($action === 'register') {
    $username = trim($payload['username'] ?? '');
    $password = trim($payload['password'] ?? '');

    if ($username === '' || $password === '') {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Usuario o contraseña faltante']);
        exit;
    }

    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username');
    $stmt->execute(['username' => $username]);
    if ($stmt->fetch()) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'El usuario ya existe']);
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (username, password, role) VALUES (:username, :password, :role)');
    $stmt->execute(['username' => $username, 'password' => $hashedPassword, 'role' => 'client']);

    echo json_encode(['success' => true, 'user' => ['id' => $pdo->lastInsertId(), 'username' => $username, 'role' => 'client']]);
    exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Acción no soportada']);
