<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;

final class User {
    public static function findById(int $id): ?array {
        $stmt = Database::pdo()->prepare('SELECT * FROM users WHERE user_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array {
        $stmt = Database::pdo()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => strtolower($email)]);
        return $stmt->fetch() ?: null;
    }

    public static function emailExists(string $email, int $excludeId = 0): bool {
        $stmt = Database::pdo()->prepare('
            SELECT 1 FROM users WHERE email = :email AND user_id <> :exclude_id LIMIT 1
        ');
        $stmt->execute([':email' => $email, ':exclude_id' => $excludeId]);
        return (bool)$stmt->fetchColumn();
    }

    public static function create(array $d): int {
        $stmt = Database::pdo()->prepare('
            INSERT INTO users (username, email, password_hash, role)
            VALUES (:username, :email, :password_hash, :role)
        ');
        $stmt->execute($d);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function updateProfile(int $id, array $d): int {
        $stmt = Database::pdo()->prepare('
            UPDATE users SET username = :username, email = :email WHERE user_id = :id
        ');
        $stmt->execute([
            'username' => $d['username'],
            'email' => strtolower($d['email']),
            'id' => $id,
        ]);
        return $stmt->rowCount();
    }

    public static function updatePassword(int $id, string $hash): int {
        $stmt = Database::pdo()->prepare('UPDATE users SET password_hash = :hash WHERE user_id = :id');
        $stmt->execute([':hash' => $hash, ':id' => $id]);
        return $stmt->rowCount();
    }

    public static function destroy(int $id): int {
        $stmt = Database::pdo()->prepare('DELETE FROM users WHERE user_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount();
    }

    /** Never select password_hash for listing pages. */
    public static function all(): array {
        return Database::pdo()->query('
            SELECT user_id, username, email, role, created_at FROM users ORDER BY user_id ASC
        ')->fetchAll();
    }

    public static function count(): int {
        return (int)Database::pdo()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }
}
