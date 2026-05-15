<?php
require_once __DIR__ . '/auth.php';
$user = getCurrentUser();

// Определяем базовый URL автоматически
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
// Убираем имя файла, оставляем только папку
$base = rtrim(str_replace('\\', '/', $scriptDir), '/');
// Если файл в подпапке (planets/, admin/ и т.д.) — поднимаемся на уровень выше
$depth = substr_count(trim($base, '/'), '/');
if ($depth > 0) {
    $parts = explode('/', trim($base, '/'));
    array_pop($parts);
    $base = '/' . implode('/', $parts);
}
define('BASE_URL', $base);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' — ' : '' ?>Энциклопедия космоса</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700;900&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>

<canvas id="stars-canvas"></canvas>

<header class="site-header">
    <div class="container header-inner">
        <a href="<?= BASE_URL ?>/index.php" class="logo">
            <span class="logo-icon">🚀</span>
            <span class="logo-text">КосмоЭнциклопедия</span>
        </a>

        <nav class="main-nav">
            <a href="<?= BASE_URL ?>/planets/index.php" class="nav-link">Планеты</a>
            <a href="<?= BASE_URL ?>/stars/index.php" class="nav-link">Звёзды</a>
            <a href="<?= BASE_URL ?>/missions/index.php" class="nav-link">Миссии</a>
            <a href="<?= BASE_URL ?>/facts/index.php" class="nav-link">Факты</a>
            <a href="<?= BASE_URL ?>/quiz/index.php" class="nav-link">Викторина</a>
        </nav>

        <div class="header-actions">
            <form action="<?= BASE_URL ?>/search.php" method="GET" class="search-form">
                <input type="text" name="q" placeholder="Поиск..." class="search-input" value="<?= isset($_GET['q']) ? e($_GET['q']) : '' ?>">
                <button type="submit" class="search-btn">🔍</button>
            </form>

            <?php if ($user): ?>
                <div class="user-menu">
                    <span class="user-name">👤 <?= e($user['username']) ?></span>
                    <div class="dropdown">
                        <a href="<?= BASE_URL ?>/user/profile.php">Профиль</a>
                        <a href="<?= BASE_URL ?>/user/favorites.php">Избранное ⭐</a>
                        <?php if (isAdmin()): ?>
                            <a href="<?= BASE_URL ?>/admin/index.php">⚙️ Админ-панель</a>
                        <?php endif; ?>
                        <a href="<?= BASE_URL ?>/auth/logout.php">Выйти</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/auth/login.php" class="btn btn-outline">Войти</a>
                <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-primary">Регистрация</a>
            <?php endif; ?>
        </div>

        <button class="burger" id="burger">&#9776;</button>
    </div>
</header>

<main class="main-content">
