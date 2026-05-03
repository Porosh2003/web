<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/quizzes.php';

$pageTitle = 'Subjects';
$bodyClass = 'page-subjects';
require __DIR__ . '/header.php';
?>

<header class="page-hero page-hero--compact">
    <p class="eyebrow">Choose your area</p>
    <h1 class="page-hero__title">Browse subjects</h1>
    <p class="page-hero__lead">Pick a subject, then take its five-question quiz.</p>
</header>

<?php require __DIR__ . '/subject_grid_section.php'; ?>

<p class="back-row">
    <a class="text-link" href="index.php">← Back to home</a>
</p>

<?php
require __DIR__ . '/footer.php';
