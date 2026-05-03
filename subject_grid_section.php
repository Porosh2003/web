<?php
declare(strict_types=1);

/** @var string $subjectsHeadingId optional id for section heading */
$subjectsHeadingId = $subjectsHeadingId ?? 'subjects-heading';
?>
<section class="section" aria-labelledby="<?= htmlspecialchars($subjectsHeadingId, ENT_QUOTES, 'UTF-8') ?>">
    <div class="section__head">
        <h2 id="<?= htmlspecialchars($subjectsHeadingId, ENT_QUOTES, 'UTF-8') ?>" class="section__title">Subjects</h2>
        <p class="section__desc">Four subjects — each quiz has five questions.</p>
    </div>
    <ul class="subject-grid">
        <?php foreach (SUBJECTS as $slug => $meta): ?>
            <li>
                <a class="subject-card subject-card--<?= htmlspecialchars($meta['accent'], ENT_QUOTES, 'UTF-8') ?>" href="subject.php?subject=<?= htmlspecialchars(urlencode($slug), ENT_QUOTES, 'UTF-8') ?>">
                    <span class="subject-card__icon" aria-hidden="true"><?= htmlspecialchars($meta['icon'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="subject-card__label"><?= htmlspecialchars($meta['label'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="subject-card__hint"><?= htmlspecialchars($meta['description'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="subject-card__cta">View quizzes <span aria-hidden="true">→</span></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
