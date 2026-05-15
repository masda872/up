<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$pageTitle = 'Регистрация';
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Неверный токен безопасности. Попробуйте снова.';
    } else {
        $username  = trim($_POST['username'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $password  = $_POST['password'] ?? '';
        $password2 = $_POST['password2'] ?? '';

        if (mb_strlen($username) < 3)  $errors[] = 'Имя пользователя должно содержать не менее 3 символов.';
        if (mb_strlen($username) > 50) $errors[] = 'Имя пользователя не должно превышать 50 символов.';
        if (!preg_match('/^[a-zA-Zа-яА-ЯёЁ0-9_]+$/u', $username)) $errors[] = 'Имя пользователя может содержать только буквы, цифры и _';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Введите корректный email.';
        if (mb_strlen($password) < 6)  $errors[] = 'Пароль должен содержать не менее 6 символов.';
        if ($password !== $password2)  $errors[] = 'Пароли не совпадают.';

        if (empty($errors)) {
            // Проверка уникальности
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            $existing = $stmt->fetch();

            if ($existing) {
                $errors[] = 'Пользователь с таким именем или email уже существует.';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
                $stmt->execute([$username, $email, $hash]);

                $userId = $pdo->lastInsertId();
                $_SESSION['user_id']  = $userId;
                $_SESSION['username'] = $username;
                $_SESSION['role']     = 'user';

                header('Location: ' . BASE_URL . '/index.php?welcome=1');
                exit;
            }
        }
    }
}

$csrfToken = generateCsrfToken();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-page">
    <div class="auth-box">
        <div style="text-align:center;margin-bottom:24px;font-size:2.5rem;">🚀</div>
        <h1 class="auth-title">Регистрация</h1>
        <p class="auth-subtitle">Создай аккаунт и начни исследовать Вселенную</p>

        <?php if ($errors): ?>
            <div class="form-error">
                <?php foreach ($errors as $err): ?>
                    <div>⚠ <?= e($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

            <div class="form-group">
                <label class="form-label" for="username">Имя пользователя</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    class="form-control"
                    placeholder="cosmonaut42"
                    value="<?= e($_POST['username'] ?? '') ?>"
                    required
                    autocomplete="username"
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="you@example.com"
                    value="<?= e($_POST['email'] ?? '') ?>"
                    required
                    autocomplete="email"
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Пароль</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Не менее 6 символов"
                    required
                    autocomplete="new-password"
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="password2">Повторите пароль</label>
                <input
                    type="password"
                    id="password2"
                    name="password2"
                    class="form-control"
                    placeholder="Повторите пароль"
                    required
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" class="btn btn-primary w-full" style="justify-content:center;padding:12px;">
                Создать аккаунт 🌌
            </button>
        </form>

        <p style="text-align:center;margin-top:20px;font-size:0.875rem;color:var(--text-muted);">
            Уже есть аккаунт?
            <a href="<?= BASE_URL ?>/auth/login.php" style="color:var(--accent-blue);">Войти</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
