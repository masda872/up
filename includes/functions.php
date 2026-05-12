<?php
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function incrementViews(PDO $pdo, string $table, int $id): void {
    $allowed = ['planets', 'stars', 'missions'];
    if (!in_array($table, $allowed)) return;
    $stmt = $pdo->prepare("UPDATE $table SET views = views + 1 WHERE id = ?");
    $stmt->execute([$id]);
}

function getRandomFact(PDO $pdo): array|false {
    $stmt = $pdo->query("SELECT * FROM facts ORDER BY RAND() LIMIT 1");
    return $stmt->fetch();
}

function getLikesCount(PDO $pdo, string $type, int $id): int {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE object_type = ? AND object_id = ?");
    $stmt->execute([$type, $id]);
    return (int)$stmt->fetchColumn();
}

function isLiked(PDO $pdo, int $userId, string $type, int $id): bool {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE user_id = ? AND object_type = ? AND object_id = ?");
    $stmt->execute([$userId, $type, $id]);
    return (bool)$stmt->fetchColumn();
}

function isFavorite(PDO $pdo, int $userId, string $type, int $id): bool {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM favorites WHERE user_id = ? AND object_type = ? AND object_id = ?");
    $stmt->execute([$userId, $type, $id]);
    return (bool)$stmt->fetchColumn();
}

function getApprovedComments(PDO $pdo, string $type, int $id): array {
    $stmt = $pdo->prepare("
        SELECT c.*, u.username 
        FROM comments c 
        JOIN users u ON c.user_id = u.id 
        WHERE c.object_type = ? AND c.object_id = ? AND c.is_approved = 1
        ORDER BY c.created_at DESC
    ");
    $stmt->execute([$type, $id]);
    return $stmt->fetchAll();
}

function getStatusLabel(string $status): string {
    return match($status) {
        'active'    => '<span class="badge badge-active">Активна</span>',
        'completed' => '<span class="badge badge-completed">Завершена</span>',
        'failed'    => '<span class="badge badge-failed">Неудача</span>',
        default     => '<span class="badge">Неизвестно</span>',
    };
}

function paginate(PDO $pdo, string $query, array $params, int $perPage, int $page): array {
    $offset = ($page - 1) * $perPage;
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM ($query) as t");
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();

    $stmt = $pdo->prepare("$query LIMIT $perPage OFFSET $offset");
    $stmt->execute($params);
    $items = $stmt->fetchAll();

    return [
        'items'       => $items,
        'total'       => $total,
        'pages'       => (int)ceil($total / $perPage),
        'currentPage' => $page,
    ];
}
