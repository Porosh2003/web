<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';

if (auth_user() !== null) {
    header('Location: index.php');
    exit;
}

$error = '';
$email = '';
$displayName = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf'] ?? null)) {
        $error = 'Your session expired. Please try again.';
    } else {
        $email = trim((string) ($_POST['email'] ?? ''));
        $displayName = trim((string) ($_POST['display_name'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $password2 = (string) ($_POST['password_confirm'] ?? '');

        $result = auth_register($email, $password, $password2, $displayName);
        if ($result['ok']) {
            $sessionName = $displayName !== '' ? $displayName : $email;
            auth_login_user($result['id'], $email, $sessionName);
            header('Location: index.php', true, 302);
            exit;
        }
        $error = $result['error'];
    }
}

$pageTitle = 'Sign up';
$bodyClass = 'page-auth';
require __DIR__ . '/header.php';
?>

<section class="auth-panel">
    <div class="auth-card">
        <h1 class="auth-card__title">Create an account</h1>
        <p class="auth-card__lead">Save your profile securely. Passwords are stored hashed — we never keep plain text.</p>

        <?php if ($error !== ''): ?>
            <p class="alert alert--error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form class="auth-form" method="post" action="register.php" autocomplete="on" novalidate>
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-field">
                <label for="display_name">Display name <span class="optional">(optional)</span></label>
                <input type="text" id="display_name" name="display_name" maxlength="80" value="<?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?>" autocomplete="nickname">
            </div>
            <div class="form-field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" autocomplete="email">
            </div>
            <div class="form-field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password" aria-describedby="pw-hint">
                <p id="pw-hint" class="field-hint">At least 8 characters.</p>
            </div>
            <div class="form-field">
                <label for="password_confirm">Confirm password</label>
                <input type="password" id="password_confirm" name="password_confirm" required minlength="8" autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn--primary btn--block">Sign up</button>
        </form>

        <p class="auth-card__footer">Already have an account? <a href="login.php">Log in</a></p>
    </div>
</section>

<?php
require __DIR__ . '/footer.php';
