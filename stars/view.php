<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: ' . BASE_URL . '/stars/index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM stars WHERE id = ?");
$stmt->execute([$id]);
$star = $stmt->fetch();
if (!$star) { header('Location: ' . BASE_URL . '/stars/index.php'); exit; }

incrementViews($pdo, 'stars', $id);

$pageTitle = $star['name'];
$user = getCurrentUser();
$liked     = $user ? isLiked($pdo, $user['id'], 'star', $id) : false;
$favorited = $user ? isFavorite($pdo, $user['id'], 'star', $id) : false;
$likesCount = getLikesCount($pdo, 'star', $id);
$comments  = getApprovedComments($pdo, 'star', $id);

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
            $stmt2 = $pdo->prepare("INSERT INTO comments (user_id, object_type, object_id, content, is_approved) VALUES (?, 'star', ?, ?, 0)");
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
            <a href="<?= BASE_URL ?>/stars/index.php">Звёзды</a>
            <span class="sep">›</span>
            <span class="current"><?= e($star['name']) ?></span>
        </div>

        <div class="object-hero-inner">
            <div class="object-image">
                <div class="object-image-placeholder">⭐</div>
            </div>
            <div>
                <p style="font-size:0.8rem;color:var(--accent-blue);font-family:'Orbitron',sans-serif;letter-spacing:1px;margin-bottom:8px;"><?= e($star['type']) ?></p>
                <h1 class="object-title"><?= e($star['name']) ?></h1>
                <p class="object-desc"><?= e($star['description']) ?></p>

                <div class="object-params">
                    <div class="param-card">
                        <div class="param-value"><?= e($star['mass']) ?></div>
                        <div class="param-label">Масса</div>
                    </div>
                    <div class="param-card">
                        <div class="param-value"><?= $star['distance'] == 0 ? 'Наше' : number_format($star['distance'], 2) ?></div>
                        <div class="param-label">Св. лет от Земли</div>
                    </div>
                    <div class="param-card">
                        <div class="param-value"><?= $star['views'] ?></div>
                        <div class="param-label">Просмотров</div>
                    </div>
                </div>

                <div class="object-actions">
                    <button
                        class="btn btn-outline <?= $liked ? 'liked' : '' ?>"
                        onclick="toggleLike('star', <?= $id ?>, this)"
                        style="<?= $liked ? 'color:var(--accent-pink);border-color:var(--accent-pink)' : '' ?>"
                    >
                        <?= $liked ? '❤️' : '🤍' ?> <span class="like-count"><?= $likesCount ?></span> лайков
                    </button>
                    <button
                        class="btn btn-outline <?= $favorited ? 'favorited' : '' ?>"
                        onclick="toggleFavorite('star', <?= $id ?>, this)"
                        style="<?= $favorited ? 'color:gold;border-color:gold' : '' ?>"
                    >
                        <?= $favorited ? '⭐ В избранном' : '☆ В избранное' ?>
                    </button>
                    <a href="<?= BASE_URL ?>/stars/index.php" class="btn btn-outline">← Все звёзды</a>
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
                        <textarea name="content" class="form-control" placeholder="Напиши о звезде <?= e($star['name']) ?>..." rows="3"></textarea>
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
