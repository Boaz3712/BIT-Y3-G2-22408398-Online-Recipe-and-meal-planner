<?php
declare(strict_types=1);
namespace App\Support;

/** CSRF protection: random per-session token, checked on every POST. */
final class Csrf {
    public static function token(): string {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return (string)$_SESSION['csrf_token'];
    }

    /** Ready-to-print hidden field for forms. */
    public static function field(): string {
        return '<input type="hidden" name="csrf_token" value="' . View::e(self::token()) . '">';
    }

    public static function check(?string $token): bool {
        if (!is_string($token) || $token === '') return false;
        return hash_equals(self::token(), $token);
    }

    /** Call once in the front controller before dispatching POST requests. */
    public static function requireValid(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') return;
        if (!self::check($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('Forbidden — invalid or missing CSRF token.');
        }
    }
}
