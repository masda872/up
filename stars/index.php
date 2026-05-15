<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Звёзды';

$sort = $_GET['sort'] ?? 'distance';
$allowedSort = ['distance' => 'distance', 'name' => 'name', 'views' => 'views DESC'];
$orderBy = $allowedSort[$sort] ?? 'distance';

$typeFilter = $_GET['type'] ?? '';
$params = [];
$where = '';
if ($typeFilter) {
    $where = 'WHERE type LIKE ?';
    $params[] = '%' . $typeFilter . '%';
}

$stmt = $pdo->prepare("SELECT * FROM stars $where ORDER BY $orderBy");
$stmt->execute($params);
$stars = $stmt->fetchAll();

$types = $pdo->query("SELECT DISTINCT type FROM stars ORDER BY type")->fetchAll(PDO::FETCH_COLUMN);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">Главная</a>
            <span class="sep">›</span>
            <span class="current">Звёзды</span>
        </div>

        <h1 class="section-title">⭐ Звёзды</h1>
        <p class="section-subtitle">Знаменитые звёзды нашей галактики и Вселенной</p>

        <div class="filter-bar">
            <span style="color:var(--text-muted);font-size:0.85rem;align-self:center;">Сортировать:</span>
            <a href="?sort=distance<?= $typeFilter ? '&type='.urlencode($typeFilter) : '' ?>" class="btn btn-sm <?= $sort === 'distance' ? 'btn-primary' : 'btn-outline' ?>">По расстоянию</a>
            <a href="?sort=name<?= $typeFilter ? '&type='.urlencode($typeFilter) : '' ?>"     class="btn btn-sm <?= $sort === 'name'     ? 'btn-primary' : 'btn-outline' ?>">По названию</a>
            <a href="?sort=views<?= $typeFilter ? '&type='.urlencode($typeFilter) : '' ?>"    class="btn btn-sm <?= $sort === 'views'    ? 'btn-primary' : 'btn-outline' ?>">Популярные</a>

            <span style="color:var(--text-muted);font-size:0.85rem;align-self:center;margin-left:8px;">Тип:</span>
            <a href="?sort=<?= urlencode($sort) ?>" class="btn btn-sm <?= !$typeFilter ? 'btn-primary' : 'btn-outline' ?>">Все</a>
            <?php foreach ($types as $type): ?>
            <a href="?sort=<?= urlencode($sort) ?>&type=<?= urlencode($type) ?>" class="btn btn-sm <?= $typeFilter === $type ? 'btn-primary' : 'btn-outline' ?>">
                <?= e($type) ?>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="cards-grid">
            <?php foreach ($stars as $star): ?>
            <a href="<?= BASE_URL ?>/stars/view.php?id=<?= $star['id'] ?>" class="card" style="text-decoration:none;color:inherit;">
                <div class="card-img-placeholder">⭐</div>
                <div class="card-body">
                    <h3 class="card-title"><?= e($star['name']) ?></h3>
                    <p style="font-size:0.78rem;color:var(--accent-blue);margin-bottom:8px;"><?= e($star['type']) ?></p>
                    <p class="card-text"><?= e($star['description']) ?></p>
                    <div class="card-meta">
                        <span class="card-meta-item">🔭 <?= $star['distance'] == 0 ? '0 (наше Солнце)' : number_format($star['distance'], 2) . ' св.лет' ?></span>
                        <span class="card-meta-item">👁 <?= $star['views'] ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <span style="font-size:0.8rem;color:var(--accent-blue);">Подробнее →</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
