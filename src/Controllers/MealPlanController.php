<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\MealPlan;
use App\Models\MealPlanItem;
use App\Models\Recipe;
use App\Services\Validator;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\ShoppingList;
use App\Support\View;

final class MealPlanController {
    public function index(): void {
        View::render('meal_plans/index', [
            'title' => 'Weekly meal plans',
            'flash' => Flash::get(),
            'plans' => MealPlan::allForUser(Auth::id()),
            'csrf'  => Csrf::field(),
        ]);
    }

    private function form(?array $plan, string $heading): void {
        $old = Flash::old();
        View::render('meal_plans/form', [
            'title'  => $heading,
            'flash'  => Flash::get(),
            'errors' => Flash::errors(),
            'plan'   => $plan,
            'data'   => $old ?: ($plan ?? []),
            'csrf'   => Csrf::field(),
        ]);
    }

    public function createForm(): void {
        $this->form(null, 'New meal plan');
    }

    public function store(): void {
        [$data, $errors] = Validator::mealPlan($_POST);
        if ($errors) {
            Flash::setErrors($errors);
            Flash::setOld($_POST);
            header('Location: ' . BASE . '/meal-plans/create', true, 303);
            exit;
        }

        $id = MealPlan::create(Auth::id(), $data);
        Flash::set('success', 'Meal plan #' . $id . ' created.');
        header('Location: ' . BASE . '/meal-plans/' . $id, true, 303);
        exit;
    }

    public function show(array $params): void {
        $id = (int)($params['id'] ?? 0);
        $plan = MealPlan::findOwned($id, Auth::id());
        if (!$plan) { http_response_code(404); exit('404 — Meal plan not found.'); }

        $items = MealPlanItem::forPlan($id);
        View::render('meal_plans/show', [
            'title'    => 'Week of ' . $plan['week_start'],
            'flash'    => Flash::get(),
            'errors'   => Flash::errors(),
            'plan'     => $plan,
            'items'    => $items,
            'shopping' => ShoppingList::build($items),
            'recipes'  => Recipe::allForUser(Auth::id()),
            'days'     => Validator::days(),
            'mealTypes'=> Validator::mealTypes(),
            'csrf'     => Csrf::field(),
        ]);
    }

    public function editForm(array $params): void {
        $plan = MealPlan::findOwned((int)($params['id'] ?? 0), Auth::id());
        if (!$plan) { http_response_code(404); exit('404 — Meal plan not found.'); }
        $this->form($plan, 'Edit meal plan #' . $plan['plan_id']);
    }

    public function update(array $params): void {
        $id = (int)($params['id'] ?? 0);
        if (!MealPlan::findOwned($id, Auth::id())) { http_response_code(404); exit('404 — Meal plan not found.'); }

        [$data, $errors] = Validator::mealPlan($_POST);
        if ($errors) {
            Flash::setErrors($errors);
            Flash::setOld($_POST);
            header('Location: ' . BASE . '/meal-plans/' . $id . '/edit', true, 303);
            exit;
        }

        $changed = MealPlan::update($id, $data);
        Flash::set($changed ? 'success' : 'info', $changed ? 'Meal plan updated.' : 'Nothing changed.');
        header('Location: ' . BASE . '/meal-plans/' . $id, true, 303);
        exit;
    }

    public function destroy(array $params): void {
        $id = (int)($params['id'] ?? 0);
        if (!MealPlan::findOwned($id, Auth::id())) { http_response_code(404); exit('404 — Meal plan not found.'); }

        $removed = MealPlan::destroy($id);
        Flash::set($removed ? 'success' : 'error', $removed ? 'Meal plan deleted.' : 'Meal plan not found.');
        header('Location: ' . BASE . '/meal-plans', true, 303);
        exit;
    }
}
