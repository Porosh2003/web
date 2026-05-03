<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

/**
 * Ensure MySQL schema is ready.
 */
function user_store_init(): void
{
    db_init();
}

/**
 * @return array{id: int, email: string, password_hash: string, display_name: ?string}|null
 */
function user_store_find_by_email(string $email): ?array
{
    $email = trim($email);
    if ($email === '') {
        return null;
    }

    $stmt = db()->prepare('SELECT id, email, password_hash, display_name FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $row = $stmt->fetch();
    if ($row === false) {
        return null;
    }

    return [
        'id' => (int) $row['id'],
        'email' => (string) $row['email'],
        'password_hash' => (string) $row['password_hash'],
        'display_name' => $row['display_name'] !== null && $row['display_name'] !== ''
            ? (string) $row['display_name']
            : null,
    ];
}

/**
 * @return array{id: int, email: string, display_name: ?string, created_at: string}|null
 */
function user_store_find_by_id(int $id): ?array
{
    if ($id <= 0) {
        return null;
    }

    $stmt = db()->prepare(
        'SELECT id, email, display_name, created_at FROM users WHERE id = :id LIMIT 1'
    );
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if ($row === false) {
        return null;
    }

    return [
        'id' => (int) $row['id'],
        'email' => (string) $row['email'],
        'display_name' => $row['display_name'] !== null && $row['display_name'] !== ''
            ? (string) $row['display_name']
            : null,
        'created_at' => (string) $row['created_at'],
    ];
}

/**
 * @return array{ok: true, id: int}|array{ok: false, error: string}
 */
function user_store_register(string $email, string $passwordHash, ?string $displayName): array
{
    $pdo = db();
    $stmt = $pdo->prepare(
        'INSERT INTO users (email, password_hash, display_name) VALUES (:email, :hash, :name)'
    );

    try {
        $stmt->execute([
            ':email' => $email,
            ':hash' => $passwordHash,
            ':name' => $displayName,
        ]);
    } catch (PDOException $e) {
        $msg = $e->getMessage();
        $code = $e->getCode();
        if ($code === '23000' || $code === 23000 || str_contains($msg, 'Duplicate') || str_contains($msg, 'UNIQUE')) {
            return ['ok' => false, 'error' => 'An account with this email already exists.'];
        }
        throw $e;
    }

    return ['ok' => true, 'id' => (int) $pdo->lastInsertId()];
}
