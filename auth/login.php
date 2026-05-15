<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$pageTitle = 'Вход';
$errors = [];
$redirect = $_GET['redirect'] ?? '/index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Неверный токен безопасности.';
    } else {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email))    $errors[] = 'Введите email.';
        if (empty($password)) $errors[] = 'Введите пароль.';

        if (empty($errors)) {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password'])) {
                $errors[] = 'Неверный email или пароль.';
            } elseif ($user['is_blocked']) {
                $errors[] = 'Ваш аккаунт заблокирован. Обратитесь к администратору.';
            } else {
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role']     = $user['role'];

                // Защита от open redirect
                if (!str_starts_with($redirect, '/') || str_starts_with($redirect, '//')) {
                    $redirect = '/index.php';
                }
                header('Location: ' . $redirect);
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
        <div style="text-align:center;margin-bottom:24px;font-size:2.5rem;">🌌</div>
        <h1 class="auth-title">Вход</h1>
        <p class="auth-subtitle">Войди в свой аккаунт и продолжи исследование</p>

        <?php if (isset($_GET['welcome'])): ?>
            <div class="form-success">🎉 Добро пожаловать! Аккаунт успешно создан.</div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="form-error">
                <?php foreach ($errors as $err): ?>
                    <div>⚠ <?= e($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <input type="hidden" name="redirect" value="<?= e($redirect) ?>">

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
                    placeholder="Ваш пароль"
                    required
                    autocomplete="current-password"
                >
            </div>

            <button type="submit" class="btn btn-primary w-full" style="justify-content:center;padding:12px;">
                Войти 🚀
            </button>
        </form>

        <div style="margin-top:20px;text-align:center;">
            <p style="font-size:0.8rem;color:var(--text-muted);margin-bottom:8px;">Тестовые аккаунты:</p>
            <p style="font-size:0.78rem;color:var(--text-muted);">
                👤 user@space.ru / password<br>
                ⚙️ admin@space.ru / password
            </p>
        </div>

        <p style="text-align:center;margin-top:20px;font-size:0.875rem;color:var(--text-muted);">
            Нет аккаунта?
            <a href="<?= BASE_URL ?>/auth/register.php" style="color:var(--accent-blue);">Зарегистрироваться</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
