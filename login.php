<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/helpers/response.php';

header('Content-Type: application/json; charset=UTF-8');

try {
    $pdo = (new Database())->connect();
    $body = json_decode(file_get_contents('php://input'), true) ?? [];

    $username = $body['username'] ?? '';
    $password = $body['password'] ?? '';

    if ($username === '' || $password === '') {
        sendResponse(400, ['error' => 'Username dan password wajib diisi']);
    }

    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password'])) {
        sendResponse(401, ['error' => 'Login gagal']);
    }

    $token = bin2hex(random_bytes(32));
    $insert = $pdo->prepare(
        'INSERT INTO api_tokens (token, user_id, expired_at)
         VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))'
    );
    $insert->execute([$token, $user['id']]);

    sendResponse(200, [
        'pesan' => 'Login berhasil',
        'token' => $token,
        'berlaku' => '1 jam'
    ]);
} catch (PDOException $e) {
    sendResponse(500, ['error' => 'Terjadi kesalahan database']);
}
