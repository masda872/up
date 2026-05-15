<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$pageTitle = 'Управление звёздами';

if (($_GET['action'] ?? '') === 'delete') {
    $pdo->prepare("DELETE FROM stars WHERE id = ?")->execute([(int)$_GET['id']]);
    header('Location: ' . BASE_URL . '/admin/stars.php?msg=success:Звезда+удалена.'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $fields = [trim($_POST['name']), trim($_POST['type']), trim($_POST['mass']), (float)$_POST['distance'], trim($_POST['description'])];
    if ($fields[0] && $fields[4]) {
        if ($id) {
            $pdo->prepare("UPDATE stars SET name=?,type=?,mass=?,distance=?,description=? WHERE id=?")->execute([...$fields, $id]);
            $msg = 'success:Звезда обновлена.';
        } else {
            $pdo->prepare("INSERT INTO stars (name,type,mass,distance,description) VALUES (?,?,?,?,?)")->execute($fields);
            $msg = 'success:Звезда добавлена.';
        }
    } else { $msg = 'error:Заполните обязательные поля.'; }
    header('Location: /admin/stars.php?msg=' . urlencode($msg)); exit;
}

$editStar = null;
if (($_GET['action'] ?? '') === 'edit') {
    $stmt = $pdo->prepare("SELECT * FROM stars WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    $editStar = $stmt->fetch();
}

$msgParts = $_GET['msg'] ? explode(':', urldecode($_GET['msg']), 2) : [];
$stars = $pdo->query("SELECT * FROM stars ORDER BY distance")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="admin-content">
        <h1 class="admin-page-title">⭐ Звёзды</h1>
        <?php if ($msgParts): ?>
            <div class="<?= $msgParts[0]==='success'?'form-success':'form-error' ?>"><?= e($msgParts[1]??'') ?></div>
        <?php endif; ?>

        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:24px;margin-bottom:32px;">
            <h2 style="font-family:'Orbitron',sans-serif;font-size:1rem;margin-bottom:20px;color:var(--text-secondary);">
                <?= $editStar ? '✏️ Редактировать: '.e($editStar['name']) : '➕ Добавить звезду' ?>
            </h2>
            <form method="POST">
                <?php if ($editStar): ?><input type="hidden" name="id" value="<?= $editStar['id'] ?>"><?php endif; ?>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Название *</label>
                        <input type="text" name="name" class="form-control" required value="<?= e($editStar['name']??'') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Тип</label>
                        <input type="text" name="type" class="form-control" placeholder="Красный гигант" value="<?= e($editStar['type']??'') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Масса</label>
                        <input type="text" name="mass" class="form-control" value="<?= e($editStar['mass']??'') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Расстояние (св. лет)</label>
                        <input type="number" step="0.01" name="distance" class="form-control" value="<?= $editStar['distance']??0 ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Описание *</label>
                    <textarea name="description" class="form-control" rows="4"><?= e($editStar['description']??'') ?></textarea>
                </div>
                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn btn-primary"><?= $editStar?'Сохранить':'Добавить' ?></button>
                    <?php if ($editStar): ?><a href="<?= BASE_URL ?>/admin/stars.php" class="btn btn-outline">Отмена</a><?php endif; ?>
                </div>
            </form>
        </div>

        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
            <table class="admin-table">
                <thead><tr><th>Название</th><th>Тип</th><th>Расстояние</th><th>👁</th><th>Действия</th></tr></thead>
                <tbody>
                    <?php foreach ($stars as $s): ?>
                    <tr>
                        <td style="color:var(--text-primary);font-weight:500;"><?= e($s['name']) ?></td>
                        <td style="font-size:0.8rem;"><?= e($s['type']) ?></td>
                        <td><?= $s['distance'] == 0 ? 'Наше Солнце' : number_format($s['distance'],2).' св.лет' ?></td>
                        <td><?= $s['views'] ?></td>
                        <td><div class="admin-table-actions">
                            <a href="?action=edit&id=<?= $s['id'] ?>" class="btn btn-outline btn-sm">✏️</a>
                            <a href="?action=delete&id=<?= $s['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить?')">🗑️</a>
                        </div></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
