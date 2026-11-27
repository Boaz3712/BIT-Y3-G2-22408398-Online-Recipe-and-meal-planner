<?php
declare(strict_types=1);
use App\Support\View;

$val = function (string $key) use ($data): string {
    return View::e($data[$key] ?? '');
};
$errors = $errors ?? [];
$editing = !empty($recipe);
$action = $editing
    ? BASE . '/recipes/' . (int)$recipe['recipe_id'] . '/update'
    : BASE . '/recipes';
?>
<section class="page-head">
  <div><h2><?= View::e($title) ?></h2><p class="muted">One ingredient or step per line.</p></div>
</section>

<section class="card">
  <?php if (!empty($errors)): ?>
    <ul class="errors">
      <?php foreach ($errors as $e): ?><li><?= View::e($e) ?></li><?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <form method="post" action="<?= View::e($action) ?>">
    <?= $csrf ?>
    <label>Title
      <input name="title" required minlength="3" maxlength="150" value="<?= $val('title') ?>">
    </label>
    <label>Description
      <textarea name="description" rows="2" required minlength="10"><?= $val('description') ?></textarea>
    </label>
    <div class="form-row">
      <label>Category
        <select name="category">
          <?php foreach (($categories ?? []) as $c): ?>
            <option value="<?= View::e($c) ?>" <?= (($data['category'] ?? 'Other') === $c) ? 'selected' : '' ?>><?= View::e($c) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Prep minutes
        <input type="number" name="prep_minutes" min="0" max="600" value="<?= View::e($data['prep_minutes'] ?? 0) ?>">
      </label>
      <label>Cook minutes
        <input type="number" name="cook_minutes" min="0" max="600" value="<?= View::e($data['cook_minutes'] ?? 0) ?>">
      </label>
      <label>Servings
        <input type="number" name="servings" min="1" max="20" value="<?= View::e($data['servings'] ?? 1) ?>">
      </label>
    </div>
    <label>Ingredients
      <textarea name="ingredients" rows="7" required minlength="5" placeholder="2 cups flour&#10;1 tsp salt&#10;3 eggs"><?= $val('ingredients') ?></textarea>
    </label>
    <label>Instructions
      <textarea name="instructions" rows="7" required minlength="10" placeholder="Mix the dry ingredients.&#10;Add the eggs and stir."><?= $val('instructions') ?></textarea>
    </label>
    <div class="actions">
      <button class="btn primary" type="submit"><?= $editing ? 'Save changes' : 'Add recipe' ?></button>
      <a class="btn ghost" href="<?= View::e(BASE) ?>/recipes">Cancel</a>
    </div>
  </form>
</section>
