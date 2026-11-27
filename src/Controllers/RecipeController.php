<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Recipe;
use App\Services\Validator;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;

final class RecipeController {
    public function index(): void {
        $uid = Auth::id();
        $q = trim((string)($_GET['q'] ?? ''));
        $category = trim((string)($_GET['category'] ?? ''));
        if (!in_array($category, Validator::categories(), true)) $category = '';

        View::render('recipes/index', [
            'title'      => 'My recipes',
            'flash'      => Flash::get(),
            'recipes'    => Recipe::allForUser($uid, $q, $category),
            'categories' => Validator::categories(),
            'q'          => $q,
            'category'   => $category,
            'csrf'       => Csrf::field(),
        ]);
    }

    private function form(?array $recipe, string $heading): void {
        $old = Flash::old();
        View::render('recipes/form', [
            'title'      => $heading,
            'flash'      => Flash::get(),
            'errors'     => Flash::errors(),
            'recipe'     => $recipe,
            'data'       => $old ?: ($recipe ?? []),
            'categories' => Validator::categories(),
            'csrf'       => Csrf::field(),
        ]);
    }

    public function createForm(): void {
        $this->form(null, 'Add a recipe');
    }

    public function store(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: ' . BASE . '/recipes/create', true, 303);
            exit;
        }

        [$data, $errors] = Validator::recipe($_POST);
        if ($errors) {
            Flash::setErrors($errors);
            Flash::setOld($_POST);
            header('Location: ' . BASE . '/recipes/create', true, 303);
            exit;
        }

        $id = Recipe::create(Auth::id(), $data);
        Flash::set('success', 'Recipe #' . $id . ' created.');
        header('Location: ' . BASE . '/recipes/' . $id, true, 303);
        exit;
    }

    public function show(array $params): void {
        $recipe = Recipe::findOwned((int)($params['id'] ?? 0), Auth::id());
        if (!$recipe) { http_response_code(404); exit('404 — Recipe not found.'); }

        View::render('recipes/show', [
            'title'  => $recipe['title'],
            'flash'  => Flash::get(),
            'recipe' => $recipe,
            'csrf'   => Csrf::field(),
        ]);
    }

    public function editForm(array $params): void {
        $recipe = Recipe::findOwned((int)($params['id'] ?? 0), Auth::id());
        if (!$recipe) { http_response_code(404); exit('404 — Recipe not found.'); }
        $this->form($recipe, 'Edit recipe #' . $recipe['recipe_id']);
    }

    public function update(array $params): void {
        $id = (int)($params['id'] ?? 0);
        if (!Recipe::findOwned($id, Auth::id())) { http_response_code(404); exit('404 — Recipe not found.'); }

        [$data, $errors] = Validator::recipe($_POST);
        if ($errors) {
            Flash::setErrors($errors);
            Flash::setOld($_POST);
            header('Location: ' . BASE . '/recipes/' . $id . '/edit', true, 303);
            exit;
        }

        $changed = Recipe::update($id, $data);
        Flash::set($changed ? 'success' : 'info', $changed ? 'Recipe updated.' : 'Nothing changed.');
        header('Location: ' . BASE . '/recipes/' . $id, true, 303);
        exit;
    }

    public function destroy(array $params): void {
        $id = (int)($params['id'] ?? 0);
        if (!Recipe::findOwned($id, Auth::id())) { http_response_code(404); exit('404 — Recipe not found.'); }

        $removed = Recipe::destroy($id);
        Flash::set($removed ? 'success' : 'error', $removed ? 'Recipe deleted.' : 'Recipe not found.');
        header('Location: ' . BASE . '/recipes', true, 303);
        exit;
    }
}
