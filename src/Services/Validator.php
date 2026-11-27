<?php
declare(strict_types=1);
namespace App\Services;

/** Server-side validation. Every method returns [$cleanData, $errors]. */
final class Validator {
    public static function validGmail(string $email): bool {
        $email = strtolower(trim($email));
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false
            && str_ends_with($email, '@gmail.com');
    }

    public static function categories(): array {
        return ['Breakfast', 'Lunch', 'Dinner', 'Snack', 'Dessert', 'Drinks', 'Other'];
    }

    public static function days(): array {
        return ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    }

    public static function mealTypes(): array {
        return ['Breakfast', 'Lunch', 'Dinner', 'Snack'];
    }

    public static function register(array $in): array {
        $data = [
            'username'        => trim((string)($in['username'] ?? '')),
            'email'           => trim((string)($in['email'] ?? '')),
            'password'        => (string)($in['password'] ?? ''),
            'confirm_password' => (string)($in['confirm_password'] ?? ''),
        ];
        $errors = [];

        if (mb_strlen($data['username']) < 3 || mb_strlen($data['username']) > 50) {
            $errors['username'] = 'Username must be between 3 and 50 characters.';
        }
        $data['email'] = strtolower($data['email']);
        if (!self::validGmail($data['email']) || mb_strlen($data['email']) > 150) {
            $errors['email'] = 'A valid @gmail.com email address is required.';
        }
        if (mb_strlen($data['password']) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }
        if ($data['password'] !== $data['confirm_password']) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }

        return [$data, $errors];
    }

    public static function login(array $in): array {
        $data = [
            'email'    => trim((string)($in['email'] ?? '')),
            'password' => (string)($in['password'] ?? ''),
        ];
        $errors = [];

        $data['email'] = strtolower($data['email']);
        if (!self::validGmail($data['email'])) $errors['email'] = 'Use a valid @gmail.com email address.';
        if ($data['password'] === '') $errors['password'] = 'Password required.';

        return [$data, $errors];
    }

    public static function recipe(array $in): array {
        $data = [
            'title'        => trim((string)($in['title'] ?? '')),
            'description'  => trim((string)($in['description'] ?? '')),
            'ingredients'  => trim((string)($in['ingredients'] ?? '')),
            'instructions' => trim((string)($in['instructions'] ?? '')),
            'category'     => trim((string)($in['category'] ?? 'Other')),
            'prep_minutes' => filter_var($in['prep_minutes'] ?? 0, FILTER_VALIDATE_INT),
            'cook_minutes' => filter_var($in['cook_minutes'] ?? 0, FILTER_VALIDATE_INT),
            'servings'     => filter_var($in['servings'] ?? 1, FILTER_VALIDATE_INT),
        ];
        $errors = [];

        if (mb_strlen($data['title']) < 3 || mb_strlen($data['title']) > 150)
            $errors['title'] = 'Title must be between 3 and 150 characters.';
        if (mb_strlen($data['description']) < 10)
            $errors['description'] = 'Description must be at least 10 characters.';
        if (mb_strlen($data['ingredients']) < 5)
            $errors['ingredients'] = 'Add at least one ingredient (one per line).';
        if (mb_strlen($data['instructions']) < 10)
            $errors['instructions'] = 'Instructions must be at least 10 characters.';
        if (!in_array($data['category'], self::categories(), true))
            $errors['category'] = 'Invalid category.';
        if ($data['prep_minutes'] === false || $data['prep_minutes'] < 0 || $data['prep_minutes'] > 600)
            $errors['prep_minutes'] = 'Prep time must be 0–600 minutes.';
        if ($data['cook_minutes'] === false || $data['cook_minutes'] < 0 || $data['cook_minutes'] > 600)
            $errors['cook_minutes'] = 'Cook time must be 0–600 minutes.';
        if ($data['servings'] === false || $data['servings'] < 1 || $data['servings'] > 20)
            $errors['servings'] = 'Servings must be between 1 and 20.';

        return [$data, $errors];
    }

    public static function mealPlan(array $in): array {
        $week = trim((string)($in['week_start'] ?? ''));
        $date = \DateTime::createFromFormat('Y-m-d', $week);
        $validDate = $date && $date->format('Y-m-d') === $week;

        $data = [
            'week_start' => $validDate ? $week : '',
            'notes'      => trim((string)($in['notes'] ?? '')),
        ];
        $errors = [];

        if (!$validDate) $errors['week_start'] = 'Choose a valid week start date.';
        if (mb_strlen($data['notes']) > 2000) $errors['notes'] = 'Notes are too long (max 2000 characters).';

        return [$data, $errors];
    }

    public static function mealPlanItem(array $in): array {
        $data = [
            'recipe_id'   => filter_var($in['recipe_id'] ?? 0, FILTER_VALIDATE_INT),
            'day_of_week' => (string)($in['day_of_week'] ?? ''),
            'meal_type'   => (string)($in['meal_type'] ?? ''),
            'servings'    => filter_var($in['servings'] ?? 1, FILTER_VALIDATE_INT),
        ];
        $errors = [];

        if ($data['recipe_id'] === false || $data['recipe_id'] < 1) $errors['recipe_id'] = 'Select a recipe.';
        if (!in_array($data['day_of_week'], self::days(), true)) $errors['day_of_week'] = 'Invalid day.';
        if (!in_array($data['meal_type'], self::mealTypes(), true)) $errors['meal_type'] = 'Invalid meal type.';
        if ($data['servings'] === false || $data['servings'] < 1 || $data['servings'] > 20)
            $errors['servings'] = 'Servings must be between 1 and 20.';

        return [$data, $errors];
    }

    public static function profile(array $in): array {
        $data = [
            'username'         => trim((string)($in['username'] ?? '')),
            'email'            => trim((string)($in['email'] ?? '')),
            'current_password' => (string)($in['current_password'] ?? ''),
            'new_password'     => (string)($in['new_password'] ?? ''),
            'confirm_password' => (string)($in['confirm_password'] ?? ''),
        ];
        $errors = [];

        if (mb_strlen($data['username']) < 3 || mb_strlen($data['username']) > 50)
            $errors['username'] = 'Username must be between 3 and 50 characters.';
        $data['email'] = strtolower($data['email']);
        if (!self::validGmail($data['email']) || mb_strlen($data['email']) > 150)
            $errors['email'] = 'A valid @gmail.com email address is required.';

        if ($data['new_password'] !== '') {
            if (mb_strlen($data['new_password']) < 8)
                $errors['new_password'] = 'New password must be at least 8 characters.';
            if ($data['new_password'] !== $data['confirm_password'])
                $errors['confirm_password'] = 'Passwords do not match.';
            if ($data['current_password'] === '')
                $errors['current_password'] = 'Enter your current password to change it.';
        }

        return [$data, $errors];
    }
}
