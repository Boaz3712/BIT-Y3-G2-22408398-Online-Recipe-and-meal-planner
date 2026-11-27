<?php
declare(strict_types=1);
use App\Support\View;
$errors = $errors ?? [];
$planId = (int)$plan['plan_id'];
?>
<section class="page-head">
  <div>
    <h2>Week of <?= View::e($plan['week_start']) ?></h2>
    <p class="muted"><?= View::e($plan['notes'] ?? 'No notes for this week.') ?></p>
  </div>
  <div class="row-actions">
    <a class="btn ghost" href="<?= View::e(BASE) ?>/meal-plans/<?= $planId ?>/edit">Edit plan</a>
    <form method="post" action="<?= View::e(BASE) ?>/meal-plans/<?= $planId ?>/delete" class="delete-form" data-title="the plan for <?= View::e($plan['week_start']) ?>">
      <?= $csrf ?>
      <button class="btn danger" type="submit">Delete plan</button>
    </form>
  </div>
</section>

<?php if (!empty($errors)): ?>
  <ul class="errors">
    <?php foreach ($errors as $e): ?><li><?= View::e($e) ?></li><?php endforeach; ?>
  </ul>
<?php endif; ?>

<section class="card">
  <h2>Add a meal</h2>
  <?php if (empty($recipes)): ?>
    <p class="muted">You need a saved recipe first. <a href="<?= View::e(BASE) ?>/recipes/create">Add a recipe.</a></p>
  <?php else: ?>
    <form method="post" action="<?= View::e(BASE) ?>/meal-plans/<?= $planId ?>/items" class="add-meal-form">
      <?= $csrf ?>
      <label>Recipe
        <select name="recipe_id" required>
          <?php foreach ($recipes as $r): ?>
            <option value="<?= (int)$r['recipe_id'] ?>"><?= View::e($r['title']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Day
        <select name="day_of_week">
          <?php foreach (($days ?? []) as $d): ?><option value="<?= View::e($d) ?>"><?= View::e($d) ?></option><?php endforeach; ?>
        </select>
      </label>
      <label>Meal
        <select name="meal_type">
          <?php foreach (($mealTypes ?? []) as $m): ?><option value="<?= View::e($m) ?>"><?= View::e($m) ?></option><?php endforeach; ?>
        </select>
      </label>
      <label>Servings
        <input type="number" name="servings" min="1" max="20" value="1">
      </label>
      <button class="btn primary" type="submit">Add meal</button>
    </form>
  <?php endif; ?>
</section>

<section class="card">
  <h2>Planned meals <span class="muted small-text">(<?= count($items) ?>)</span></h2>
  <?php if (empty($items)): ?>
    <p class="muted">Nothing planned yet. Add a meal above.</p>
  <?php else: ?>
    <div class="table-scroll">
      <table>
        <thead><tr><th>Day</th><th>Meal</th><th>Recipe</th><th>Change</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($items as $i): ?>
            <tr>
              <td><?= View::e($i['day_of_week']) ?></td>
              <td><span class="badge <?= View::e(strtolower($i['meal_type'])) ?>"><?= View::e($i['meal_type']) ?></span></td>
              <td>
                <a href="<?= View::e(BASE) ?>/recipes/<?= (int)$i['recipe_id'] ?>"><?= View::e($i['title']) ?></a>
                <div class="subline"><?= (int)$i['total_minutes'] ?> min · serves <?= (int)$i['servings'] ?></div>
              </td>
              <td>
                <form method="post" action="<?= View::e(BASE) ?>/meal-plans/<?= $planId ?>/items/<?= (int)$i['item_id'] ?>/update" class="inline-edit">
                  <?= $csrf ?>
                  <select name="day_of_week" aria-label="Day">
                    <?php foreach (($days ?? []) as $d): ?>
                      <option value="<?= View::e($d) ?>" <?= $i['day_of_week'] === $d ? 'selected' : '' ?>><?= View::e($d) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <select name="meal_type" aria-label="Meal type">
                    <?php foreach (($mealTypes ?? []) as $m): ?>
                      <option value="<?= View::e($m) ?>" <?= $i['meal_type'] === $m ? 'selected' : '' ?>><?= View::e($m) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <input type="number" name="servings" min="1" max="20" value="<?= (int)$i['servings'] ?>" aria-label="Servings">
                  <button class="btn small ghost" type="submit">Save</button>
                </form>
              </td>
              <td>
                <form method="post" action="<?= View::e(BASE) ?>/meal-plans/<?= $planId ?>/items/<?= (int)$i['item_id'] ?>/delete" class="delete-form" data-title="<?= View::e($i['title']) ?>">
                  <?= $csrf ?>
                  <button class="btn small danger" type="submit">Remove</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<section class="card">
  <h2>Shopping list <span class="muted small-text">(<?= count($shopping) ?> items)</span></h2>
  <?php if (empty($shopping)): ?>
    <p class="muted">Your shopping list will appear here once you add meals.</p>
  <?php else: ?>
    <ul class="shopping-list">
      <?php foreach ($shopping as $s): ?>
        <li>
          <label><input type="checkbox" class="shopping-check"> <?= View::e($s['label']) ?></label>
          <small>For: <?= View::e(implode(', ', $s['recipes'])) ?></small>
        </li>
      <?php endforeach; ?>
    </ul>
    <button class="btn ghost" id="print-list" type="button">Print list</button>
  <?php endif; ?>
</section>

<p><a class="btn ghost" href="<?= View::e(BASE) ?>/meal-plans">← All meal plans</a></p>
