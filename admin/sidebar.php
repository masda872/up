<aside class="admin-sidebar">
    <div style="padding:0 20px 20px;">
        <div class="admin-sidebar-title">Контент</div>
        <a href="<?= BASE_URL ?>/admin/planets.php"  class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'planets')  ? 'active' : '' ?>">🪐 Планеты</a>
        <a href="<?= BASE_URL ?>/admin/stars.php"    class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'stars')    ? 'active' : '' ?>">⭐ Звёзды</a>
        <a href="<?= BASE_URL ?>/admin/missions.php" class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'missions') ? 'active' : '' ?>">🚀 Миссии</a>
        <a href="<?= BASE_URL ?>/admin/facts.php"    class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'facts')    ? 'active' : '' ?>">💡 Факты</a>
        <a href="<?= BASE_URL ?>/admin/quiz.php"     class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'quiz')     ? 'active' : '' ?>">🧠 Викторина</a>

        <div class="admin-sidebar-title" style="margin-top:24px;">Пользователи</div>
        <a href="<?= BASE_URL ?>/admin/users.php"    class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'users')    ? 'active' : '' ?>">👤 Пользователи</a>
        <a href="<?= BASE_URL ?>/admin/comments.php" class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'comments') ? 'active' : '' ?>">💬 Модерация</a>

        <div class="admin-sidebar-title" style="margin-top:24px;">Аналитика</div>
        <a href="<?= BASE_URL ?>/admin/stats.php"    class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'stats')    ? 'active' : '' ?>">📊 Статистика</a>
        <a href="<?= BASE_URL ?>/admin/index.php"    class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'index')    ? 'active' : '' ?>">🏠 Дашборд</a>

        <div class="admin-sidebar-title" style="margin-top:24px;">Навигация</div>
        <a href="<?= BASE_URL ?>/index.php"          class="admin-nav-link">← На сайт</a>
    </div>
</aside>
