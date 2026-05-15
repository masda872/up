<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: ' . BASE_URL . '/missions/index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM missions WHERE id = ?");
$stmt->execute([$id]);
$mission = $stmt->fetch();
if (!$mission) { header('Location: ' . BASE_URL . '/missions/index.php'); exit; }

incrementViews($pdo, 'missions', $id);

$pageTitle = $mission['name'];
$user = getCurrentUser();
$liked      = $user ? isLiked($pdo, $user['id'], 'mission', $id) : false;
$favorited  = $user ? isFavorite($pdo, $user['id'], 'mission', $id) : false;
$likesCount = getLikesCount($pdo, 'mission', $id);
$comments   = getApprovedComments($pdo, 'mission', $id);

$commentError = '';
$commentSuccess = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    if (!$user) { header('Location: ' . BASE_URL . '/auth/login.php'); exit; }
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $commentError = 'Неверный токен.';
    } else {
        $content = trim($_POST['content'] ?? '');
        if (mb_strlen($content) < 3) $commentError = 'Комментарий слишком короткий.';
        elseif (mb_strlen($content) > 1000) $commentError = 'Слишком длинный (макс. 1000).';
        else {
            $stmt2 = $pdo->prepare("INSERT INTO comments (user_id, object_type, object_id, content, is_approved) VALUES (?, 'mission', ?, ?, 0)");
            $stmt2->execute([$user['id'], $id, $content]);
            $commentSuccess = 'Комментарий отправлен на модерацию.';
        }
    }
}

$csrfToken = generateCsrfToken();
require_once __DIR__ . '/../includes/header.php';
?>

<script>const csrfToken = '<?= e($csrfToken) ?>';</script>

<section class="object-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">Главная</a>
            <span class="sep">›</span>
            <a href="<?= BASE_URL ?>/missions/index.php">Миссии</a>
            <span class="sep">›</span>
            <span class="current"><?= e($mission['name']) ?></span>
        </div>

        <div class="object-hero-inner">
            <div class="object-image">
                <div class="object-image-placeholder">🛸</div>
            </div>
            <div>
                <?= getStatusLabel($mission['status']) ?>
                <h1 class="object-title" style="margin-top:12px;"><?= e($mission['name']) ?></h1>
                <p class="object-desc"><?= e($mission['description']) ?></p>

                <div class="object-params">
                    <div class="param-card">
                        <div class="param-value"><?= e($mission['country']) ?></div>
                        <div class="param-label">Страна</div>
                    </div>
                    <div class="param-card">
                        <div class="param-value"><?= $mission['year'] ?></div>
                        <div class="param-label">Год запуска</div>
                    </div>
                    <div class="param-card">
                        <div class="param-value"><?= $mission['views'] ?></div>
                        <div class="param-label">Просмотров</div>
                    </div>
                </div>

                <div class="object-actions">
                    <button
                        class="btn btn-outline <?= $liked ? 'liked' : '' ?>"
                        onclick="toggleLike('mission', <?= $id ?>, this)"
                        style="<?= $liked ? 'color:var(--accent-pink);border-color:var(--accent-pink)' : '' ?>"
                    >
                        <?= $liked ? '❤️' : '🤍' ?> <span class="like-count"><?= $likesCount ?></span> лайков
                    </button>
                    <button
                        class="btn btn-outline <?= $favorited ? 'favorited' : '' ?>"
                        onclick="toggleFavorite('mission', <?= $id ?>, this)"
                        style="<?= $favorited ? 'color:gold;border-color:gold' : '' ?>"
                    >
                        <?= $favorited ? '⭐ В избранном' : '☆ В избранное' ?>
                    </button>
                    <a href="<?= BASE_URL ?>/missions/index.php" class="btn btn-outline">← Все миссии</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container" style="max-width:800px;">
        <div class="comments-section">
            <h2 class="comments-title">💬 Комментарии (<?= count($comments) ?>)</h2>
            <?php foreach ($comments as $comment): ?>
            <div class="comment">
                <div class="comment-header">
                    <span class="comment-author">👤 <?= e($comment['username']) ?></span>
                    <span class="comment-date"><?= date('d.m.Y H:i', strtotime($comment['created_at'])) ?></span>
                </div>
                <div class="comment-text"><?= e($comment['content']) ?></div>
            </div>
            <?php endforeach; ?>
            <?php if (!$comments): ?>
                <p style="color:var(--text-muted);font-size:0.9rem;">Пока нет комментариев.</p>
            <?php endif; ?>
            <?php if ($user): ?>
            <div class="comment-form mt-24">
                <?php if ($commentError): ?><div class="form-error"><?= e($commentError) ?></div><?php endif; ?>
                <?php if ($commentSuccess): ?><div class="form-success"><?= e($commentSuccess) ?></div><?php endif; ?>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="comment" value="1">
                    <div class="form-group">
                        <textarea name="content" class="form-control" placeholder="Напиши о миссии <?= e($mission['name']) ?>..." rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Отправить</button>
                </form>
            </div>
            <?php else: ?>
            <div class="comment-form mt-24" style="text-align:center;">
                <p style="color:var(--text-muted);font-size:0.875rem;"><a href="<?= BASE_URL ?>/auth/login.php">Войдите</a>, чтобы оставить комментарий</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
