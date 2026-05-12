<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'redirect' => '/auth/login.php']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!verifyCsrfToken($data['csrf'] ?? '')) {
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF']);
    exit;
}

$type = $data['type'] ?? '';
$id   = (int)($data['id'] ?? 0);
$userId = $_SESSION['user_id'];

$allowedTypes = ['planet', 'star', 'mission'];
if (!in_array($type, $allowedTypes) || !$id) {
    echo json_encode(['success' => false]);
    exit;
}

$check = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND object_type = ? AND object_id = ?");
$check->execute([$userId, $type, $id]);
$existing = $check->fetch();

if ($existing) {
    $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND object_type = ? AND object_id = ?")->execute([$userId, $type, $id]);
    $favorited = false;
} else {
    $pdo->prepare("INSERT INTO favorites (user_id, object_type, object_id) VALUES (?, ?, ?)")->execute([$userId, $type, $id]);
    $favorited = true;
}

echo json_encode(['success' => true, 'favorited' => $favorited]);
