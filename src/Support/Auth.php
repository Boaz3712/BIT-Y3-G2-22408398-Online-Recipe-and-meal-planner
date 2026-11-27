<?php
declare(strict_types=1);
namespace App\Support;

/** Session authentication and server-side role checks. */
final class Auth {
    public static function user(): ?array {
        return (isset($_SESSION['user']) && is_array($_SESSION['user'])) ? $_SESSION['user'] : null;
    }

    public static function id(): int {
        return (int)(self::user()['user_id'] ?? 0);
    }

    public static function role(): string {
        return (string)(self::user()['role'] ?? '');
    }

    public static function isAdmin(): bool {
        return self::role() === 'admin';
    }

    public static function check(): bool {
        return self::user() !== null;
    }

    public static function requireLogin(): void {
        if (self::check()) return;
        Flash::set('error', 'Please log in to continue.');
        header('Location: ' . BASE . '/login', true, 303);
        exit;
    }

    public static function requireAdmin(): void {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            exit('403 — Administrator access required.');
        }
    }

    /** Regenerate the session id on login to prevent session fixation. */
    public static function login(array $user): void {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'user_id'  => (int)$user['user_id'],
            'username' => (string)$user['username'],
            'email'    => (string)$user['email'],
            'role'     => (string)$user['role'],
        ];
    }

    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => '/',
                'secure'   => isset($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
        session_destroy();
    }
}
