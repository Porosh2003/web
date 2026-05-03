<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/quizzes.php';

$subject = isset($_GET['subject']) ? (string) $_GET['subject'] : '';

if (!subject_exists($subject)) {
    header('Location: subjects.php', true, 302);
    exit;
}

$meta = SUBJECTS[$subject];
$pageTitle = $meta['label'];
$bodyClass = 'page-subject subject-' . $meta['accent'];
require __DIR__ . '/header.php';
?>

<nav class="breadcrumb" aria-label="Breadcrumb">
    <ol class="breadcrumb__list">
        <li><a href="subjects.php">Subjects</a></li>
        <li aria-current="page"><?= htmlspecialchars($meta['label'], ENT_QUOTES, 'UTF-8') ?></li>
    </ol>
</nav>

<section class="page-intro page-intro--accent-<?= htmlspecialchars($meta['accent'], ENT_QUOTES, 'UTF-8') ?>">
    <h1 class="page-intro__title"><?= htmlspecialchars($meta['label'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="page-intro__text"><?= htmlspecialchars($meta['description'], ENT_QUOTES, 'UTF-8') ?></p>
</section>

<section class="section section--subject-quiz" aria-labelledby="quiz-start-heading">
    <h2 id="quiz-start-heading" class="section__title">Quiz</h2>
    <?php $quizMins = max(1, intdiv((int) QUIZ_TIME_LIMIT_SECONDS, 60)); ?>
    <p class="section__desc">Five multiple-choice questions. A countdown timer (about <?= (int) $quizMins ?> minutes) runs while you take the quiz. Your score is shown at the end.</p>
    <p class="subject-quiz-cta">
        <a class="btn btn--primary" href="quiz.php?subject=<?= htmlspecialchars(urlencode($subject), ENT_QUOTES, 'UTF-8') ?>">Start quiz</a>
    </p>
    <p class="back-row">
        <a class="text-link" href="subjects.php">← All subjects</a>
    </p>
</section>

<?php
require __DIR__ . '/footer.php';
