<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$pageTitle = 'Управление викториной';

if (($_GET['action'] ?? '') === 'delete') {
    $pdo->prepare("DELETE FROM quiz_questions WHERE id = ?")->execute([(int)$_GET['id']]);
    header('Location: ' . BASE_URL . '/admin/quiz.php?msg=success:Вопрос+удалён.'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $q = trim($_POST['question']); $oa = trim($_POST['option_a']); $ob = trim($_POST['option_b']);
    $oc = trim($_POST['option_c']); $od = trim($_POST['option_d']); $ca = $_POST['correct_answer'];
    if ($q && $oa && $ob && $oc && $od && in_array($ca, ['a','b','c','d'])) {
        if ($id) {
            $pdo->prepare("UPDATE quiz_questions SET question=?,option_a=?,option_b=?,option_c=?,option_d=?,correct_answer=? WHERE id=?")
                ->execute([$q,$oa,$ob,$oc,$od,$ca,$id]);
            $msg = 'success:Вопрос обновлён.';
        } else {
            $pdo->prepare("INSERT INTO quiz_questions (question,option_a,option_b,option_c,option_d,correct_answer) VALUES (?,?,?,?,?,?)")
                ->execute([$q,$oa,$ob,$oc,$od,$ca]);
            $msg = 'success:Вопрос добавлен.';
        }
    } else { $msg = 'error:Заполните все поля.'; }
    header('Location: /admin/quiz.php?msg=' . urlencode($msg)); exit;
}

$editQ = null;
if (($_GET['action'] ?? '') === 'edit') {
    $stmt = $pdo->prepare("SELECT * FROM quiz_questions WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    $editQ = $stmt->fetch();
}

$msgParts = $_GET['msg'] ? explode(':', urldecode($_GET['msg']), 2) : [];
$questions = $pdo->query("SELECT * FROM quiz_questions ORDER BY id")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="admin-content">
        <h1 class="admin-page-title">🧠 Вопросы викторины</h1>
        <?php if ($msgParts): ?>
            <div class="<?= $msgParts[0]==='success'?'form-success':'form-error' ?>"><?= e($msgParts[1]??'') ?></div>
        <?php endif; ?>

        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:24px;margin-bottom:32px;">
            <h2 style="font-family:'Orbitron',sans-serif;font-size:1rem;margin-bottom:20px;color:var(--text-secondary);">
                <?= $editQ ? '✏️ Редактировать вопрос' : '➕ Добавить вопрос' ?>
            </h2>
            <form method="POST">
                <?php if ($editQ): ?><input type="hidden" name="id" value="<?= $editQ['id'] ?>"><?php endif; ?>
                <div class="form-group">
                    <label class="form-label">Вопрос *</label>
                    <textarea name="question" class="form-control" rows="2"><?= e($editQ['question']??'') ?></textarea>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <?php foreach (['a'=>'A','b'=>'Б','c'=>'В','d'=>'Г'] as $key=>$label): ?>
                    <div class="form-group">
                        <label class="form-label">Вариант <?= $label ?></label>
                        <input type="text" name="option_<?= $key ?>" class="form-control" required value="<?= e($editQ['option_'.$key]??'') ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="form-group">
                    <label class="form-label">Правильный ответ</label>
                    <select name="correct_answer" class="form-control">
                        <?php foreach (['a'=>'A','b'=>'Б','c'=>'В','d'=>'Г'] as $key=>$label): ?>
                        <option value="<?= $key ?>" <?= ($editQ['correct_answer']??'a')===$key?'selected':'' ?>>Вариант <?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn btn-primary"><?= $editQ?'Сохранить':'Добавить' ?></button>
                    <?php if ($editQ): ?><a href="<?= BASE_URL ?>/admin/quiz.php" class="btn btn-outline">Отмена</a><?php endif; ?>
                </div>
            </form>
        </div>

        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
            <table class="admin-table">
                <thead><tr><th>#</th><th>Вопрос</th><th>Правильный ответ</th><th>Действия</th></tr></thead>
                <tbody>
                    <?php foreach ($questions as $i => $q): ?>
                    <tr>
                        <td style="color:var(--text-muted);"><?= $i+1 ?></td>
                        <td style="color:var(--text-primary);"><?= e(mb_strimwidth($q['question'], 0, 70, '...')) ?></td>
                        <td>
                            <span class="badge badge-active">
                                <?= strtoupper($q['correct_answer']) ?>: <?= e($q['option_'.$q['correct_answer']]) ?>
                            </span>
                        </td>
                        <td><div class="admin-table-actions">
                            <a href="?action=edit&id=<?= $q['id'] ?>" class="btn btn-outline btn-sm">✏️</a>
                            <a href="?action=delete&id=<?= $q['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить?')">🗑️</a>
                        </div></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
