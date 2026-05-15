<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Таблица рекордов';

$results = $pdo->query("
    SELECT r.*, u.role
    FROM quiz_results r
    LEFT JOIN users u ON r.user_id = u.id
    ORDER BY r.score DESC, r.created_at ASC
    LIMIT 50
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container" style="max-width:800px;">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">Главная</a>
            <span class="sep">›</span>
            <a href="<?= BASE_URL ?>/quiz/index.php">Викторина</a>
            <span class="sep">›</span>
            <span class="current">Таблица рекордов</span>
        </div>

        <h1 class="section-title">🏆 Таблица рекордов</h1>
        <p class="section-subtitle">Лучшие знатоки космоса</p>

        <div style="margin-bottom:24px;">
            <a href="<?= BASE_URL ?>/quiz/index.php" class="btn btn-primary">🧠 Пройти викторину</a>
        </div>

        <?php if (!$results): ?>
            <div style="text-align:center;padding:60px 0;color:var(--text-muted);">
                <div style="font-size:4rem;margin-bottom:16px;">🌌</div>
                <p>Пока никто не проходил викторину. Будь первым!</p>
            </div>
        <?php else: ?>
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
            <table class="leaderboard">
                <thead>
                    <tr>
                        <th style="width:60px;">#</th>
                        <th>Игрок</th>
                        <th>Результат</th>
                        <th>%</th>
                        <th>Дата</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $i => $r): ?>
                    <?php
                        $rank = $i + 1;
                        $rankClass = match($rank) { 1 => 'rank-1', 2 => 'rank-2', 3 => 'rank-3', default => '' };
                        $rankIcon  = match($rank) { 1 => '🥇', 2 => '🥈', 3 => '🥉', default => $rank };
                        $percent = $r['total'] > 0 ? round(($r['score'] / $r['total']) * 100) : 0;
                    ?>
                    <tr>
                        <td><span class="rank <?= $rankClass ?>"><?= $rankIcon ?></span></td>
                        <td>
                            <span style="color:var(--text-primary);font-weight:500;"><?= e($r['username']) ?></span>
                            <?php if ($r['role'] === 'admin'): ?>
                                <span class="badge badge-admin" style="margin-left:6px;">admin</span>
                            <?php endif; ?>
                        </td>
                        <td style="color:var(--accent-blue);font-family:'Orbitron',sans-serif;font-weight:700;">
                            <?= $r['score'] ?> / <?= $r['total'] ?>
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div style="flex:1;height:4px;background:rgba(255,255,255,0.1);border-radius:2px;min-width:60px;">
                                    <div style="height:100%;width:<?= $percent ?>%;background:linear-gradient(90deg,var(--accent-blue),var(--accent-purple));border-radius:2px;"></div>
                                </div>
                                <span style="font-size:0.8rem;color:var(--text-muted);"><?= $percent ?>%</span>
                            </div>
                        </td>
                        <td style="color:var(--text-muted);font-size:0.8rem;">
                            <?= date('d.m.Y', strtotime($r['created_at'])) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
