<aside class="admin-sidebar">
    <div style="padding:0 20px 20px;">
        <div class="admin-sidebar-title">Контент</div>
        <a href="/admin/planets.php"  class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'planets')  ? 'active' : '' ?>">🪐 Планеты</a>
        <a href="/admin/stars.php"    class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'stars')    ? 'active' : '' ?>">⭐ Звёзды</a>
        <a href="/admin/missions.php" class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'missions') ? 'active' : '' ?>">🚀 Миссии</a>
        <a href="/admin/facts.php"    class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'facts')    ? 'active' : '' ?>">💡 Факты</a>
        <a href="/admin/quiz.php"     class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'quiz')     ? 'active' : '' ?>">🧠 Викторина</a>

        <div class="admin-sidebar-title" style="margin-top:24px;">Пользователи</div>
        <a href="/admin/users.php"    class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'users')    ? 'active' : '' ?>">👤 Пользователи</a>
        <a href="/admin/comments.php" class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'comments') ? 'active' : '' ?>">💬 Модерация</a>

        <div class="admin-sidebar-title" style="margin-top:24px;">Аналитика</div>
        <a href="/admin/stats.php"    class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'stats')    ? 'active' : '' ?>">📊 Статистика</a>
        <a href="/admin/index.php"    class="admin-nav-link <?= str_contains($_SERVER['PHP_SELF'], 'index')    ? 'active' : '' ?>">🏠 Дашборд</a>

        <div class="admin-sidebar-title" style="margin-top:24px;">Навигация</div>
        <a href="/index.php"          class="admin-nav-link">← На сайт</a>
    </div>
</aside>
