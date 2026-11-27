<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;

final class MealPlan {
    public static function allForUser(int $userId): array {
        $stmt = Database::pdo()->prepare('
            SELECT p.*,
                   (SELECT COUNT(*) FROM meal_plan_items i WHERE i.plan_id = p.plan_id) AS item_count
            FROM meal_plans p
            WHERE p.user_id = :uid
            ORDER BY p.week_start DESC, p.plan_id DESC
        ');
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    public static function findOwned(int $id, int $userId): ?array {
        $stmt = Database::pdo()->prepare('SELECT * FROM meal_plans WHERE plan_id = :id AND user_id = :uid');
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        return $stmt->fetch() ?: null;
    }

    public static function countForUser(int $userId): int {
        $stmt = Database::pdo()->prepare('SELECT COUNT(*) FROM meal_plans WHERE user_id = :uid');
        $stmt->execute([':uid' => $userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function count(): int {
        return (int)Database::pdo()->query('SELECT COUNT(*) FROM meal_plans')->fetchColumn();
    }

    public static function itemCountForUser(int $userId): int {
        $stmt = Database::pdo()->prepare('
            SELECT COUNT(*) FROM meal_plan_items i
            JOIN meal_plans p ON p.plan_id = i.plan_id
            WHERE p.user_id = :uid
        ');
        $stmt->execute([':uid' => $userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function recentForUser(int $userId, int $limit = 5): array {
        $stmt = Database::pdo()->prepare('
            SELECT p.*,
                   (SELECT COUNT(*) FROM meal_plan_items i WHERE i.plan_id = p.plan_id) AS item_count
            FROM meal_plans p
            WHERE p.user_id = :uid
            ORDER BY p.created_at DESC
            LIMIT ' . (int)$limit
        );
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    public static function create(int $userId, array $d): int {
        $stmt = Database::pdo()->prepare('
            INSERT INTO meal_plans (user_id, week_start, notes) VALUES (:user_id, :week_start, :notes)
        ');
        $stmt->execute([
            'user_id' => $userId,
            'week_start' => $d['week_start'],
            'notes' => $d['notes'],
        ]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): int {
        $stmt = Database::pdo()->prepare('
            UPDATE meal_plans SET week_start = :week_start, notes = :notes WHERE plan_id = :id
        ');
        $stmt->execute([
            'week_start' => $d['week_start'],
            'notes' => $d['notes'],
            'id' => $id,
        ]);
        return $stmt->rowCount();
    }

    /** Transaction: delete child items, then the plan. */
    public static function destroy(int $id): int {
        $pdo = Database::pdo();
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('DELETE FROM meal_plan_items WHERE plan_id = :id');
            $stmt->execute([':id' => $id]);
            $stmt = $pdo->prepare('DELETE FROM meal_plans WHERE plan_id = :id');
            $stmt->execute([':id' => $id]);
            $removed = $stmt->rowCount();
            $pdo->commit();
            return $removed;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }
}
