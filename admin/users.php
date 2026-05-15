<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$pageTitle = 'Управление пользователями';
$currentUser = getCurrentUser();

// Блокировка/разблокировка
if (($_GET['action'] ?? '') === 'toggle_block') {
    $uid = (int)($_GET['id'] ?? 0);
    if ($uid && $uid !== $currentUser['id']) {
        $stmt = $pdo->prepare("SELECT is_blocked FROM users WHERE id = ?");
        $stmt->execute([$uid]);
        $u = $stmt->fetch();
        $pdo->prepare("UPDATE users SET is_blocked = ? WHERE id = ?")->execute([$u['is_blocked'] ? 0 : 1, $uid]);
    }
    header('Location: ' . BASE_URL . '/admin/users.php');
    exit;
}

// Изменение роли
if (($_GET['action'] ?? '') === 'toggle_role') {
    $uid = (int)($_GET['id'] ?? 0);
    if ($uid && $uid !== $currentUser['id']) {
        $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$uid]);
        $u = $stmt->fetch();
        $newRole = $u['role'] === 'admin' ? 'user' : 'admin';
        $pdo->prepare("UPDATE users SET role = ? WHERE id = ?")->execute([$newRole, $uid]);
    }
    header('Location: ' . BASE_URL . '/admin/users.php');
    exit;
}

$users = $pdo->query("
    SELECT u.*,
        (SELECT COUNT(*) FROM comments c WHERE c.user_id = u.id) as comments_count,
        (SELECT COUNT(*) FROM quiz_results r WHERE r.user_id = u.id) as quiz_count
    FROM users u
    ORDER BY u.created_at DESC
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="admin-content">
        <h1 class="admin-page-title">👤 Пользователи</h1>

        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Пользователь</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Статус</th>
                        <th>Комм.</th>
                        <th>Тесты</th>
                        <th>Дата рег.</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr style="<?= $u['is_blocked'] ? 'opacity:0.6' : '' ?>">
                        <td style="color:var(--text-primary);font-weight:500;">
                            <?= e($u['username']) ?>
                            <?= $u['id'] == $currentUser['id'] ? '<span style="font-size:0.75rem;color:var(--accent-blue);">(вы)</span>' : '' ?>
                        </td>
                        <td><?= e($u['email']) ?></td>
                        <td>
                            <?php if ($u['role'] === 'admin'): ?>
                                <span class="badge badge-admin">admin</span>
                            <?php else: ?>
                                <span class="badge badge-user">user</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($u['is_blocked']): ?>
                                <span class="badge badge-failed">Заблокирован</span>
                            <?php else: ?>
                                <span class="badge badge-active">Активен</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $u['comments_count'] ?></td>
                        <td><?= $u['quiz_count'] ?></td>
                        <td style="font-size:0.8rem;"><?= date('d.m.Y', strtotime($u['created_at'])) ?></td>
                        <td>
                            <?php if ($u['id'] != $currentUser['id']): ?>
                            <div class="admin-table-actions">
                                <a href="?action=toggle_role&id=<?= $u['id'] ?>" class="btn btn-outline btn-sm" title="Изменить роль">
                                    <?= $u['role'] === 'admin' ? '👤' : '⚙️' ?>
                                </a>
                                <a href="?action=toggle_block&id=<?= $u['id'] ?>" class="btn btn-sm <?= $u['is_blocked'] ? 'btn-outline' : 'btn-danger' ?>" title="<?= $u['is_blocked'] ? 'Разблокировать' : 'Заблокировать' ?>">
                                    <?= $u['is_blocked'] ? '🔓' : '🔒' ?>
                                </a>
                            </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
