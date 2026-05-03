<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/quizzes.php';

$subject = isset($_GET['subject']) ? (string) $_GET['subject'] : '';

if (!subject_exists($subject)) {
    header('Location: subjects.php', true, 302);
    exit;
}

$data = get_quiz_for_subject($subject);
if ($data === null) {
    header('Location: subject.php?subject=' . rawurlencode($subject), true, 302);
    exit;
}

$meta = SUBJECTS[$subject];
$pageTitle = $data['title'] . ' quiz';
$bodyClass = 'page-quiz subject-' . $meta['accent'];
$extraScripts = ['quiz.js'];
require __DIR__ . '/header.php';
?>

<nav class="breadcrumb" aria-label="Breadcrumb">
    <ol class="breadcrumb__list">
        <li><a href="subjects.php">Subjects</a></li>
        <li><a href="subject.php?subject=<?= htmlspecialchars(urlencode($subject), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($meta['label'], ENT_QUOTES, 'UTF-8') ?></a></li>
        <li aria-current="page">Quiz</li>
    </ol>
</nav>

<div class="quiz-shell" data-quiz-shell data-quiz-time-limit="<?= (int) QUIZ_TIME_LIMIT_SECONDS ?>">
    <header class="quiz-head">
        <div class="quiz-head__titles">
            <p class="eyebrow"><?= htmlspecialchars($meta['label'], ENT_QUOTES, 'UTF-8') ?></p>
            <h1 class="quiz-head__title"><?= htmlspecialchars($data['title'], ENT_QUOTES, 'UTF-8') ?></h1>
        </div>
        <div class="quiz-head__meta">
            <div class="quiz-timer" role="timer" aria-live="polite" aria-atomic="true">
                <span class="quiz-timer__label">Time left</span>
                <span class="quiz-timer__value" data-quiz-timer-remain>—</span>
                <div class="quiz-timer__track" aria-hidden="true">
                    <span class="quiz-timer__fill" data-quiz-timer-bar style="width:100%"></span>
                </div>
            </div>
            <div class="quiz-progress" role="status" aria-live="polite">
                <span class="quiz-progress__label">Progress</span>
                <div class="quiz-progress__bar" aria-hidden="true"><span class="quiz-progress__fill" data-progress-fill style="width:0%"></span></div>
                <span class="quiz-progress__text"><span data-progress-current>1</span> / <?= count($data['questions']) ?></span>
            </div>
        </div>
    </header>

    <form class="quiz-form" method="post" action="results.php" data-quiz-form novalidate>
        <input type="hidden" name="subject" value="<?= htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="time_elapsed" value="0" data-quiz-time-elapsed>

        <?php foreach ($data['questions'] as $index => $q): ?>
            <fieldset class="quiz-step<?= $index === 0 ? ' is-active' : '' ?>" data-quiz-step="<?= (int) $index ?>">
                <legend class="quiz-step__legend">Question <?= $index + 1 ?> of <?= count($data['questions']) ?></legend>
                <p class="quiz-question"><?= htmlspecialchars($q['question'], ENT_QUOTES, 'UTF-8') ?></p>
                <div class="quiz-options" role="radiogroup" aria-labelledby="q-<?= (int) $index ?>-label">
                    <p id="q-<?= (int) $index ?>-label" class="visually-hidden">Choose one answer.</p>
                    <?php foreach ($q['options'] as $optIndex => $label): ?>
                        <label class="quiz-option">
                            <input type="radio" name="answers[<?= (int) $index ?>]" value="<?= (int) $optIndex ?>" required>
                            <span class="quiz-option__text"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="quiz-nav">
                    <?php if ($index > 0): ?>
                        <button type="button" class="btn btn--ghost" data-quiz-prev>Back</button>
                    <?php else: ?>
                        <span></span>
                    <?php endif; ?>
                    <?php if ($index < count($data['questions']) - 1): ?>
                        <button type="button" class="btn btn--primary" data-quiz-next>Next</button>
                    <?php else: ?>
                        <button type="submit" class="btn btn--primary">Submit answers</button>
                    <?php endif; ?>
                </div>
            </fieldset>
        <?php endforeach; ?>
    </form>
</div>

<p class="back-row quiz-back">
    <a class="text-link" href="subject.php?subject=<?= htmlspecialchars(urlencode($subject), ENT_QUOTES, 'UTF-8') ?>">← Back to <?= htmlspecialchars($meta['label'], ENT_QUOTES, 'UTF-8') ?></a>
</p>

<?php
require __DIR__ . '/footer.php';
