<?php
declare(strict_types=1);
namespace App\Config;

use PDO;
use PDOException;

/** Lazy PDO singleton — same pattern as mini-spms-secured, new database name. */
final class Database {
    private static ?PDO $pdo = null;

    public static function pdo(): PDO {
        if (self::$pdo instanceof PDO) return self::$pdo;

        $dsn = 'mysql:host=127.0.0.1;dbname=online_food_recipe_planner;charset=utf8mb4';

        try {
            self::$pdo = new PDO($dsn, 'root', '', [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('DB connection failed: ' . $e->getMessage());
            http_response_code(500);
            exit('Database connection failed.');
        }

        return self::$pdo;
    }
}
