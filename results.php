<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/quizzes.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/quiz_activity.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php', true, 302);
    exit;
}

$subject = isset($_POST['subject']) ? (string) $_POST['subject'] : '';
$answersIn = isset($_POST['answers']) && is_array($_POST['answers']) ? $_POST['answers'] : [];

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
$questions = $data['questions'];
$total = count($questions);
$correct = 0;
$details = [];

for ($i = 0; $i < $total; $i++) {
    $expected = $questions[$i]['correct'];
    $given = isset($answersIn[$i]) ? (int) $answersIn[$i] : -1;
    $ok = $given === $expected;
    if ($ok) {
        $correct++;
    }
    $details[] = [
        'question' => $questions[$i]['question'],
        'options' => $questions[$i]['options'],
        'correct' => $expected,
        'given' => $given,
        'ok' => $ok,
    ];
}

$percent = $total > 0 ? (int) round(100 * $correct / $total) : 0;

$timeRaw = isset($_POST['time_elapsed']) ? (int) $_POST['time_elapsed'] : 0;
$timeSeconds = max(0, min(86400, $timeRaw));

$u = auth_user();
if ($u !== null) {
    try {
        quiz_activity_record(
            $u['id'],
            $subject,
            $data['title'],
            $percent,
            $correct,
            $total,
            $timeSeconds
        );
    } catch (Throwable) {
        // avoid breaking results if logging fails
    }
}

$pageTitle = 'Results: ' . $data['title'];
$bodyClass = 'page-results subject-' . $meta['accent'];
require __DIR__ . '/header.php';
?>

<nav class="breadcrumb" aria-label="Breadcrumb">
    <ol class="breadcrumb__list">
        <li><a href="subjects.php">Subjects</a></li>
        <li><a href="subject.php?subject=<?= htmlspecialchars(urlencode($subject), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($meta['label'], ENT_QUOTES, 'UTF-8') ?></a></li>
        <li aria-current="page">Results</li>
    </ol>
</nav>

<section class="results-hero" aria-labelledby="results-title">
    <h1 id="results-title" class="results-hero__title">Quiz complete</h1>
    <p class="results-hero__quiz"><?= htmlspecialchars($data['title'], ENT_QUOTES, 'UTF-8') ?></p>
    <div class="score-ring" style="--score: <?= $percent ?>;">
        <div class="score-ring__inner">
            <span class="score-ring__value"><?= $percent ?>%</span>
            <span class="score-ring__sub"><?= $correct ?> / <?= $total ?> correct</span>
        </div>
    </div>
    <p class="results-hero__msg">
        <?php if ($percent >= 80): ?>
            Excellent work — strong grasp of this set.
        <?php elseif ($percent >= 50): ?>
            Good effort — review the missed items below.
        <?php else: ?>
            Keep practicing — use the review section to reinforce concepts.
        <?php endif; ?>
    </p>
</section>

<section class="section review-section" aria-labelledby="review-heading">
    <h2 id="review-heading" class="section__title">Review</h2>
    <ol class="review-list">
        <?php foreach ($details as $idx => $row): ?>
            <li class="review-item<?= $row['ok'] ? ' review-item--ok' : ' review-item--miss' ?>">
                <p class="review-item__q"><span class="review-item__n"><?= $idx + 1 ?>.</span> <?= htmlspecialchars($row['question'], ENT_QUOTES, 'UTF-8') ?></p>
                <p class="review-item__status">
                    <?php if ($row['ok']): ?>
                        <span class="badge badge--ok">Correct</span>
                    <?php else: ?>
                        <span class="badge badge--miss">Incorrect</span>
                    <?php endif; ?>
                </p>
                <?php if (!$row['ok']): ?>
                    <ul class="review-item__answers">
                        <li><span class="label">Your answer:</span>
                            <?php if ($row['given'] >= 0 && isset($row['options'][$row['given']])): ?>
                                <?= htmlspecialchars($row['options'][$row['given']], ENT_QUOTES, 'UTF-8') ?>
                            <?php else: ?>
                                <em>Not answered</em>
                            <?php endif; ?>
                        </li>
                        <li><span class="label">Correct answer:</span> <?= htmlspecialchars($row['options'][$row['correct']], ENT_QUOTES, 'UTF-8') ?></li>
                    </ul>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</section>

<p class="results-actions">
    <a class="btn btn--primary" href="quiz.php?subject=<?= htmlspecialchars(urlencode($subject), ENT_QUOTES, 'UTF-8') ?>">Retake quiz</a>
    <a class="btn btn--ghost" href="subject.php?subject=<?= htmlspecialchars(urlencode($subject), ENT_QUOTES, 'UTF-8') ?>">Back to <?= htmlspecialchars($meta['label'], ENT_QUOTES, 'UTF-8') ?></a>
    <a class="text-link" href="subjects.php">All subjects</a>
</p>

<?php
require __DIR__ . '/footer.php';
