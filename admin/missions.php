<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$pageTitle = 'Управление миссиями';

if (($_GET['action'] ?? '') === 'delete') {
    $pdo->prepare("DELETE FROM missions WHERE id = ?")->execute([(int)$_GET['id']]);
    header('Location: ' . BASE_URL . '/admin/missions.php?msg=success:Миссия+удалена.'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name']); $country = trim($_POST['country']);
    $year = (int)$_POST['year']; $status = $_POST['status'];
    $desc = trim($_POST['description']);
    if ($name && $desc) {
        if ($id) {
            $pdo->prepare("UPDATE missions SET name=?,country=?,year=?,status=?,description=? WHERE id=?")->execute([$name,$country,$year,$status,$desc,$id]);
            $msg = 'success:Миссия обновлена.';
        } else {
            $pdo->prepare("INSERT INTO missions (name,country,year,status,description) VALUES (?,?,?,?,?)")->execute([$name,$country,$year,$status,$desc]);
            $msg = 'success:Миссия добавлена.';
        }
    } else { $msg = 'error:Заполните обязательные поля.'; }
    header('Location: /admin/missions.php?msg=' . urlencode($msg)); exit;
}

$editM = null;
if (($_GET['action'] ?? '') === 'edit') {
    $stmt = $pdo->prepare("SELECT * FROM missions WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    $editM = $stmt->fetch();
}

$msgParts = $_GET['msg'] ? explode(':', urldecode($_GET['msg']), 2) : [];
$missions = $pdo->query("SELECT * FROM missions ORDER BY year DESC")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="admin-content">
        <h1 class="admin-page-title">🚀 Миссии</h1>
        <?php if ($msgParts): ?>
            <div class="<?= $msgParts[0]==='success'?'form-success':'form-error' ?>"><?= e($msgParts[1]??'') ?></div>
        <?php endif; ?>

        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:24px;margin-bottom:32px;">
            <h2 style="font-family:'Orbitron',sans-serif;font-size:1rem;margin-bottom:20px;color:var(--text-secondary);">
                <?= $editM ? '✏️ Редактировать: '.e($editM['name']) : '➕ Добавить миссию' ?>
            </h2>
            <form method="POST">
                <?php if ($editM): ?><input type="hidden" name="id" value="<?= $editM['id'] ?>"><?php endif; ?>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Название *</label>
                        <input type="text" name="name" class="form-control" required value="<?= e($editM['name']??'') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Страна</label>
                        <input type="text" name="country" class="form-control" value="<?= e($editM['country']??'') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Год</label>
                        <input type="number" name="year" class="form-control" min="1950" max="2100" value="<?= $editM['year']??date('Y') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Статус</label>
                        <select name="status" class="form-control">
                            <option value="active"    <?= ($editM['status']??'')==='active'    ?'selected':'' ?>>Активна</option>
                            <option value="completed" <?= ($editM['status']??'')==='completed' ?'selected':'' ?>>Завершена</option>
                            <option value="failed"    <?= ($editM['status']??'')==='failed'    ?'selected':'' ?>>Неудача</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Описание *</label>
                    <textarea name="description" class="form-control" rows="4"><?= e($editM['description']??'') ?></textarea>
                </div>
                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn btn-primary"><?= $editM?'Сохранить':'Добавить' ?></button>
                    <?php if ($editM): ?><a href="<?= BASE_URL ?>/admin/missions.php" class="btn btn-outline">Отмена</a><?php endif; ?>
                </div>
            </form>
        </div>

        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
            <table class="admin-table">
                <thead><tr><th>Название</th><th>Страна</th><th>Год</th><th>Статус</th><th>👁</th><th>Действия</th></tr></thead>
                <tbody>
                    <?php foreach ($missions as $m): ?>
                    <tr>
                        <td style="color:var(--text-primary);font-weight:500;"><?= e($m['name']) ?></td>
                        <td><?= e($m['country']) ?></td>
                        <td><?= $m['year'] ?></td>
                        <td><?= getStatusLabel($m['status']) ?></td>
                        <td><?= $m['views'] ?></td>
                        <td><div class="admin-table-actions">
                            <a href="?action=edit&id=<?= $m['id'] ?>" class="btn btn-outline btn-sm">✏️</a>
                            <a href="?action=delete&id=<?= $m['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить?')">🗑️</a>
                        </div></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
