<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Главная';

// Статистика
$planetsCount  = $pdo->query("SELECT COUNT(*) FROM planets")->fetchColumn();
$starsCount    = $pdo->query("SELECT COUNT(*) FROM stars")->fetchColumn();
$missionsCount = $pdo->query("SELECT COUNT(*) FROM missions")->fetchColumn();
$factsCount    = $pdo->query("SELECT COUNT(*) FROM facts")->fetchColumn();

// Случайный факт
$randomFact = getRandomFact($pdo);

// Топ планет
$topPlanets = $pdo->query("SELECT * FROM planets ORDER BY views DESC LIMIT 4")->fetchAll();

// Топ миссий
$topMissions = $pdo->query("SELECT * FROM missions ORDER BY views DESC LIMIT 3")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-badge">🌌 Исследуй Вселенную</div>
        <h1 class="hero-title">Энциклопедия<br>Космоса</h1>
        <p class="hero-desc">
            Погрузись в мир планет, звёзд и космических миссий.
            Узнавай удивительные факты, проверяй свои знания в викторине
            и открывай бесконечные тайны Вселенной.
        </p>
        <div class="hero-actions">
            <a href="<?= BASE_URL ?>/planets/index.php" class="btn btn-primary btn-lg">🪐 Исследовать планеты</a>
            <a href="<?= BASE_URL ?>/quiz/index.php" class="btn btn-outline btn-lg">🧠 Пройти викторину</a>
        </div>
    </div>
</section>

<!-- Статистика -->
<section class="section-sm">
    <div class="container">
        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-number"><?= $planetsCount ?></div>
                <div class="stat-label">🪐 Планет</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?= $starsCount ?></div>
                <div class="stat-label">⭐ Звёзд</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?= $missionsCount ?></div>
                <div class="stat-label">🚀 Миссий</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?= $factsCount ?></div>
                <div class="stat-label">💡 Фактов</div>
            </div>
        </div>
    </div>
</section>

<!-- Случайный факт -->
<?php if ($randomFact): ?>
<section class="section-sm">
    <div class="container">
        <div class="random-fact">
            <div class="random-fact-label">Знаешь ли ты?</div>
            <div class="random-fact-title"><?= e($randomFact['title']) ?></div>
            <div class="random-fact-text"><?= e($randomFact['content']) ?></div>
            <a href="<?= BASE_URL ?>/facts/index.php" class="btn btn-outline mt-16">Все факты →</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Топ планет -->
<section class="section">
    <div class="container">
        <div class="d-flex align-center gap-12 mb-24" style="justify-content:space-between;flex-wrap:wrap;">
            <div>
                <h2 class="section-title">🪐 Планеты Солнечной системы</h2>
                <p class="section-subtitle">Изучи планеты нашей звёздной системы</p>
            </div>
            <a href="<?= BASE_URL ?>/planets/index.php" class="btn btn-outline">Все планеты →</a>
        </div>
        <div class="cards-grid cards-grid-4">
            <?php foreach ($topPlanets as $planet): ?>
            <a href="<?= BASE_URL ?>/planets/view.php?id=<?= $planet['id'] ?>" class="card" style="text-decoration:none;">
                <div class="card-img-placeholder">🪐</div>
                <div class="card-body">
                    <h3 class="card-title"><?= e($planet['name']) ?></h3>
                    <p class="card-text"><?= e($planet['description']) ?></p>
                    <div class="card-meta">
                        <span class="card-meta-item">🛸 <?= $planet['moons'] ?> спутн.</span>
                        <span class="card-meta-item">📏 <?= number_format($planet['diameter']) ?> км</span>
                        <span class="card-meta-item">👁 <?= $planet['views'] ?></span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Топ миссий -->
<section class="section" style="background: rgba(255,255,255,0.01);">
    <div class="container">
        <div class="d-flex align-center gap-12 mb-24" style="justify-content:space-between;flex-wrap:wrap;">
            <div>
                <h2 class="section-title">🚀 Космические миссии</h2>
                <p class="section-subtitle">Величайшие экспедиции в истории космонавтики</p>
            </div>
            <a href="<?= BASE_URL ?>/missions/index.php" class="btn btn-outline">Все миссии →</a>
        </div>
        <div class="cards-grid">
            <?php foreach ($topMissions as $mission): ?>
            <a href="<?= BASE_URL ?>/missions/view.php?id=<?= $mission['id'] ?>" class="card" style="text-decoration:none;">
                <div class="card-img-placeholder">🛸</div>
                <div class="card-body">
                    <h3 class="card-title"><?= e($mission['name']) ?></h3>
                    <p class="card-text"><?= e($mission['description']) ?></p>
                    <div class="card-meta">
                        <span class="card-meta-item">🌍 <?= e($mission['country']) ?></span>
                        <span class="card-meta-item">📅 <?= $mission['year'] ?></span>
                        <?= getStatusLabel($mission['status']) ?>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section">
    <div class="container text-center">
        <h2 class="section-title">Проверь свои знания о космосе!</h2>
        <p class="section-subtitle">10 вопросов, которые заставят тебя думать как астронавт 🧑‍🚀</p>
        <a href="<?= BASE_URL ?>/quiz/index.php" class="btn btn-primary btn-lg">Начать викторину 🚀</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
