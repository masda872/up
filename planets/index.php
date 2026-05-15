<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Планеты';

// Сортировка
$sort = $_GET['sort'] ?? 'distance';
$allowedSort = ['distance' => 'distance_from_sun', 'name' => 'name', 'moons' => 'moons DESC', 'diameter' => 'diameter DESC', 'views' => 'views DESC'];
$orderBy = $allowedSort[$sort] ?? 'distance_from_sun';

$planets = $pdo->query("SELECT * FROM planets ORDER BY $orderBy")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">Главная</a>
            <span class="sep">›</span>
            <span class="current">Планеты</span>
        </div>

        <h1 class="section-title">🪐 Планеты Солнечной системы</h1>
        <p class="section-subtitle">Все 8 планет нашей звёздной системы с подробными характеристиками</p>

        <!-- Сортировка -->
        <div class="filter-bar">
            <span style="color:var(--text-muted);font-size:0.85rem;align-self:center;">Сортировать:</span>
            <a href="?sort=distance" class="btn btn-sm <?= $sort === 'distance' ? 'btn-primary' : 'btn-outline' ?>">По удалённости</a>
            <a href="?sort=name"     class="btn btn-sm <?= $sort === 'name'     ? 'btn-primary' : 'btn-outline' ?>">По названию</a>
            <a href="?sort=diameter" class="btn btn-sm <?= $sort === 'diameter' ? 'btn-primary' : 'btn-outline' ?>">По размеру</a>
            <a href="?sort=moons"    class="btn btn-sm <?= $sort === 'moons'    ? 'btn-primary' : 'btn-outline' ?>">По спутникам</a>
            <a href="?sort=views"    class="btn btn-sm <?= $sort === 'views'    ? 'btn-primary' : 'btn-outline' ?>">Популярные</a>
        </div>

        <div class="cards-grid">
            <?php foreach ($planets as $planet): ?>
            <a href="<?= BASE_URL ?>/planets/view.php?id=<?= $planet['id'] ?>" class="card" style="text-decoration:none;color:inherit;">
                <div class="card-img-placeholder">🪐</div>
                <div class="card-body">
                    <h3 class="card-title"><?= e($planet['name']) ?></h3>
                    <p class="card-text"><?= e($planet['description']) ?></p>
                    <div class="card-meta">
                        <span class="card-meta-item">📏 <?= number_format($planet['diameter']) ?> км</span>
                        <span class="card-meta-item">🛸 <?= $planet['moons'] ?> спутн.</span>
                        <span class="card-meta-item">☀️ <?= number_format($planet['distance_from_sun'], 1) ?> млн км</span>
                        <span class="card-meta-item">👁 <?= $planet['views'] ?></span>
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
