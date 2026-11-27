<?php
declare(strict_types=1);
use App\Support\View;

$errors = $errors ?? [];
$editing = !empty($plan);
$action = $editing
    ? BASE . '/meal-plans/' . (int)$plan['plan_id'] . '/update'
    : BASE . '/meal-plans';
$week = $data['week_start'] ?? date('Y-m-d', strtotime('next Monday'));
?>
<section class="page-head">
  <div><h2><?= View::e($title) ?></h2><p class="muted">Choose the Monday your week begins.</p></div>
</section>

<section class="card">
  <?php if (!empty($errors)): ?>
    <ul class="errors">
      <?php foreach ($errors as $e): ?><li><?= View::e($e) ?></li><?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <form method="post" action="<?= View::e($action) ?>">
    <?= $csrf ?>
    <label>Week starting
      <input type="date" name="week_start" required value="<?= View::e($week) ?>">
    </label>
    <label>Notes
      <textarea name="notes" rows="4" maxlength="2000" placeholder="e.g. Prep lunches on Sunday"><?= View::e($data['notes'] ?? '') ?></textarea>
    </label>
    <div class="actions">
      <button class="btn primary" type="submit"><?= $editing ? 'Save changes' : 'Create plan' ?></button>
      <a class="btn ghost" href="<?= View::e(BASE) ?>/meal-plans">Cancel</a>
    </div>
  </form>
</section>
