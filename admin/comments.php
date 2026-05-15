<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$pageTitle = 'Модерация комментариев';

// Одобрить
if (($_GET['action'] ?? '') === 'approve') {
    $pdo->prepare("UPDATE comments SET is_approved = 1 WHERE id = ?")->execute([(int)$_GET['id']]);
    header('Location: ' . BASE_URL . '/admin/comments.php?msg=approved');
    exit;
}

// Удалить
if (($_GET['action'] ?? '') === 'delete') {
    $pdo->prepare("DELETE FROM comments WHERE id = ?")->execute([(int)$_GET['id']]);
    header('Location: ' . BASE_URL . '/admin/comments.php?msg=deleted');
    exit;
}

$filter = $_GET['filter'] ?? 'pending';
$where  = $filter === 'all' ? '' : ($filter === 'approved' ? 'WHERE c.is_approved = 1' : 'WHERE c.is_approved = 0');

$comments = $pdo->query("
    SELECT c.*, u.username
    FROM comments c
    JOIN users u ON c.user_id = u.id
    $where
    ORDER BY c.created_at DESC
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="admin-content">
        <h1 class="admin-page-title">💬 Модерация комментариев</h1>

        <?php if ($_GET['msg'] ?? ''): ?>
            <div class="form-success">
                <?= $_GET['msg'] === 'approved' ? 'Комментарий одобрен.' : 'Комментарий удалён.' ?>
            </div>
        <?php endif; ?>

        <div style="display:flex;gap:10px;margin-bottom:24px;">
            <a href="?filter=pending"  class="btn btn-sm <?= $filter==='pending'  ? 'btn-primary':'btn-outline' ?>">На модерации</a>
            <a href="?filter=approved" class="btn btn-sm <?= $filter==='approved' ? 'btn-primary':'btn-outline' ?>">Одобренные</a>
            <a href="?filter=all"      class="btn btn-sm <?= $filter==='all'      ? 'btn-primary':'btn-outline' ?>">Все</a>
        </div>

        <?php if (!$comments): ?>
            <p style="color:var(--text-muted);">Комментариев нет.</p>
        <?php else: ?>
        <div style="display:grid;gap:12px;">
            <?php foreach ($comments as $c): ?>
            <div class="comment" style="background:var(--bg-card);border-color:<?= $c['is_approved'] ? 'rgba(34,197,94,0.2)' : 'rgba(239,68,68,0.2)' ?>;">
                <div class="comment-header">
                    <span class="comment-author">👤 <?= e($c['username']) ?></span>
                    <span style="font-size:0.78rem;color:var(--text-muted);">
                        <?= ucfirst($c['object_type']) ?> #<?= $c['object_id'] ?>
                    </span>
                    <span class="comment-date"><?= date('d.m.Y H:i', strtotime($c['created_at'])) ?></span>
                    <?= $c['is_approved'] ? '<span class="badge badge-active">Одобрен</span>' : '<span class="badge badge-failed">На модерации</span>' ?>
                </div>
                <div class="comment-text"><?= e($c['content']) ?></div>
                <div style="margin-top:12px;display:flex;gap:8px;">
                    <?php if (!$c['is_approved']): ?>
                    <a href="?action=approve&id=<?= $c['id'] ?>&filter=<?= $filter ?>" class="btn btn-sm btn-outline" style="color:#4ade80;border-color:rgba(34,197,94,0.3);">✅ Одобрить</a>
                    <?php endif; ?>
                    <a href="?action=delete&id=<?= $c['id'] ?>&filter=<?= $filter ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить комментарий?')">🗑️ Удалить</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
