</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-brand">
            <a href="<?= BASE_URL ?>/index.php" class="logo">
                <span class="logo-icon">🚀</span>
                <span class="logo-text">КосмоЭнциклопедия</span>
            </a>
            <p>Познавай Вселенную вместе с нами</p>
        </div>

        <div class="footer-links">
            <div class="footer-col">
                <h4>Разделы</h4>
                <a href="<?= BASE_URL ?>/planets/index.php">Планеты</a>
                <a href="<?= BASE_URL ?>/stars/index.php">Звёзды</a>
                <a href="<?= BASE_URL ?>/missions/index.php">Миссии</a>
                <a href="<?= BASE_URL ?>/facts/index.php">Факты</a>
            </div>
            <div class="footer-col">
                <h4>Интерактив</h4>
                <a href="<?= BASE_URL ?>/quiz/index.php">Викторина</a>
                <a href="<?= BASE_URL ?>/quiz/results.php">Рейтинг</a>
                <a href="<?= BASE_URL ?>/search.php">Поиск</a>
            </div>
            <div class="footer-col">
                <h4>Аккаунт</h4>
                <a href="<?= BASE_URL ?>/auth/login.php">Войти</a>
                <a href="<?= BASE_URL ?>/auth/register.php">Регистрация</a>
                <a href="<?= BASE_URL ?>/user/profile.php">Профиль</a>
                <a href="<?= BASE_URL ?>/user/favorites.php">Избранное</a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Энциклопедия космоса. Учебный проект.</p>
        </div>
    </div>
</footer>

<script src="<?= BASE_URL ?>/js/main.js"></script>
</body>
</html>
