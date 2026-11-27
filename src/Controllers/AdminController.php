<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Recipe;
use App\Models\User;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;

final class AdminController {
    public function index(): void {
        Auth::requireAdmin();

        View::render('admin/index', [
            'title'   => 'Administration',
            'flash'   => Flash::get(),
            'stats'   => [
                'users'   => User::count(),
                'recipes' => Recipe::count(),
                'plans'   => \App\Models\MealPlan::count(),
            ],
            'users'   => User::all(),
            'recipes' => Recipe::allWithOwner(),
            'csrf'    => Csrf::field(),
        ]);
    }

    public function deleteRecipe(array $params): void {
        Auth::requireAdmin();
        $id = (int)($params['id'] ?? 0);
        $removed = $id > 0 ? Recipe::destroy($id) : 0;
        Flash::set($removed ? 'success' : 'error', $removed ? 'Recipe deleted.' : 'Recipe not found.');
        header('Location: ' . BASE . '/admin', true, 303);
        exit;
    }

    public function deleteUser(array $params): void {
        Auth::requireAdmin();
        $id = (int)($params['id'] ?? 0);
        if ($id === Auth::id()) {
            Flash::set('error', 'You cannot delete the account you are currently using.');
        } else {
            $removed = $id > 0 ? User::destroy($id) : 0;
            Flash::set($removed ? 'success' : 'error', $removed ? 'User deleted.' : 'User not found.');
        }
        header('Location: ' . BASE . '/admin', true, 303);
        exit;
    }
}
