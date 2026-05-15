<?php
// Автоматически определяем базовый URL
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$parts = explode('/', trim($scriptName, '/'));

$rootDirs = ['planets', 'stars', 'missions', 'facts', 'quiz', 'auth', 'user', 'admin', 'ajax'];
$rootFiles = ['index.php', 'search.php'];

$baseParts = [];
foreach ($parts as $part) {
    if (in_array($part, $rootFiles) || in_array($part, $rootDirs) || $part === '') break;
    $baseParts[] = $part;
}

if (!defined('BASE_URL')) {
    define('BASE_URL', '/' . implode('/', $baseParts));
}
