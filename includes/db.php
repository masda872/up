<?php
require_once __DIR__ . '/config.php';

define('DB_HOST', 'sql206.infinityfree.com');
define('DB_PORT', '3306');
define('DB_NAME', 'space_encyclopedia');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

try {
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    // Принудительно устанавливаем кодировку UTF-8
    $pdo->exec("SET NAMES 'utf8mb4'");
    $pdo->exec("SET CHARACTER SET utf8mb4");
    $pdo->exec("SET character_set_connection=utf8mb4");
} catch (PDOException $e) {
    die('<div style="color:red;padding:20px;font-family:monospace;">Ошибка подключения к базе данных: ' . $e->getMessage() . '</div>');
}
