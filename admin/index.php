<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$pageTitle = 'Панель администратора';

$stats = [
    'planets'  => $pdo->query("SELECT COUNT(*) FROM planets")->fetchColumn(),
    'stars'    => $pdo->query("SELECT COUNT(*) FROM stars")->fetchColumn(),
    'missions' => $pdo->query("SELECT COUNT(*) FROM missions")->fetchColumn(),
    'facts'    => $pdo->query("SELECT COUNT(*) FROM facts")->fetchColumn(),
    'users'    => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'comments_pending' => $pdo->query("SELECT COUNT(*) FROM comments WHERE is_approved = 0")->fetchColumn(),
    'quiz_q'   => $pdo->query("SELECT COUNT(*) FROM quiz_questions")->fetchColumn(),
    'results'  => $pdo->query("SELECT COUNT(*) FROM quiz_results")->fetchColumn(),
];

$topPlanets  = $pdo->query("SELECT name, views FROM planets ORDER BY views DESC LIMIT 5")->fetchAll();
$topStars    = $pdo->query("SELECT name, views FROM stars ORDER BY views DESC LIMIT 5")->fetchAll();
$topMissions = $pdo->query("SELECT name, views FROM missions ORDER BY views DESC LIMIT 5")->fetchAll();
$recentUsers = $pdo->query("SELECT username, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>

    <div class="admin-content">
        <h1 class="admin-page-title">⚙️ Панель администратора</h1>

        <!-- Статистика -->
        <div class="admin-stats">
            <div class="admin-stat-card">
                <div class="admin-stat-number"><?= $stats['planets'] ?></div>
                <div class="admin-stat-label">🪐 Планет</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-number"><?= $stats['stars'] ?></div>
                <div class="admin-stat-label">⭐ Звёзд</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-number"><?= $stats['missions'] ?></div>
                <div class="admin-stat-label">🚀 Миссий</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-number"><?= $stats['facts'] ?></div>
                <div class="admin-stat-label">💡 Фактов</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-number"><?= $stats['users'] ?></div>
                <div class="admin-stat-label">👤 Пользователей</div>
            </div>
            <div class="admin-stat-card" style="<?= $stats['comments_pending'] > 0 ? 'border-color:rgba(239,68,68,0.4)' : '' ?>">
                <div class="admin-stat-number" style="<?= $stats['comments_pending'] > 0 ? 'color:#f87171' : '' ?>"><?= $stats['comments_pending'] ?></div>
                <div class="admin-stat-label">💬 На модерации</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-number"><?= $stats['results'] ?></div>
                <div class="admin-stat-label">🏆 Прохождений теста</div>
            </div>
        </div>

        <!-- Топ просмотров -->
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:24px;margin-bottom:40px;">
            <?php
            $tops = [
                ['🪐 Топ планет',  $topPlanets],
                ['⭐ Топ звёзд',   $topStars],
                ['🚀 Топ миссий',  $topMissions],
            ];
            foreach ($tops as [$title, $items]):
            ?>
            <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;">
                <h3 style="font-family:'Orbitron',sans-serif;font-size:0.85rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:16px;"><?= $title ?></h3>
                <?php foreach ($items as $i => $item): ?>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid rgba(255,255,255,0.04);">
                    <span style="font-size:0.875rem;color:var(--text-secondary);"><?= $i+1 ?>. <?= e($item['name']) ?></span>
                    <span style="font-size:0.8rem;color:var(--accent-blue);">👁 <?= $item['views'] ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Новые пользователи -->
        <h2 style="font-family:'Orbitron',sans-serif;font-size:1rem;color:var(--text-secondary);margin-bottom:16px;">👤 Последние регистрации</h2>
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Пользователь</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Дата</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentUsers as $u): ?>
                    <tr>
                        <td><?= e($u['username']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td>
                            <?php if ($u['role'] === 'admin'): ?>
                                <span class="badge badge-admin">admin</span>
                            <?php else: ?>
                                <span class="badge badge-user">user</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d.m.Y H:i', strtotime($u['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
