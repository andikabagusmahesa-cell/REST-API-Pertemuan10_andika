<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/helpers/response.php';
require_once __DIR__ . '/helpers/auth.php';

header('Content-Type: application/json; charset=UTF-8');

try {
    $pdo = (new Database())->connect();
    $method = $_SERVER['REQUEST_METHOD'];
    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
    $body = json_decode(file_get_contents('php://input'), true) ?? [];

    if ($method === 'GET') {
        authApiKey();

        if ($id === null) {
            $stmt = $pdo->query('SELECT * FROM buku ORDER BY id ASC');
            sendResponse(200, $stmt->fetchAll());
        }

        $stmt = $pdo->prepare('SELECT * FROM buku WHERE id = ?');
        $stmt->execute([$id]);
        $buku = $stmt->fetch();
        if (!$buku) {
            sendResponse(404, ['error' => 'Buku tidak ditemukan']);
        }
        sendResponse(200, $buku);
    }

    if (in_array($method, ['POST', 'PUT', 'DELETE'], true)) {
        authToken($pdo);
    }

    if ($method === 'POST') {
        foreach (['judul', 'penulis'] as $field) {
            if (empty(trim((string)($body[$field] ?? '')))) {
                sendResponse(400, ['error' => "$field wajib diisi"]);
            }
        }
        $tahun = (string)($body['tahun'] ?? '');
        if (!preg_match('/^\d{4}$/', $tahun)) {
            sendResponse(422, ['error' => 'Tahun harus berupa 4 digit angka']);
        }

        $stmt = $pdo->prepare('INSERT INTO buku (judul, penulis, tahun) VALUES (?, ?, ?)');
        $stmt->execute([trim($body['judul']), trim($body['penulis']), $tahun]);
        sendResponse(201, ['pesan' => 'Buku berhasil ditambahkan', 'id' => (int)$pdo->lastInsertId()]);
    }

    if ($method === 'PUT') {
        if (!$id) {
            sendResponse(400, ['error' => 'ID buku wajib disertakan']);
        }
        $check = $pdo->prepare('SELECT id FROM buku WHERE id = ?');
        $check->execute([$id]);
        if (!$check->fetch()) {
            sendResponse(404, ['error' => 'Buku tidak ditemukan']);
        }
        foreach (['judul', 'penulis'] as $field) {
            if (empty(trim((string)($body[$field] ?? '')))) {
                sendResponse(400, ['error' => "$field wajib diisi"]);
            }
        }
        $tahun = (string)($body['tahun'] ?? '');
        if (!preg_match('/^\d{4}$/', $tahun)) {
            sendResponse(422, ['error' => 'Tahun harus berupa 4 digit angka']);
        }
        $stmt = $pdo->prepare('UPDATE buku SET judul = ?, penulis = ?, tahun = ? WHERE id = ?');
        $stmt->execute([trim($body['judul']), trim($body['penulis']), $tahun, $id]);
        sendResponse(200, ['pesan' => 'Data buku berhasil diubah']);
    }

    if ($method === 'DELETE') {
        if (!$id) {
            sendResponse(400, ['error' => 'ID buku wajib disertakan']);
        }
        $stmt = $pdo->prepare('DELETE FROM buku WHERE id = ?');
        $stmt->execute([$id]);
        if ($stmt->rowCount() === 0) {
            sendResponse(404, ['error' => 'Buku tidak ditemukan']);
        }
        sendResponse(200, ['pesan' => 'Buku berhasil dihapus']);
    }

    sendResponse(405, ['error' => 'Method tidak diizinkan']);
} catch (PDOException $e) {
    sendResponse(500, ['error' => 'Terjadi kesalahan database']);
}
