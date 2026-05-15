<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$pageTitle = 'Управление фактами';

if (($_GET['action'] ?? '') === 'delete') {
    $pdo->prepare("DELETE FROM facts WHERE id = ?")->execute([(int)$_GET['id']]);
    header('Location: ' . BASE_URL . '/admin/facts.php?msg=success:Факт+удалён.'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title']); $content = trim($_POST['content']); $category = trim($_POST['category']);
    if ($title && $content) {
        if ($id) {
            $pdo->prepare("UPDATE facts SET title=?,content=?,category=? WHERE id=?")->execute([$title,$content,$category,$id]);
            $msg = 'success:Факт обновлён.';
        } else {
            $pdo->prepare("INSERT INTO facts (title,content,category) VALUES (?,?,?)")->execute([$title,$content,$category]);
            $msg = 'success:Факт добавлен.';
        }
    } else { $msg = 'error:Заполните обязательные поля.'; }
    header('Location: /admin/facts.php?msg=' . urlencode($msg)); exit;
}

$editF = null;
if (($_GET['action'] ?? '') === 'edit') {
    $stmt = $pdo->prepare("SELECT * FROM facts WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    $editF = $stmt->fetch();
}

$msgParts = $_GET['msg'] ? explode(':', urldecode($_GET['msg']), 2) : [];
$facts = $pdo->query("SELECT * FROM facts ORDER BY category, id")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="admin-content">
        <h1 class="admin-page-title">💡 Факты</h1>
        <?php if ($msgParts): ?>
            <div class="<?= $msgParts[0]==='success'?'form-success':'form-error' ?>"><?= e($msgParts[1]??'') ?></div>
        <?php endif; ?>

        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:24px;margin-bottom:32px;">
            <h2 style="font-family:'Orbitron',sans-serif;font-size:1rem;margin-bottom:20px;color:var(--text-secondary);">
                <?= $editF ? '✏️ Редактировать факт' : '➕ Добавить факт' ?>
            </h2>
            <form method="POST">
                <?php if ($editF): ?><input type="hidden" name="id" value="<?= $editF['id'] ?>"><?php endif; ?>
                <div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Заголовок *</label>
                        <input type="text" name="title" class="form-control" required value="<?= e($editF['title']??'') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Категория</label>
                        <input type="text" name="category" class="form-control" placeholder="Планеты" value="<?= e($editF['category']??'') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Содержание *</label>
                    <textarea name="content" class="form-control" rows="4"><?= e($editF['content']??'') ?></textarea>
                </div>
                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn btn-primary"><?= $editF?'Сохранить':'Добавить' ?></button>
                    <?php if ($editF): ?><a href="<?= BASE_URL ?>/admin/facts.php" class="btn btn-outline">Отмена</a><?php endif; ?>
                </div>
            </form>
        </div>

        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
            <table class="admin-table">
                <thead><tr><th>Заголовок</th><th>Категория</th><th>Действия</th></tr></thead>
                <tbody>
                    <?php foreach ($facts as $f): ?>
                    <tr>
                        <td style="color:var(--text-primary);"><?= e(mb_strimwidth($f['title'], 0, 60, '...')) ?></td>
                        <td><span class="badge badge-completed"><?= e($f['category']) ?></span></td>
                        <td><div class="admin-table-actions">
                            <a href="?action=edit&id=<?= $f['id'] ?>" class="btn btn-outline btn-sm">✏️</a>
                            <a href="?action=delete&id=<?= $f['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить?')">🗑️</a>
                        </div></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
