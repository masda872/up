<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
$pageTitle = 'Личный кабинет';
$user = getCurrentUser();

// Статистика пользователя
$commentsCount  = $pdo->prepare("SELECT COUNT(*) FROM comments WHERE user_id = ?");
$commentsCount->execute([$user['id']]);
$commentsCount = $commentsCount->fetchColumn();

$likesCount = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE user_id = ?");
$likesCount->execute([$user['id']]);
$likesCount = $likesCount->fetchColumn();

$favoritesCount = $pdo->prepare("SELECT COUNT(*) FROM favorites WHERE user_id = ?");
$favoritesCount->execute([$user['id']]);
$favoritesCount = $favoritesCount->fetchColumn();

// История викторин
$quizHistory = $pdo->prepare("SELECT * FROM quiz_results WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
$quizHistory->execute([$user['id']]);
$quizHistory = $quizHistory->fetchAll();

// Данные пользователя из БД
$userInfo = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$userInfo->execute([$user['id']]);
$userInfo = $userInfo->fetch();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">Главная</a>
            <span class="sep">›</span>
            <span class="current">Личный кабинет</span>
        </div>

        <!-- Профиль -->
        <div class="profile-header">
            <div class="profile-avatar">
                <?= mb_strtoupper(mb_substr($user['username'], 0, 1)) ?>
            </div>
            <div>
                <div class="profile-name"><?= e($user['username']) ?></div>
                <div class="profile-meta">
                    <?php if ($user['role'] === 'admin'): ?>
                        <span class="badge badge-admin">Администратор</span>
                    <?php else: ?>
                        <span class="badge badge-user">Пользователь</span>
                    <?php endif; ?>
                    &nbsp; 📧 <?= e($userInfo['email']) ?>
                    &nbsp; 📅 Зарегистрирован: <?= date('d.m.Y', strtotime($userInfo['created_at'])) ?>
                </div>
            </div>
            <?php if (isAdmin()): ?>
            <div style="margin-left:auto;">
                <a href="<?= BASE_URL ?>/admin/index.php" class="btn btn-primary">⚙️ Панель администратора</a>
            </div>
            <?php endif; ?>
        </div>

        <!-- Статистика -->
        <div class="admin-stats" style="margin-bottom:40px;">
            <div class="admin-stat-card">
                <div class="admin-stat-number"><?= $commentsCount ?></div>
                <div class="admin-stat-label">💬 Комментариев</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-number"><?= $likesCount ?></div>
                <div class="admin-stat-label">❤️ Лайков</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-number"><?= $favoritesCount ?></div>
                <div class="admin-stat-label">⭐ В избранном</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-number"><?= count($quizHistory) ?></div>
                <div class="admin-stat-label">🧠 Прохождений</div>
            </div>
        </div>

        <!-- История викторины -->
        <h2 class="section-title" style="font-size:1.3rem;margin-bottom:20px;">🧠 История викторин</h2>

        <?php if ($quizHistory): ?>
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;margin-bottom:40px;">
            <table class="leaderboard">
                <thead>
                    <tr>
                        <th>Дата</th>
                        <th>Результат</th>
                        <th>Прогресс</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($quizHistory as $r): ?>
                    <?php $percent = $r['total'] > 0 ? round(($r['score'] / $r['total']) * 100) : 0; ?>
                    <tr>
                        <td><?= date('d.m.Y H:i', strtotime($r['created_at'])) ?></td>
                        <td style="color:var(--accent-blue);font-family:'Orbitron',sans-serif;font-weight:700;">
                            <?= $r['score'] ?> / <?= $r['total'] ?>
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div style="flex:1;height:4px;background:rgba(255,255,255,0.1);border-radius:2px;min-width:80px;">
                                    <div style="height:100%;width:<?= $percent ?>%;background:linear-gradient(90deg,var(--accent-blue),var(--accent-purple));border-radius:2px;"></div>
                                </div>
                                <span style="font-size:0.8rem;color:var(--text-muted);"><?= $percent ?>%</span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <p style="color:var(--text-muted);margin-bottom:24px;">Ты ещё не проходил викторину.</p>
        <?php endif; ?>

        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a href="<?= BASE_URL ?>/quiz/index.php" class="btn btn-primary">🧠 Пройти викторину</a>
            <a href="<?= BASE_URL ?>/user/favorites.php" class="btn btn-outline">⭐ Моё избранное</a>
            <a href="<?= BASE_URL ?>/auth/logout.php" class="btn btn-danger">Выйти</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
