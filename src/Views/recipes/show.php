<?php
declare(strict_types=1);
use App\Support\View;

$ingredients = preg_split('/\r\n|\r|\n/', (string)$recipe['ingredients']) ?: [];
$steps = preg_split('/\r\n|\r|\n/', (string)$recipe['instructions']) ?: [];
?>
<section class="page-head">
  <div>
    <h2><?= View::e($recipe['title']) ?></h2>
    <p class="muted"><?= View::e($recipe['description']) ?></p>
  </div>
  <div class="row-actions">
    <a class="btn ghost" href="<?= View::e(BASE) ?>/recipes/<?= (int)$recipe['recipe_id'] ?>/edit">Edit</a>
    <form method="post" action="<?= View::e(BASE) ?>/recipes/<?= (int)$recipe['recipe_id'] ?>/delete" class="delete-form" data-title="<?= View::e($recipe['title']) ?>">
      <?= $csrf ?>
      <button class="btn danger" type="submit">Delete</button>
    </form>
  </div>
</section>

<section class="meta-row">
  <span class="badge <?= View::e(strtolower($recipe['category'])) ?>"><?= View::e($recipe['category']) ?></span>
  <span class="pill">Prep: <?= (int)$recipe['prep_minutes'] ?> min</span>
  <span class="pill">Cook: <?= (int)$recipe['cook_minutes'] ?> min</span>
  <span class="pill">Serves: <?= (int)$recipe['servings'] ?></span>
  <span class="pill muted">Saved <?= View::e($recipe['created_at']) ?></span>
</section>

<section class="grid-2">
  <div class="card">
    <h2>Ingredients</h2>
    <ul class="ingredient-list">
      <?php foreach ($ingredients as $line): ?>
        <?php if (trim($line) !== ''): ?><li><?= View::e(trim($line)) ?></li><?php endif; ?>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="card">
    <h2>Instructions</h2>
    <ol class="steps">
      <?php foreach ($steps as $step): ?>
        <?php if (trim($step) !== ''): ?><li><?= View::e(trim($step)) ?></li><?php endif; ?>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<p><a class="btn ghost" href="<?= View::e(BASE) ?>/recipes">← Back to recipes</a></p>
