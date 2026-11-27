<?php
declare(strict_types=1);
use App\Support\View;
?>
<section class="hero">
  <div>
    <h2>Welcome back, <?= View::e($user['username'] ?? '') ?>!</h2>
    <p class="muted">Everything you need for a calmer, tastier week.</p>
  </div>
  <a class="btn primary" href="<?= View::e(BASE) ?>/meal-plans/create">+ New meal plan</a>
</section>

<section class="stats">
  <div class="stat"><div class="num"><?= (int)($stats['recipes'] ?? 0) ?></div>Saved recipes</div>
  <div class="stat"><div class="num"><?= (int)($stats['plans'] ?? 0) ?></div>Weekly plans</div>
  <div class="stat"><div class="num"><?= (int)($stats['items'] ?? 0) ?></div>Planned meals</div>
</section>

<section class="grid-2">
  <div class="card">
    <h2>Quick access</h2>
    <div class="quick-links">
      <a class="quick" href="<?= View::e(BASE) ?>/recipes"><span>🍳</span><strong>Browse recipes</strong><small>Add, edit and organise</small></a>
      <a class="quick" href="<?= View::e(BASE) ?>/recipes/create"><span>＋</span><strong>New recipe</strong><small>Save something delicious</small></a>
      <a class="quick" href="<?= View::e(BASE) ?>/meal-plans"><span>📅</span><strong>Weekly plans</strong><small>See your shopping list</small></a>
      <a class="quick" href="<?= View::e(BASE) ?>/profile"><span>👤</span><strong>My profile</strong><small>Account settings</small></a>
    </div>
  </div>

  <div class="card">
    <h2>Recent recipes</h2>
    <?php if (empty($recentRecipes)): ?>
      <p class="muted">No recipes yet. <a href="<?= View::e(BASE) ?>/recipes/create">Add your first one.</a></p>
    <?php else: ?>
      <ul class="list">
        <?php foreach ($recentRecipes as $r): ?>
          <li>
            <a href="<?= View::e(BASE) ?>/recipes/<?= (int)$r['recipe_id'] ?>"><?= View::e($r['title']) ?></a>
            <span class="badge <?= View::e(strtolower($r['category'])) ?>"><?= View::e($r['category']) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</section>

<section class="card">
  <h2>Recent meal plans</h2>
  <?php if (empty($recentPlans)): ?>
    <p class="muted">No meal plans yet.</p>
  <?php else: ?>
    <table>
      <thead><tr><th>Week starting</th><th>Meals</th><th>Notes</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($recentPlans as $p): ?>
          <tr>
            <td><?= View::e($p['week_start']) ?></td>
            <td><?= (int)$p['item_count'] ?></td>
            <td><?= View::e(mb_strimwidth((string)($p['notes'] ?? ''), 0, 60, '…')) ?></td>
            <td><a class="btn small ghost" href="<?= View::e(BASE) ?>/meal-plans/<?= (int)$p['plan_id'] ?>">Open</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>
