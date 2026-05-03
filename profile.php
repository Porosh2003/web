<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/user_store.php';
require_once __DIR__ . '/quiz_activity.php';

$u = auth_user();
if ($u === null) {
    header('Location: login.php?next=' . rawurlencode('profile.php'), true, 302);
    exit;
}

$account = user_store_find_by_id($u['id']);
if ($account === null) {
    header('Location: logout.php', true, 302);
    exit;
}

$attempts = quiz_activity_list_for_user($u['id'], 50);
$totalAttempts = count($attempts);
$avgScore = 0;
if ($totalAttempts > 0) {
    $sum = 0;
    foreach ($attempts as $a) {
        $sum += $a['score_percent'];
    }
    $avgScore = (int) round($sum / $totalAttempts);
}

$displayName = $account['display_name'] !== null && $account['display_name'] !== ''
    ? $account['display_name']
    : $account['email'];

$greetName = $displayName;
if (str_contains($greetName, ' ')) {
    $greetName = explode(' ', trim($greetName))[0];
} elseif (str_contains($greetName, '@')) {
    $greetName = explode('@', $greetName)[0];
}

$navInitial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($displayName, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($displayName, 0, 1));

$profilePhoneDisplay = '+8801861213123';
$profilePhoneTel = '+8801861213123';
$profileWaDisplay = '+8801861213123';
$profileWaMe = '8801861213123';

$pageTitle = 'Profile';
$bodyClass = 'page-profile';
require __DIR__ . '/header.php';

function format_attempt_when(string $mysqlDt): string
{
    $t = strtotime($mysqlDt);
    if ($t === false) {
        return $mysqlDt;
    }

    return date('M j, Y \a\t g:i A', $t);
}

function format_duration(int $sec): string
{
    $sec = max(0, $sec);
    if ($sec < 60) {
        return $sec . 's';
    }
    $m = intdiv($sec, 60);
    $s = $sec % 60;

    return $m . 'm ' . $s . 's';
}

function profile_score_row_class(int $pct): string
{
    if ($pct >= 80) {
        return 'profile-activity-row--high';
    }
    if ($pct >= 50) {
        return 'profile-activity-row--mid';
    }

    return 'profile-activity-row--low';
}
?>

<nav class="breadcrumb" aria-label="Breadcrumb">
    <ol class="breadcrumb__list">
        <li><a href="index.php">Home</a></li>
        <li aria-current="page">Profile</li>
    </ol>
</nav>

