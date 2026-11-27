<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\MealPlan;
use App\Models\MealPlanItem;
use App\Models\Recipe;
use App\Services\Validator;
use App\Support\Auth;
use App\Support\Flash;

final class MealPlanItemController {
    public function store(array $params): void {
        $planId = (int)($params['id'] ?? 0);
        if (!MealPlan::findOwned($planId, Auth::id())) { http_response_code(404); exit('404 — Meal plan not found.'); }

        [$data, $errors] = Validator::mealPlanItem($_POST);

        // A user may only add their own recipes.
        if (!$errors && !Recipe::findOwned((int)$data['recipe_id'], Auth::id())) {
            $errors['recipe_id'] = 'Select one of your own recipes.';
        }

        if ($errors) {
            Flash::setErrors($errors);
            header('Location: ' . BASE . '/meal-plans/' . $planId, true, 303);
            exit;
        }

        MealPlanItem::create($planId, $data);
        Flash::set('success', 'Meal added to the plan.');
        header('Location: ' . BASE . '/meal-plans/' . $planId, true, 303);
        exit;
    }

    public function update(array $params): void {
        $planId = (int)($params['id'] ?? 0);
        $itemId = (int)($params['item'] ?? 0);
        if (!MealPlan::findOwned($planId, Auth::id())) { http_response_code(404); exit('404 — Meal plan not found.'); }
        if (!MealPlanItem::findOwned($itemId, Auth::id())) { http_response_code(404); exit('404 — Plan item not found.'); }

        [$data, $errors] = Validator::mealPlanItem($_POST);
        // recipe_id is not changed by the edit form; keep the existing one.
        unset($data['recipe_id'], $errors['recipe_id']);

        if ($errors) {
            Flash::setErrors($errors);
            header('Location: ' . BASE . '/meal-plans/' . $planId, true, 303);
            exit;
        }

        MealPlanItem::update($itemId, $data);
        Flash::set('success', 'Planned meal updated.');
        header('Location: ' . BASE . '/meal-plans/' . $planId, true, 303);
        exit;
    }

    public function destroy(array $params): void {
        $planId = (int)($params['id'] ?? 0);
        $itemId = (int)($params['item'] ?? 0);
        if (!MealPlan::findOwned($planId, Auth::id())) { http_response_code(404); exit('404 — Meal plan not found.'); }
        if (!MealPlanItem::findOwned($itemId, Auth::id())) { http_response_code(404); exit('404 — Plan item not found.'); }

        $removed = MealPlanItem::delete($itemId);
        Flash::set($removed ? 'success' : 'error', $removed ? 'Meal removed from the plan.' : 'Plan item not found.');
        header('Location: ' . BASE . '/meal-plans/' . $planId, true, 303);
        exit;
    }
}
