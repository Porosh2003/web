<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function quiz_activity_record(
    int $userId,
    string $subject,
    string $quizTitle,
    int $percent,
    int $correct,
    int $total,
    int $timeSeconds
): void {
    $subject = substr($subject, 0, 64);
    $quizTitle = substr($quizTitle, 0, 255);
    $percent = max(0, min(100, $percent));
    $correct = max(0, min(255, $correct));
    $total = max(0, min(255, $total));
    $timeSeconds = max(0, min(86400, $timeSeconds));

    $stmt = db()->prepare(
        'INSERT INTO quiz_attempts (user_id, subject, quiz_title, score_percent, correct_count, total_count, time_seconds)
         VALUES (:uid, :sub, :title, :pct, :corr, :tot, :tsec)'
    );
    $stmt->execute([
        ':uid' => $userId,
        ':sub' => $subject,
        ':title' => $quizTitle,
        ':pct' => $percent,
        ':corr' => $correct,
        ':tot' => $total,
        ':tsec' => $timeSeconds,
    ]);
}

/**
 * @return list<array{id: int, subject: string, quiz_title: string, score_percent: int, correct_count: int, total_count: int, time_seconds: int, created_at: string}>
 */
function quiz_activity_list_for_user(int $userId, int $limit = 40): array
{
    $limit = max(1, min(100, $limit));
    $stmt = db()->prepare(
        'SELECT id, subject, quiz_title, score_percent, correct_count, total_count, time_seconds, created_at
         FROM quiz_attempts WHERE user_id = :uid ORDER BY id DESC LIMIT ' . (int) $limit
    );
    $stmt->execute([':uid' => $userId]);
    $rows = $stmt->fetchAll();
    if (!is_array($rows)) {
        return [];
    }

    $out = [];
    foreach ($rows as $row) {
        $out[] = [
            'id' => (int) $row['id'],
            'subject' => (string) $row['subject'],
            'quiz_title' => (string) $row['quiz_title'],
            'score_percent' => (int) $row['score_percent'],
            'correct_count' => (int) $row['correct_count'],
            'total_count' => (int) $row['total_count'],
            'time_seconds' => (int) $row['time_seconds'],
            'created_at' => (string) $row['created_at'],
        ];
    }

    return $out;
}
