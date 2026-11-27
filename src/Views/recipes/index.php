<?php
declare(strict_types=1);
use App\Support\View;
?>
<section class="page-head">
  <div>
    <h2>My recipes</h2>
    <p class="muted">Search, filter and manage your collection.</p>
  </div>
  <a class="btn primary" href="<?= View::e(BASE) ?>/recipes/create">+ Add recipe</a>
</section>

<section class="card">
  <div class="search-row">
    <input id="live-search" type="search" placeholder="Live search by name…" autocomplete="off">
    <form method="get" action="<?= View::e(BASE) ?>/recipes" class="filter-form">
      <input type="search" name="q" value="<?= View::e($q ?? '') ?>" placeholder="Search title or description">
      <select name="category">
        <option value="">All categories</option>
        <?php foreach (($categories ?? []) as $c): ?>
          <option value="<?= View::e($c) ?>" <?= (($category ?? '') === $c) ? 'selected' : '' ?>><?= View::e($c) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn ghost" type="submit">Filter</button>
    </form>
  </div>

  <div id="search-results" class="search-results hidden"></div>

  <div id="recipe-table-wrap">
    <table id="recipe-table">
      <thead>
        <tr><th>Title</th><th>Category</th><th>Time</th><th>Servings</th><th></th></tr>
      </thead>
      <tbody>
        <?php if (empty($recipes)): ?>
          <tr><td colspan="5" class="muted">No recipes found.</td></tr>
        <?php else: ?>
          <?php foreach ($recipes as $r): ?>
            <tr>
              <td>
                <a href="<?= View::e(BASE) ?>/recipes/<?= (int)$r['recipe_id'] ?>"><?= View::e($r['title']) ?></a>
                <div class="subline"><?= View::e(mb_strimwidth((string)$r['description'], 0, 70, '…')) ?></div>
              </td>
              <td><span class="badge <?= View::e(strtolower($r['category'])) ?>"><?= View::e($r['category']) ?></span></td>
              <td><?= (int)$r['prep_minutes'] + (int)$r['cook_minutes'] ?> min</td>
              <td><?= (int)$r['servings'] ?></td>
              <td class="row-actions">
                <a class="btn small ghost" href="<?= View::e(BASE) ?>/recipes/<?= (int)$r['recipe_id'] ?>/edit">Edit</a>
                <form method="post" action="<?= View::e(BASE) ?>/recipes/<?= (int)$r['recipe_id'] ?>/delete" class="delete-form" data-title="<?= View::e($r['title']) ?>">
                  <?= $csrf ?>
                  <button class="btn small danger" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
