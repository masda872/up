<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
$pageTitle = 'Моё избранное';
$user = getCurrentUser();

// Избранные планеты
$favPlanets = $pdo->prepare("
    SELECT p.*, f.added_at FROM favorites f
    JOIN planets p ON p.id = f.object_id
    WHERE f.user_id = ? AND f.object_type = 'planet'
    ORDER BY f.added_at DESC
");
$favPlanets->execute([$user['id']]);
$favPlanets = $favPlanets->fetchAll();

// Избранные звёзды
$favStars = $pdo->prepare("
    SELECT s.*, f.added_at FROM favorites f
    JOIN stars s ON s.id = f.object_id
    WHERE f.user_id = ? AND f.object_type = 'star'
    ORDER BY f.added_at DESC
");
$favStars->execute([$user['id']]);
$favStars = $favStars->fetchAll();

// Избранные миссии
$favMissions = $pdo->prepare("
    SELECT m.*, f.added_at FROM favorites f
    JOIN missions m ON m.id = f.object_id
    WHERE f.user_id = ? AND f.object_type = 'mission'
    ORDER BY f.added_at DESC
");
$favMissions->execute([$user['id']]);
$favMissions = $favMissions->fetchAll();

$total = count($favPlanets) + count($favStars) + count($favMissions);
$csrfToken = generateCsrfToken();

require_once __DIR__ . '/../includes/header.php';
?>

<script>const csrfToken = '<?= e($csrfToken) ?>';</script>

<section class="section">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">Главная</a>
            <span class="sep">›</span>
            <a href="<?= BASE_URL ?>/user/profile.php">Профиль</a>
            <span class="sep">›</span>
            <span class="current">Избранное</span>
        </div>

        <h1 class="section-title">⭐ Моё избранное</h1>
        <p class="section-subtitle">
            <?= $total > 0 ? "Сохранено объектов: <strong style='color:var(--accent-blue);'>$total</strong>" : 'У тебя пока нет избранных объектов' ?>
        </p>

        <?php if ($total === 0): ?>
            <div style="text-align:center;padding:60px 0;color:var(--text-muted);">
                <div style="font-size:4rem;margin-bottom:16px;">☆</div>
                <p>Добавляй планеты, звёзды и миссии в избранное,<br>нажимая «☆ В избранное» на их страницах.</p>
                <div style="margin-top:24px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                    <a href="<?= BASE_URL ?>/planets/index.php" class="btn btn-outline">🪐 Планеты</a>
                    <a href="<?= BASE_URL ?>/stars/index.php"   class="btn btn-outline">⭐ Звёзды</a>
                    <a href="<?= BASE_URL ?>/missions/index.php" class="btn btn-outline">🚀 Миссии</a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Планеты -->
        <?php if ($favPlanets): ?>
        <div style="margin-bottom:48px;">
            <h2 style="font-family:'Orbitron',sans-serif;font-size:1.1rem;color:var(--text-secondary);margin-bottom:20px;">🪐 Планеты</h2>
            <div class="cards-grid">
                <?php foreach ($favPlanets as $p): ?>
                <div class="card">
                    <div class="card-img-placeholder">🪐</div>
                    <div class="card-body">
                        <h3 class="card-title"><?= e($p['name']) ?></h3>
                        <p class="card-text"><?= e($p['description']) ?></p>
                        <div class="card-meta">
                            <span class="card-meta-item">📅 <?= date('d.m.Y', strtotime($p['added_at'])) ?></span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="<?= BASE_URL ?>/planets/view.php?id=<?= $p['id'] ?>" class="btn btn-outline btn-sm">Открыть</a>
                        <button class="btn btn-danger btn-sm" onclick="toggleFavorite('planet', <?= $p['id'] ?>, this); this.closest('.card').remove();">✕ Убрать</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Звёзды -->
        <?php if ($favStars): ?>
        <div style="margin-bottom:48px;">
            <h2 style="font-family:'Orbitron',sans-serif;font-size:1.1rem;color:var(--text-secondary);margin-bottom:20px;">⭐ Звёзды</h2>
            <div class="cards-grid">
                <?php foreach ($favStars as $s): ?>
                <div class="card">
                    <div class="card-img-placeholder">⭐</div>
                    <div class="card-body">
                        <h3 class="card-title"><?= e($s['name']) ?></h3>
                        <p style="font-size:0.78rem;color:var(--accent-blue);margin-bottom:6px;"><?= e($s['type']) ?></p>
                        <p class="card-text"><?= e($s['description']) ?></p>
                        <div class="card-meta">
                            <span class="card-meta-item">📅 <?= date('d.m.Y', strtotime($s['added_at'])) ?></span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="<?= BASE_URL ?>/stars/view.php?id=<?= $s['id'] ?>" class="btn btn-outline btn-sm">Открыть</a>
                        <button class="btn btn-danger btn-sm" onclick="toggleFavorite('star', <?= $s['id'] ?>, this); this.closest('.card').remove();">✕ Убрать</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Миссии -->
        <?php if ($favMissions): ?>
        <div style="margin-bottom:48px;">
            <h2 style="font-family:'Orbitron',sans-serif;font-size:1.1rem;color:var(--text-secondary);margin-bottom:20px;">🚀 Миссии</h2>
            <div class="cards-grid">
                <?php foreach ($favMissions as $m): ?>
                <div class="card">
                    <div class="card-img-placeholder">🛸</div>
                    <div class="card-body">
                        <h3 class="card-title"><?= e($m['name']) ?></h3>
                        <p class="card-text"><?= e($m['description']) ?></p>
                        <div class="card-meta">
                            <span class="card-meta-item">🌍 <?= e($m['country']) ?></span>
                            <span class="card-meta-item">📅 <?= date('d.m.Y', strtotime($m['added_at'])) ?></span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="<?= BASE_URL ?>/missions/view.php?id=<?= $m['id'] ?>" class="btn btn-outline btn-sm">Открыть</a>
                        <button class="btn btn-danger btn-sm" onclick="toggleFavorite('mission', <?= $m['id'] ?>, this); this.closest('.card').remove();">✕ Убрать</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
