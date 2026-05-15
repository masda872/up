<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Поиск';
$q = trim($_GET['q'] ?? '');
$results = ['planets' => [], 'stars' => [], 'missions' => [], 'facts' => []];
$total = 0;

if (mb_strlen($q) >= 2) {
    $like = '%' . $q . '%';

    $stmt = $pdo->prepare("SELECT id, name, description FROM planets WHERE name LIKE ? OR description LIKE ? LIMIT 5");
    $stmt->execute([$like, $like]);
    $results['planets'] = $stmt->fetchAll();

    $stmt = $pdo->prepare("SELECT id, name, description FROM stars WHERE name LIKE ? OR description LIKE ? LIMIT 5");
    $stmt->execute([$like, $like]);
    $results['stars'] = $stmt->fetchAll();

    $stmt = $pdo->prepare("SELECT id, name, description FROM missions WHERE name LIKE ? OR description LIKE ? OR country LIKE ? LIMIT 5");
    $stmt->execute([$like, $like, $like]);
    $results['missions'] = $stmt->fetchAll();

    $stmt = $pdo->prepare("SELECT id, title, content FROM facts WHERE title LIKE ? OR content LIKE ? LIMIT 5");
    $stmt->execute([$like, $like]);
    $results['facts'] = $stmt->fetchAll();

    $total = array_sum(array_map('count', $results));
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container" style="max-width:900px;">
        <h1 class="section-title">🔍 Поиск</h1>

        <form action="<?= BASE_URL ?>/search.php" method="GET" style="margin-bottom:32px;">
            <div style="display:flex;gap:12px;">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Поиск по планетам, звёздам, миссиям, фактам..."
                    value="<?= e($q) ?>"
                    autofocus
                    style="flex:1;"
                >
                <button type="submit" class="btn btn-primary">Найти</button>
            </div>
        </form>

        <?php if ($q && mb_strlen($q) < 2): ?>
            <div class="form-error">Введите не менее 2 символов для поиска.</div>
        <?php elseif ($q): ?>
            <p style="color:var(--text-muted);margin-bottom:32px;font-size:0.9rem;">
                По запросу «<strong style="color:var(--text-primary);"><?= e($q) ?></strong>» найдено
                <strong style="color:var(--accent-blue);"><?= $total ?></strong> результатов
            </p>

            <?php if ($total === 0): ?>
                <div style="text-align:center;padding:60px 0;">
                    <div style="font-size:4rem;margin-bottom:16px;">🔭</div>
                    <p style="color:var(--text-muted);">Ничего не найдено. Попробуй другой запрос.</p>
                </div>
            <?php endif; ?>

            <!-- Планеты -->
            <?php if ($results['planets']): ?>
            <div class="search-results-section">
                <div class="search-results-title">🪐 Планеты (<?= count($results['planets']) ?>)</div>
                <?php foreach ($results['planets'] as $item): ?>
                <a href="<?= BASE_URL ?>/planets/view.php?id=<?= $item['id'] ?>" class="search-result-item" style="text-decoration:none;">
                    <div style="font-size:2rem;flex-shrink:0;">🪐</div>
                    <div>
                        <div style="font-weight:600;color:var(--text-primary);margin-bottom:4px;"><?= e($item['name']) ?></div>
                        <div style="font-size:0.85rem;color:var(--text-secondary);overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;"><?= e($item['description']) ?></div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Звёзды -->
            <?php if ($results['stars']): ?>
            <div class="search-results-section">
                <div class="search-results-title">⭐ Звёзды (<?= count($results['stars']) ?>)</div>
                <?php foreach ($results['stars'] as $item): ?>
                <a href="<?= BASE_URL ?>/stars/view.php?id=<?= $item['id'] ?>" class="search-result-item" style="text-decoration:none;">
                    <div style="font-size:2rem;flex-shrink:0;">⭐</div>
                    <div>
                        <div style="font-weight:600;color:var(--text-primary);margin-bottom:4px;"><?= e($item['name']) ?></div>
                        <div style="font-size:0.85rem;color:var(--text-secondary);overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;"><?= e($item['description']) ?></div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Миссии -->
            <?php if ($results['missions']): ?>
            <div class="search-results-section">
                <div class="search-results-title">🚀 Миссии (<?= count($results['missions']) ?>)</div>
                <?php foreach ($results['missions'] as $item): ?>
                <a href="<?= BASE_URL ?>/missions/view.php?id=<?= $item['id'] ?>" class="search-result-item" style="text-decoration:none;">
                    <div style="font-size:2rem;flex-shrink:0;">🛸</div>
                    <div>
                        <div style="font-weight:600;color:var(--text-primary);margin-bottom:4px;"><?= e($item['name']) ?></div>
                        <div style="font-size:0.85rem;color:var(--text-secondary);overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;"><?= e($item['description']) ?></div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Факты -->
            <?php if ($results['facts']): ?>
            <div class="search-results-section">
                <div class="search-results-title">💡 Факты (<?= count($results['facts']) ?>)</div>
                <?php foreach ($results['facts'] as $item): ?>
                <a href="<?= BASE_URL ?>/facts/index.php" class="search-result-item" style="text-decoration:none;">
                    <div style="font-size:2rem;flex-shrink:0;">💡</div>
                    <div>
                        <div style="font-weight:600;color:var(--text-primary);margin-bottom:4px;"><?= e($item['title']) ?></div>
                        <div style="font-size:0.85rem;color:var(--text-secondary);overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;"><?= e($item['content']) ?></div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

        <?php else: ?>
            <div style="text-align:center;padding:60px 0;color:var(--text-muted);">
                <div style="font-size:4rem;margin-bottom:16px;">🌌</div>
                <p>Введи запрос, чтобы начать поиск</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
