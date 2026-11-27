<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;

final class MealPlanItem {
    /** Items for one plan, with the recipe data needed by the shopping list. */
    public static function forPlan(int $planId): array {
        $stmt = Database::pdo()->prepare('
            SELECT i.*, r.title, r.category, r.ingredients,
                   (r.prep_minutes + r.cook_minutes) AS total_minutes
            FROM meal_plan_items i
            JOIN recipes r ON r.recipe_id = i.recipe_id
            WHERE i.plan_id = :pid
            ORDER BY
              FIELD(i.day_of_week, "Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"),
              FIELD(i.meal_type, "Breakfast","Lunch","Dinner","Snack"),
              i.item_id
        ');
        $stmt->execute([':pid' => $planId]);
        return $stmt->fetchAll();
    }

    /** Ownership is enforced through the parent plan. */
    public static function findOwned(int $itemId, int $userId): ?array {
        $stmt = Database::pdo()->prepare('
            SELECT i.* FROM meal_plan_items i
            JOIN meal_plans p ON p.plan_id = i.plan_id
            WHERE i.item_id = :id AND p.user_id = :uid
        ');
        $stmt->execute([':id' => $itemId, ':uid' => $userId]);
        return $stmt->fetch() ?: null;
    }

    public static function create(int $planId, array $d): int {
        $stmt = Database::pdo()->prepare('
            INSERT INTO meal_plan_items (plan_id, recipe_id, day_of_week, meal_type, servings)
            VALUES (:plan_id, :recipe_id, :day_of_week, :meal_type, :servings)
        ');
        $stmt->execute([
            'plan_id' => $planId,
            'recipe_id' => $d['recipe_id'],
            'day_of_week' => $d['day_of_week'],
            'meal_type' => $d['meal_type'],
            'servings' => $d['servings'],
        ]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $itemId, array $d): int {
        $stmt = Database::pdo()->prepare('
            UPDATE meal_plan_items
            SET day_of_week = :day_of_week, meal_type = :meal_type, servings = :servings
            WHERE item_id = :id
        ');
        $stmt->execute([
            'day_of_week' => $d['day_of_week'],
            'meal_type' => $d['meal_type'],
            'servings' => $d['servings'],
            'id' => $itemId,
        ]);
        return $stmt->rowCount();
    }

    public static function delete(int $itemId): int {
        $stmt = Database::pdo()->prepare('DELETE FROM meal_plan_items WHERE item_id = :id');
        $stmt->execute([':id' => $itemId]);
        return $stmt->rowCount();
    }
}
