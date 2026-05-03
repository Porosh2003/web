<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';

/** @var string $pageTitle */
/** @var string $bodyClass */
$pageTitle = $pageTitle ?? APP_NAME;
$bodyClass = $bodyClass ?? '';
$currentUser = auth_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') ?>">
    <script>document.documentElement.classList.add('js');</script>
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header">
        <div class="site-header__inner">
            <a class="brand" href="index.php">
                <span class="brand__mark" aria-hidden="true">◆</span>
                <span class="brand__text"><?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></span>
            </a>
            <div class="header-nav">
                <nav class="nav-main" aria-label="Primary">
                    <?php
                    $navScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
                    ?>
                    <ul class="nav-main__list">
                        <li><a href="index.php"<?= $navScript === 'index.php' ? ' aria-current="page"' : '' ?>>Home</a></li>
                        <li><a href="subjects.php"<?= $navScript === 'subjects.php' ? ' aria-current="page"' : '' ?>>Subjects</a></li>
                    </ul>
                </nav>
                <div class="nav-auth" role="navigation" aria-label="Account">
                    <?php
                    $profileHref = $currentUser !== null
                        ? 'profile.php'
                        : 'login.php?next=' . rawurlencode('profile.php');
                    ?>
                    <?php if ($currentUser === null): ?>
                        <a class="btn btn--nav-ghost" href="login.php">Log in</a>
                        <a class="btn btn--nav-primary" href="register.php">Sign up</a>
                    <?php else: ?>
                        <a class="btn btn--nav-ghost" href="logout.php">🚪 Log out</a>
                    <?php endif; ?>
                    <a class="btn btn--nav-ghost nav-auth__profile" href="<?= htmlspecialchars($profileHref, ENT_QUOTES, 'UTF-8') ?>"<?= $navScript === 'profile.php' ? ' aria-current="page"' : '' ?>>👤 Profile</a>
                </div>
            </div>
        </div>
    </header>
    <main id="main" class="main-wrap">
