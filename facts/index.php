<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Интересные факты';

$category = $_GET['category'] ?? '';
$params = [];
$where = '';
if ($category) {
    $where = 'WHERE category = ?';
    $params[] = $category;
}

$stmt = $pdo->prepare("SELECT * FROM facts $where ORDER BY id");
$stmt->execute($params);
$facts = $stmt->fetchAll();

$categories = $pdo->query("SELECT DISTINCT category FROM facts ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">Главная</a>
            <span class="sep">›</span>
            <span class="current">Факты</span>
        </div>

        <h1 class="section-title">💡 Интересные факты о космосе</h1>
        <p class="section-subtitle">Удивительные и малоизвестные факты о Вселенной</p>

        <!-- Фильтр по категориям -->
        <div class="filter-bar">
            <span style="color:var(--text-muted);font-size:0.85rem;align-self:center;">Категория:</span>
            <a href="<?= BASE_URL ?>/facts/index.php" class="btn btn-sm <?= !$category ? 'btn-primary' : 'btn-outline' ?>">Все</a>
            <?php foreach ($categories as $cat): ?>
            <a href="?category=<?= urlencode($cat) ?>" class="btn btn-sm <?= $category === $cat ? 'btn-primary' : 'btn-outline' ?>">
                <?= e($cat) ?>
            </a>
            <?php endforeach; ?>
        </div>

        <p style="color:var(--text-muted);font-size:0.875rem;margin-bottom:24px;">
            Найдено: <strong style="color:var(--accent-blue);"><?= count($facts) ?></strong> фактов
            <?= $category ? 'в категории «' . e($category) . '»' : '' ?>
        </p>

        <div style="display:grid;gap:16px;">
            <?php foreach ($facts as $fact): ?>
            <div class="fact-card">
                <div class="fact-category"><?= e($fact['category']) ?></div>
                <div class="fact-title"><?= e($fact['title']) ?></div>
                <div class="fact-content"><?= e($fact['content']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (!$facts): ?>
            <p style="color:var(--text-muted);text-align:center;padding:40px 0;">
                В этой категории пока нет фактов.
                <a href="<?= BASE_URL ?>/facts/index.php">Показать все</a>
            </p>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
