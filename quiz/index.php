<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Викторина';
$user = getCurrentUser();

$questions = $pdo->query("SELECT * FROM quiz_questions ORDER BY RAND() LIMIT 10")->fetchAll();

// Сохранение результата
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_result'])) {
    $score    = (int)($_POST['score'] ?? 0);
    $total    = (int)($_POST['total'] ?? 0);
    $username = $user ? $user['username'] : trim($_POST['guest_name'] ?? 'Гость');
    $userId   = $user ? $user['id'] : null;

    if ($total > 0 && $score >= 0 && $score <= $total) {
        $stmt = $pdo->prepare("INSERT INTO quiz_results (user_id, username, score, total) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $username, $score, $total]);
    }
    header('Location: ' . BASE_URL . '/quiz/results.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">Главная</a>
            <span class="sep">›</span>
            <span class="current">Викторина</span>
        </div>

        <div class="quiz-container">
            <h1 class="section-title text-center">🧠 Викторина о космосе</h1>
            <p class="section-subtitle text-center">10 вопросов — проверь свои знания!</p>

            <!-- Прогресс -->
            <div class="quiz-progress">
                <div class="quiz-progress-bar" id="progress-bar" style="width:0%"></div>
            </div>

            <!-- Блок вопроса -->
            <div id="quiz-question-block">
                <div class="quiz-question-num" id="q-num">Вопрос 1 из <?= count($questions) ?></div>
                <div class="quiz-question-text" id="q-text">Загрузка...</div>

                <div class="quiz-options" id="quiz-options">
                    <div class="quiz-option" data-answer="a">
                        <span class="quiz-option-letter">A</span>
                        <span class="opt-text"></span>
                    </div>
                    <div class="quiz-option" data-answer="b">
                        <span class="quiz-option-letter">Б</span>
                        <span class="opt-text"></span>
                    </div>
                    <div class="quiz-option" data-answer="c">
                        <span class="quiz-option-letter">В</span>
                        <span class="opt-text"></span>
                    </div>
                    <div class="quiz-option" data-answer="d">
                        <span class="quiz-option-letter">Г</span>
                        <span class="opt-text"></span>
                    </div>
                </div>

                <div style="text-align:right;margin-top:24px;">
                    <button id="next-btn" class="btn btn-primary btn-lg" style="display:none;">
                        Следующий вопрос →
                    </button>
                </div>
            </div>

            <!-- Результат -->
            <div id="quiz-result-block" style="display:none;">
                <div class="quiz-result-box">
                    <div style="font-size:4rem;margin-bottom:16px;">🏆</div>
                    <div class="quiz-score"><span id="result-score">0</span></div>
                    <div class="quiz-score-label">из <span id="result-total">10</span> правильных ответов</div>

                    <form method="POST" action="" id="save-result-form">
                        <input type="hidden" name="save_result" value="1">
                        <input type="hidden" name="score" id="hidden-score" value="0">
                        <input type="hidden" name="total" id="hidden-total" value="10">
                        <?php if (!$user): ?>
                        <div class="form-group" style="max-width:300px;margin:0 auto 20px;">
                            <label class="form-label">Твоё имя для таблицы рекордов:</label>
                            <input type="text" name="guest_name" class="form-control" placeholder="Введи имя" maxlength="50">
                        </div>
                        <?php endif; ?>
                        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                            <button type="submit" class="btn btn-primary btn-lg">💾 Сохранить результат</button>
                            <a href="<?= BASE_URL ?>/quiz/index.php" class="btn btn-outline btn-lg">🔄 Сыграть снова</a>
                            <a href="<?= BASE_URL ?>/quiz/results.php" class="btn btn-outline btn-lg">🏆 Таблица рекордов</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Данные вопросов для JS -->
<script>
window.quizQuestions = <?= json_encode($questions, JSON_UNESCAPED_UNICODE) ?>;
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
