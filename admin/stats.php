<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$pageTitle = 'Статистика';

$topPlanets  = $pdo->query("SELECT name, views FROM planets ORDER BY views DESC")->fetchAll();
$topStars    = $pdo->query("SELECT name, views FROM stars ORDER BY views DESC")->fetchAll();
$topMissions = $pdo->query("SELECT name, views FROM missions ORDER BY views DESC")->fetchAll();

$totalViews = 
    array_sum(array_column($topPlanets, 'views')) +
    array_sum(array_column($topStars, 'views')) +
    array_sum(array_column($topMissions, 'views'));

$avgScore = $pdo->query("SELECT AVG(score/total*100) FROM quiz_results WHERE total > 0")->fetchColumn();
$bestScore = $pdo->query("SELECT username, score, total FROM quiz_results ORDER BY score DESC, created_at ASC LIMIT 1")->fetch();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="admin-content">
        <h1 class="admin-page-title">📊 Статистика</h1>

        <!-- Общее -->
        <div class="admin-stats" style="margin-bottom:40px;">
            <div class="admin-stat-card">
                <div class="admin-stat-number"><?= number_format($totalViews) ?></div>
                <div class="admin-stat-label">👁 Всего просмотров</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-number"><?= round($avgScore ?? 0) ?>%</div>
                <div class="admin-stat-label">🧠 Средний рез. теста</div>
            </div>
            <?php if ($bestScore): ?>
            <div class="admin-stat-card">
                <div class="admin-stat-number"><?= $bestScore['score'] ?>/<?= $bestScore['total'] ?></div>
                <div class="admin-stat-label">🏆 Лучший: <?= e($bestScore['username']) ?></div>
            </div>
            <?php endif; ?>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:24px;">
            <?php
            $sections = [
                ['🪐 Планеты по просмотрам', $topPlanets],
                ['⭐ Звёзды по просмотрам',  $topStars],
                ['🚀 Миссии по просмотрам',  $topMissions],
            ];
            foreach ($sections as [$title, $items]):
                $maxViews = $items ? max(array_column($items, 'views')) : 1;
                if ($maxViews == 0) $maxViews = 1;
            ?>
            <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;">
                <h3 style="font-family:'Orbitron',sans-serif;font-size:0.8rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:20px;"><?= $title ?></h3>
                <?php foreach ($items as $item): ?>
                <div style="margin-bottom:14px;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:5px;">
                        <span style="font-size:0.85rem;color:var(--text-secondary);"><?= e($item['name']) ?></span>
                        <span style="font-size:0.8rem;color:var(--accent-blue);"><?= $item['views'] ?></span>
                    </div>
                    <div style="height:4px;background:rgba(255,255,255,0.07);border-radius:2px;">
                        <div style="height:100%;width:<?= round($item['views']/$maxViews*100) ?>%;background:linear-gradient(90deg,var(--accent-blue),var(--accent-purple));border-radius:2px;transition:width 1s;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
