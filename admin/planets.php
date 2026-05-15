<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$pageTitle = 'Управление планетами';
$message = '';

// Удаление
if ($_GET['action'] ?? '' === 'delete') {
    $delId = (int)($_GET['id'] ?? 0);
    if ($delId) {
        $pdo->prepare("DELETE FROM planets WHERE id = ?")->execute([$delId]);
        $message = 'success:Планета удалена.';
    }
    header('Location: /admin/planets.php?msg=' . urlencode($message));
    exit;
}

// Добавление / редактирование
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = (int)($_POST['id'] ?? 0);
    $name        = trim($_POST['name'] ?? '');
    $diameter    = (float)($_POST['diameter'] ?? 0);
    $mass        = trim($_POST['mass'] ?? '');
    $moons       = (int)($_POST['moons'] ?? 0);
    $distance    = (float)($_POST['distance_from_sun'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    if ($name && $description) {
        if ($id) {
            $pdo->prepare("UPDATE planets SET name=?, diameter=?, mass=?, moons=?, distance_from_sun=?, description=? WHERE id=?")
                ->execute([$name, $diameter, $mass, $moons, $distance, $description, $id]);
            $message = 'success:Планета обновлена.';
        } else {
            $pdo->prepare("INSERT INTO planets (name, diameter, mass, moons, distance_from_sun, description) VALUES (?,?,?,?,?,?)")
                ->execute([$name, $diameter, $mass, $moons, $distance, $description]);
            $message = 'success:Планета добавлена.';
        }
    } else {
        $message = 'error:Заполните обязательные поля.';
    }
    header('Location: /admin/planets.php?msg=' . urlencode($message));
    exit;
}

// Редактирование — загрузка данных
$editPlanet = null;
if ($_GET['action'] ?? '' === 'edit') {
    $editId = (int)($_GET['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT * FROM planets WHERE id = ?");
    $stmt->execute([$editId]);
    $editPlanet = $stmt->fetch();
}

$msgParts = $_GET['msg'] ? explode(':', urldecode($_GET['msg']), 2) : [];
$planets = $pdo->query("SELECT * FROM planets ORDER BY distance_from_sun")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="admin-content">
        <h1 class="admin-page-title">🪐 Планеты</h1>

        <?php if ($msgParts): ?>
            <div class="<?= $msgParts[0] === 'success' ? 'form-success' : 'form-error' ?>"><?= e($msgParts[1] ?? '') ?></div>
        <?php endif; ?>

        <!-- Форма добавления/редактирования -->
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:24px;margin-bottom:32px;">
            <h2 style="font-family:'Orbitron',sans-serif;font-size:1rem;margin-bottom:20px;color:var(--text-secondary);">
                <?= $editPlanet ? '✏️ Редактировать: ' . e($editPlanet['name']) : '➕ Добавить планету' ?>
            </h2>
            <form method="POST" action="">
                <?php if ($editPlanet): ?>
                    <input type="hidden" name="id" value="<?= $editPlanet['id'] ?>">
                <?php endif; ?>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Название *</label>
                        <input type="text" name="name" class="form-control" required value="<?= e($editPlanet['name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Масса</label>
                        <input type="text" name="mass" class="form-control" placeholder="5.97×10²⁴ кг" value="<?= e($editPlanet['mass'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Диаметр (км)</label>
                        <input type="number" step="0.1" name="diameter" class="form-control" value="<?= $editPlanet['diameter'] ?? '' ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Спутников</label>
                        <input type="number" name="moons" class="form-control" value="<?= $editPlanet['moons'] ?? 0 ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Расстояние от Солнца (млн км)</label>
                        <input type="number" step="0.1" name="distance_from_sun" class="form-control" value="<?= $editPlanet['distance_from_sun'] ?? '' ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Описание *</label>
                    <textarea name="description" class="form-control" rows="4"><?= e($editPlanet['description'] ?? '') ?></textarea>
                </div>
                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn btn-primary"><?= $editPlanet ? 'Сохранить изменения' : 'Добавить' ?></button>
                    <?php if ($editPlanet): ?>
                    <a href="<?= BASE_URL ?>/admin/planets.php" class="btn btn-outline">Отмена</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Список планет -->
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Диаметр</th>
                        <th>Спутников</th>
                        <th>👁</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($planets as $p): ?>
                    <tr>
                        <td style="color:var(--text-primary);font-weight:500;"><?= e($p['name']) ?></td>
                        <td><?= number_format($p['diameter']) ?> км</td>
                        <td><?= $p['moons'] ?></td>
                        <td><?= $p['views'] ?></td>
                        <td>
                            <div class="admin-table-actions">
                                <a href="?action=edit&id=<?= $p['id'] ?>" class="btn btn-outline btn-sm">✏️</a>
                                <a href="?action=delete&id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить планету?')">🗑️</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
