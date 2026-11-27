<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;

final class Recipe {
    public static function allForUser(int $userId, string $q = '', string $category = ''): array {
        $sql = 'SELECT * FROM recipes WHERE user_id = :uid';
        $params = [':uid' => $userId];

        if ($q !== '') {
            $sql .= ' AND (title LIKE :q OR description LIKE :q)';
            $params[':q'] = '%' . $q . '%';
        }
        if ($category !== '') {
            $sql .= ' AND category = :cat';
            $params[':cat'] = $category;
        }
        $sql .= ' ORDER BY recipe_id DESC';

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** JSON search endpoint — only the current user's recipes. */
    public static function search(int $userId, string $q): array {
        $stmt = Database::pdo()->prepare('
            SELECT recipe_id, title, category, prep_minutes, cook_minutes
            FROM recipes
            WHERE user_id = :uid AND title LIKE :q
            ORDER BY title ASC
            LIMIT 8
        ');
        $stmt->execute([':uid' => $userId, ':q' => '%' . $q . '%']);
        return $stmt->fetchAll();
    }

    public static function findOwned(int $id, int $userId): ?array {
        $stmt = Database::pdo()->prepare('SELECT * FROM recipes WHERE recipe_id = :id AND user_id = :uid');
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        return $stmt->fetch() ?: null;
    }

    public static function findById(int $id): ?array {
        $stmt = Database::pdo()->prepare('SELECT * FROM recipes WHERE recipe_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function allWithOwner(): array {
        return Database::pdo()->query('
            SELECT r.recipe_id, r.title, r.category, r.created_at, u.user_id, u.username
            FROM recipes r JOIN users u ON u.user_id = r.user_id
            ORDER BY r.recipe_id DESC
        ')->fetchAll();
    }

    public static function countForUser(int $userId): int {
        $stmt = Database::pdo()->prepare('SELECT COUNT(*) FROM recipes WHERE user_id = :uid');
        $stmt->execute([':uid' => $userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function count(): int {
        return (int)Database::pdo()->query('SELECT COUNT(*) FROM recipes')->fetchColumn();
    }

    public static function categoriesForUser(int $userId): array {
        $stmt = Database::pdo()->prepare('
            SELECT DISTINCT category FROM recipes WHERE user_id = :uid ORDER BY category ASC
        ');
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function create(int $userId, array $d): int {
        $stmt = Database::pdo()->prepare('
            INSERT INTO recipes
              (user_id, title, description, ingredients, instructions, category, prep_minutes, cook_minutes, servings)
            VALUES
              (:user_id, :title, :description, :ingredients, :instructions, :category, :prep_minutes, :cook_minutes, :servings)
        ');
        $stmt->execute([
            'user_id' => $userId,
            'title' => $d['title'],
            'description' => $d['description'],
            'ingredients' => $d['ingredients'],
            'instructions' => $d['instructions'],
            'category' => $d['category'],
            'prep_minutes' => $d['prep_minutes'],
            'cook_minutes' => $d['cook_minutes'],
            'servings' => $d['servings'],
        ]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): int {
        $stmt = Database::pdo()->prepare('
            UPDATE recipes SET
              title = :title, description = :description, ingredients = :ingredients,
              instructions = :instructions, category = :category,
              prep_minutes = :prep_minutes, cook_minutes = :cook_minutes, servings = :servings
            WHERE recipe_id = :id
        ');
        $stmt->execute([
            'title' => $d['title'],
            'description' => $d['description'],
            'ingredients' => $d['ingredients'],
            'instructions' => $d['instructions'],
            'category' => $d['category'],
            'prep_minutes' => $d['prep_minutes'],
            'cook_minutes' => $d['cook_minutes'],
            'servings' => $d['servings'],
            'id' => $id,
        ]);
        return $stmt->rowCount();
    }

    /** Transaction: remove plan references first, then the recipe. */
    public static function destroy(int $id): int {
        $pdo = Database::pdo();
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('DELETE FROM meal_plan_items WHERE recipe_id = :id');
            $stmt->execute([':id' => $id]);
            $stmt = $pdo->prepare('DELETE FROM recipes WHERE recipe_id = :id');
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
