<?php
require_once __DIR__ . '/auth.php';
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' — ' : '' ?>Энциклопедия космоса</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700;900&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<canvas id="stars-canvas"></canvas>

<header class="site-header">
    <div class="container header-inner">
        <a href="/index.php" class="logo">
            <span class="logo-icon">🚀</span>
            <span class="logo-text">КосмоЭнциклопедия</span>
        </a>

        <nav class="main-nav">
            <a href="/planets/index.php" class="nav-link">Планеты</a>
            <a href="/stars/index.php" class="nav-link">Звёзды</a>
            <a href="/missions/index.php" class="nav-link">Миссии</a>
            <a href="/facts/index.php" class="nav-link">Факты</a>
            <a href="/quiz/index.php" class="nav-link">Викторина</a>
        </nav>

        <div class="header-actions">
            <form action="/search.php" method="GET" class="search-form">
                <input type="text" name="q" placeholder="Поиск..." class="search-input" value="<?= isset($_GET['q']) ? e($_GET['q']) : '' ?>">
                <button type="submit" class="search-btn">🔍</button>
            </form>

            <?php if ($user): ?>
                <div class="user-menu">
                    <span class="user-name">👤 <?= e($user['username']) ?></span>
                    <div class="dropdown">
                        <a href="/user/profile.php">Профиль</a>
                        <a href="/user/favorites.php">Избранное ⭐</a>
                        <?php if (isAdmin()): ?>
                            <a href="/admin/index.php">⚙️ Админ-панель</a>
                        <?php endif; ?>
                        <a href="/auth/logout.php">Выйти</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="/auth/login.php" class="btn btn-outline">Войти</a>
                <a href="/auth/register.php" class="btn btn-primary">Регистрация</a>
            <?php endif; ?>
        </div>

        <button class="burger" id="burger">&#9776;</button>
    </div>
</header>

<main class="main-content">
