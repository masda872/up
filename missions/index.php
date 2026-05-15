<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Космические миссии';

$sort    = $_GET['sort']    ?? 'year';
$status  = $_GET['status']  ?? '';
$country = $_GET['country'] ?? '';

$allowedSort = ['year' => 'year DESC', 'name' => 'name', 'views' => 'views DESC'];
$orderBy = $allowedSort[$sort] ?? 'year DESC';

$where  = [];
$params = [];

if ($status && in_array($status, ['active', 'completed', 'failed'])) {
    $where[]  = 'status = ?';
    $params[] = $status;
}
if ($country) {
    $where[]  = 'country LIKE ?';
    $params[] = '%' . $country . '%';
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$stmt = $pdo->prepare("SELECT * FROM missions $whereSQL ORDER BY $orderBy");
$stmt->execute($params);
$missions = $stmt->fetchAll();

$countries = $pdo->query("SELECT DISTINCT country FROM missions ORDER BY country")->fetchAll(PDO::FETCH_COLUMN);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">Главная</a>
            <span class="sep">›</span>
            <span class="current">Миссии</span>
        </div>

        <h1 class="section-title">🚀 Космические миссии</h1>
        <p class="section-subtitle">Величайшие экспедиции человечества в космос</p>

        <div class="filter-bar" style="flex-wrap:wrap;gap:8px;">
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                <span style="color:var(--text-muted);font-size:0.85rem;">Сортировать:</span>
                <a href="?sort=year&status=<?= urlencode($status) ?>&country=<?= urlencode($country) ?>"   class="btn btn-sm <?= $sort==='year'  ? 'btn-primary':'btn-outline' ?>">По году</a>
                <a href="?sort=name&status=<?= urlencode($status) ?>&country=<?= urlencode($country) ?>"   class="btn btn-sm <?= $sort==='name'  ? 'btn-primary':'btn-outline' ?>">По названию</a>
                <a href="?sort=views&status=<?= urlencode($status) ?>&country=<?= urlencode($country) ?>"  class="btn btn-sm <?= $sort==='views' ? 'btn-primary':'btn-outline' ?>">Популярные</a>
            </div>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                <span style="color:var(--text-muted);font-size:0.85rem;">Статус:</span>
                <a href="?sort=<?= urlencode($sort) ?>&country=<?= urlencode($country) ?>"                   class="btn btn-sm <?= !$status ? 'btn-primary':'btn-outline' ?>">Все</a>
                <a href="?sort=<?= urlencode($sort) ?>&status=active&country=<?= urlencode($country) ?>"     class="btn btn-sm <?= $status==='active'    ? 'btn-primary':'btn-outline' ?>">Активные</a>
                <a href="?sort=<?= urlencode($sort) ?>&status=completed&country=<?= urlencode($country) ?>"  class="btn btn-sm <?= $status==='completed' ? 'btn-primary':'btn-outline' ?>">Завершённые</a>
                <a href="?sort=<?= urlencode($sort) ?>&status=failed&country=<?= urlencode($country) ?>"     class="btn btn-sm <?= $status==='failed'    ? 'btn-primary':'btn-outline' ?>">Неудачные</a>
            </div>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                <span style="color:var(--text-muted);font-size:0.85rem;">Страна:</span>
                <a href="?sort=<?= urlencode($sort) ?>&status=<?= urlencode($status) ?>" class="btn btn-sm <?= !$country ? 'btn-primary':'btn-outline' ?>">Все</a>
                <?php foreach ($countries as $c): ?>
                <a href="?sort=<?= urlencode($sort) ?>&status=<?= urlencode($status) ?>&country=<?= urlencode($c) ?>" class="btn btn-sm <?= $country===$c ? 'btn-primary':'btn-outline' ?>"><?= e($c) ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (!$missions): ?>
            <p style="color:var(--text-muted);text-align:center;padding:40px 0;">По выбранным фильтрам ничего не найдено.</p>
        <?php else: ?>
        <div class="cards-grid">
            <?php foreach ($missions as $m): ?>
            <a href="<?= BASE_URL ?>/missions/view.php?id=<?= $m['id'] ?>" class="card" style="text-decoration:none;color:inherit;">
                <div class="card-img-placeholder">🛸</div>
                <div class="card-body">
                    <h3 class="card-title"><?= e($m['name']) ?></h3>
                    <p class="card-text"><?= e($m['description']) ?></p>
                    <div class="card-meta">
                        <span class="card-meta-item">🌍 <?= e($m['country']) ?></span>
                        <span class="card-meta-item">📅 <?= $m['year'] ?></span>
                        <span class="card-meta-item">👁 <?= $m['views'] ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <?= getStatusLabel($m['status']) ?>
                    <span style="font-size:0.8rem;color:var(--accent-blue);">Подробнее →</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
