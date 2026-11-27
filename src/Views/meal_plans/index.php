<?php
declare(strict_types=1);
use App\Support\View;
?>
<section class="page-head">
  <div><h2>Weekly meal plans</h2><p class="muted">Plan once, shop once.</p></div>
  <a class="btn primary" href="<?= View::e(BASE) ?>/meal-plans/create">+ New plan</a>
</section>

<section class="card">
  <?php if (empty($plans)): ?>
    <p class="muted">No meal plans yet. <a href="<?= View::e(BASE) ?>/meal-plans/create">Create your first plan.</a></p>
  <?php else: ?>
    <table>
      <thead><tr><th>Week starting</th><th>Meals</th><th>Notes</th><th>Created</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($plans as $p): ?>
          <tr>
            <td><a href="<?= View::e(BASE) ?>/meal-plans/<?= (int)$p['plan_id'] ?>"><?= View::e($p['week_start']) ?></a></td>
            <td><?= (int)$p['item_count'] ?></td>
            <td><?= View::e(mb_strimwidth((string)($p['notes'] ?? ''), 0, 60, '…')) ?></td>
            <td><?= View::e($p['created_at']) ?></td>
            <td class="row-actions">
              <a class="btn small ghost" href="<?= View::e(BASE) ?>/meal-plans/<?= (int)$p['plan_id'] ?>">Open</a>
              <a class="btn small ghost" href="<?= View::e(BASE) ?>/meal-plans/<?= (int)$p['plan_id'] ?>/edit">Edit</a>
              <form method="post" action="<?= View::e(BASE) ?>/meal-plans/<?= (int)$p['plan_id'] ?>/delete" class="delete-form" data-title="the plan for <?= View::e($p['week_start']) ?>">
                <?= $csrf ?>
                <button class="btn small danger" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>
