<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Support\Auth;

final class HomeController {
    public function index(): void {
        $target = Auth::check() ? BASE . '/dashboard' : BASE . '/login';
        header('Location: ' . $target, true, 303);
        exit;
    }
}
