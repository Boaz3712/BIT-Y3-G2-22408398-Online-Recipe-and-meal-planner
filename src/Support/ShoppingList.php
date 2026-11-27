<?php
declare(strict_types=1);
namespace App\Support;

/**
 * Turns selected meal-plan items into a shopping list.
 * Ingredients are stored one per line on each recipe; identical
 * lines are merged and the recipes that need them are recorded.
 */
final class ShoppingList {
    public static function build(array $items): array {
        $merged = [];

        foreach ($items as $item) {
            $lines = preg_split('/\r\n|\r|\n/', (string)($item['ingredients'] ?? '')) ?: [];
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '') continue;

                $key = mb_strtolower($line);
                if (!isset($merged[$key])) {
                    $merged[$key] = ['label' => $line, 'recipes' => []];
                }
                $title = (string)($item['title'] ?? 'Recipe');
                if (!in_array($title, $merged[$key]['recipes'], true)) {
                    $merged[$key]['recipes'][] = $title;
                }
            }
        }

        ksort($merged, SORT_STRING);
        return array_values($merged);
    }
}
