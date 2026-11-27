<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\MealPlan;
use App\Models\Recipe;
use App\Support\Auth;
use App\Support\Flash;
use App\Support\View;

final class DashboardController {
    public function index(): void {
        $uid = Auth::id();

        View::render('dashboard/index', [
            'title'         => 'Dashboard',
            'flash'         => Flash::get(),
            'user'          => Auth::user(),
            'stats'         => [
                'recipes' => Recipe::countForUser($uid),
                'plans'   => MealPlan::countForUser($uid),
                'items'   => MealPlan::itemCountForUser($uid),
            ],
            'recentRecipes' => array_slice(Recipe::allForUser($uid), 0, 5),
            'recentPlans'   => MealPlan::recentForUser($uid, 5),
        ]);
    }
}
