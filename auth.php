<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/response.php';

function authApiKey(): void {
    $key = $_SERVER['HTTP_X_API_KEY'] ?? '';
    if (!hash_equals(API_KEY, $key)) {
        sendResponse(401, ['error' => 'API key tidak valid atau tidak dikirim']);
    }
}

function authToken(PDO $pdo): void {
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!preg_match('/^Bearer\s+([a-f0-9]{64})$/i', $header, $match)) {
        sendResponse(401, ['error' => 'Token Bearer tidak ada atau format salah']);
    }

    $stmt = $pdo->prepare(
        'SELECT id FROM api_tokens WHERE token = ? AND expired_at > NOW()'
    );
    $stmt->execute([$match[1]]);
    if (!$stmt->fetch()) {
        sendResponse(401, ['error' => 'Token tidak valid atau sudah kedaluwarsa']);
    }
}
