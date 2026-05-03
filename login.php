<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';

if (auth_user() !== null) {
    header('Location: index.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf'] ?? null)) {
        $error = 'Your session expired. Please try again.';
    } else {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $result = auth_attempt_login($email, $password);
        if ($result['ok']) {
            auth_login_user(
                $result['user']['id'],
                $result['user']['email'],
                $result['user']['display_name']
            );
            $next = $_GET['next'] ?? '';
            if (is_string($next) && str_starts_with($next, '/') && !str_starts_with($next, '//')) {
                header('Location: ' . $next, true, 302);
            } elseif (is_string($next) && preg_match('/^[A-Za-z0-9_-]+\.php(?:\?[^#]*)?$/', $next) === 1) {
                header('Location: ' . $next, true, 302);
            } else {
                header('Location: index.php', true, 302);
            }
            exit;
        }
        $error = $result['error'];
    }
}

$pageTitle = 'Log in';
$bodyClass = 'page-auth';
require __DIR__ . '/header.php';
?>

<section class="auth-panel">
    <div class="auth-card">
        <h1 class="auth-card__title">Log in</h1>
        <p class="auth-card__lead">Welcome back. Sign in to track your progress on <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?>.</p>

        <?php if ($error !== ''): ?>
            <p class="alert alert--error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form class="auth-form" method="post" action="login.php" autocomplete="on" novalidate>
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" autocomplete="email">
            </div>
            <div class="form-field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn--primary btn--block">Log in</button>
        </form>

        <p class="auth-card__footer">No account yet? <a href="register.php">Sign up</a></p>
    </div>
</section>

<?php
require __DIR__ . '/footer.php';