<div class="profile-page-bg">
    <div class="profile-layout">
        <header class="profile-hero" aria-labelledby="profile-title">
            <div class="profile-hero__glow" aria-hidden="true"></div>
            <div class="profile-hero__inner">
                <div class="profile-hero__intro">
                    <p class="profile-hero__eyebrow">Your account</p>
                    <h1 id="profile-title" class="profile-hero__title">Hello, <span class="profile-hero__name"><?= htmlspecialchars($greetName, ENT_QUOTES, 'UTF-8') ?></span></h1>
                    <p class="profile-hero__lede">Track your progress, review past quizzes, and keep learning.</p>
                </div>
                <div class="profile-hero__avatar-wrap">
                    <div class="profile-hero__avatar" aria-hidden="true"><?= htmlspecialchars($navInitial, ENT_QUOTES, 'UTF-8') ?></div>
                </div>
            </div>
        </header>

        <section class="profile-block profile-block--contact" aria-labelledby="profile-contact-heading">
            <h2 id="profile-contact-heading" class="profile-block__title">Contact &amp; profile</h2>
            <p class="profile-block__lead">Your name, email, and ways to reach you — all in one place.</p>
            <div class="profile-contact-panel">
                <ul class="profile-contact-list">
                    <li class="profile-contact-item">
                        <span class="profile-icon-badge profile-icon-badge--user" aria-hidden="true"><span class="profile-icon-badge__inner">👤</span></span>
                        <div class="profile-contact-item__body">
                            <span class="profile-contact-item__label">Display name</span>
                            <span class="profile-contact-item__value"><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    </li>
                    <li class="profile-contact-item">
                        <span class="profile-icon-badge profile-icon-badge--mail" aria-hidden="true"><span class="profile-icon-badge__inner">✉️</span></span>
                        <div class="profile-contact-item__body">
                            <span class="profile-contact-item__label">Email</span>
                            <a class="profile-contact-item__link profile-contact-item__link--mono" href="mailto:<?= htmlspecialchars($account['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($account['email'], ENT_QUOTES, 'UTF-8') ?></a>
                        </div>
                    </li>
                    <li class="profile-contact-item">
                        <span class="profile-icon-badge profile-icon-badge--date" aria-hidden="true"><span class="profile-icon-badge__inner">📅</span></span>
                        <div class="profile-contact-item__body">
                            <span class="profile-contact-item__label">Member since</span>
                            <span class="profile-contact-item__value"><?= htmlspecialchars(format_attempt_when($account['created_at']), ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    </li>
                    <li class="profile-contact-item">
                        <span class="profile-icon-badge profile-icon-badge--phone" aria-hidden="true"><span class="profile-icon-badge__inner">📞</span></span>
                        <div class="profile-contact-item__body">
                            <span class="profile-contact-item__label">Phone</span>
                            <a class="profile-contact-item__link" href="tel:<?= htmlspecialchars($profilePhoneTel, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($profilePhoneDisplay, ENT_QUOTES, 'UTF-8') ?></a>
                        </div>
                    </li>
                    <li class="profile-contact-item">
                        <span class="profile-icon-badge profile-icon-badge--wa" aria-hidden="true"><span class="profile-icon-badge__inner">💬</span></span>
                        <div class="profile-contact-item__body">
                            <span class="profile-contact-item__label">WhatsApp</span>
                            <a class="profile-contact-item__link" href="https://wa.me/<?= htmlspecialchars($profileWaMe, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($profileWaDisplay, ENT_QUOTES, 'UTF-8') ?></a>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

        <section class="profile-block profile-metrics" aria-labelledby="stats-heading">
            <div class="profile-metrics__head">
                <h2 id="stats-heading" class="profile-metrics__title"><span class="profile-section-emoji" aria-hidden="true">📊</span> Quiz insights</h2>
                <p class="profile-metrics__desc">How you’ve been doing on quizzes completed while signed in.</p>
            </div>
            <div class="profile-metrics__grid">
                <div class="profile-metric profile-metric--attempts">
                    <div class="profile-metric__ring" aria-hidden="true"></div>
                    <div class="profile-metric__body">
                        <span class="profile-metric__value"><?= (int) $totalAttempts ?></span>
                        <span class="profile-metric__label"><span class="profile-metric__emoji" aria-hidden="true">📚</span> Quizzes completed</span>
                    </div>
                </div>
                <div class="profile-metric profile-metric--average">
                    <div class="profile-metric__chart" style="--avg: <?= $totalAttempts > 0 ? (int) $avgScore : 0 ?>;" aria-hidden="true">
                        <div class="profile-metric__chart-inner">
                            <?php if ($totalAttempts > 0): ?>
                                <span class="profile-metric__chart-value"><?= (int) $avgScore ?>%</span>
                            <?php else: ?>
                                <span class="profile-metric__chart-placeholder">—</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="profile-metric__body">
                        <span class="profile-metric__value profile-metric__value--secondary"><?= $totalAttempts > 0 ? (int) $avgScore . '%' : '—' ?></span>
                        <span class="profile-metric__label"><span class="profile-metric__emoji" aria-hidden="true">🎯</span> Average score</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="profile-block profile-activity" aria-labelledby="history-heading">
            <div class="profile-activity__head">
                <h2 id="history-heading" class="profile-activity__title"><span class="profile-section-emoji" aria-hidden="true">📝</span> Recent activity</h2>
                <p class="profile-activity__desc">Latest attempts — scan scores at a glance with color cues and badges.</p>
            </div>
            <?php if ($attempts === []): ?>
                <div class="profile-empty card-surface">
                    <p class="profile-empty__title">No quizzes yet</p>
                    <p class="profile-empty__text">Your finished quizzes will show up here with scores and times.</p>
                    <a class="btn btn--primary profile-empty__cta" href="subjects.php">Explore subjects</a>
                </div>
            <?php else: ?>
                <div class="profile-table-shell">
                    <table class="profile-activity-table">
                        <thead>
                            <tr>
                                <th scope="col"><span class="profile-th-emoji" aria-hidden="true">⏰</span> Date &amp; time</th>
                                <th scope="col"><span class="profile-th-emoji" aria-hidden="true">📚</span> Quiz &amp; subject</th>
                                <th scope="col"><span class="profile-th-emoji" aria-hidden="true">✅</span> Score</th>
                                <th scope="col"><span class="profile-th-emoji" aria-hidden="true">⏱️</span> Time taken</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attempts as $a): ?>
                                <?php
                                $subLabel = isset(SUBJECTS[$a['subject']])
                                    ? SUBJECTS[$a['subject']]['label']
                                    : $a['subject'];
                                $rowClass = profile_score_row_class((int) $a['score_percent']);
                                $badgeClass = $rowClass === 'profile-activity-row--high'
                                    ? 'profile-score-badge--high'
                                    : ($rowClass === 'profile-activity-row--mid' ? 'profile-score-badge--mid' : 'profile-score-badge--low');
                                $pct = (int) $a['score_percent'];
                                $corr = (int) $a['correct_count'];
                                $tot = (int) $a['total_count'];
                                $allCorrect = $tot > 0 && $corr === $tot;
                                $show100 = $pct >= 100;
                                ?>
                                <tr class="profile-activity-row <?= $rowClass ?>">
                                    <td class="profile-activity-table__when"><?= htmlspecialchars(format_attempt_when($a['created_at']), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="profile-activity-table__quiz-cell">
                                        <span class="profile-activity-table__quiz"><?= htmlspecialchars($a['quiz_title'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="profile-activity-table__sub"><?= htmlspecialchars($subLabel, ENT_QUOTES, 'UTF-8') ?></span>
                                    </td>
                                    <td class="profile-activity-table__score-cell">
                                        <div class="profile-score-stack">
                                            <span class="profile-score-badge <?= $badgeClass ?> profile-score-badge--large">
                                                <?= $pct ?>%<?= $show100 ? ' ✅' : '' ?>
                                            </span>
                                            <span class="profile-score-fraction <?= $allCorrect ? 'profile-score-fraction--perfect' : '' ?>">
                                                <?= $corr ?>/<?= $tot ?><?= $allCorrect ? ' 🏆' : '' ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="profile-activity-table__time"><?= htmlspecialchars(format_duration($a['time_seconds']), ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <p class="profile-back">
            <a class="text-link" href="index.php">← Back to home</a>
        </p>
    </div>
</div>

<?php
require __DIR__ . '/footer.php';
