<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function db_mysql_available(): bool
{
    return extension_loaded('pdo_mysql')
        && class_exists(PDO::class)
        && in_array('mysql', PDO::getAvailableDrivers(), true);
}

/**
 * Shared PDO connection (MySQL/MariaDB).
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if (!db_mysql_available()) {
        throw new RuntimeException('PDO MySQL is not available. Enable pdo_mysql in php.ini.');
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_NAME,
        DB_CHARSET
    );

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}

/**
 * Ensure the users table exists (same structure as schema.sql).
 */
function db_init(): void
{
    db()->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    display_name VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY users_email_unique (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);

    db()->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS quiz_attempts (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    subject VARCHAR(64) NOT NULL,
    quiz_title VARCHAR(255) NOT NULL,
    score_percent TINYINT UNSIGNED NOT NULL,
    correct_count TINYINT UNSIGNED NOT NULL,
    total_count TINYINT UNSIGNED NOT NULL,
    time_seconds INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY quiz_attempts_user_created (user_id, created_at),
    CONSTRAINT quiz_attempts_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);
}
