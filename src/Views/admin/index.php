<?php
declare(strict_types=1);
use App\Support\View;
?>
<section class="page-head">
  <div><h2>Administration</h2><p class="muted">Overview of accounts and recipes. Role checks are enforced on the server.</p></div>
</section>

<section class="stats">
  <div class="stat"><div class="num"><?= (int)($stats['users'] ?? 0) ?></div>Users</div>
  <div class="stat"><div class="num"><?= (int)($stats['recipes'] ?? 0) ?></div>Recipes</div>
  <div class="stat"><div class="num"><?= (int)($stats['plans'] ?? 0) ?></div>Meal plans</div>
</section>

<section class="card">
  <h2>Registered users</h2>
  <div class="table-scroll">
    <table>
      <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Joined</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach (($users ?? []) as $u): ?>
          <tr>
            <td><?= (int)$u['user_id'] ?></td>
            <td><?= View::e($u['username']) ?></td>
            <td><?= View::e($u['email']) ?></td>
            <td><span class="badge <?= $u['role'] === 'admin' ? 'danger' : 'active' ?>"><?= View::e($u['role']) ?></span></td>
            <td><?= View::e($u['created_at']) ?></td>
            <td>
              <?php if ((int)$u['user_id'] !== (int)($_SESSION['user']['user_id'] ?? 0)): ?>
                <form method="post" action="<?= View::e(BASE) ?>/admin/users/<?= (int)$u['user_id'] ?>/delete" class="delete-form" data-title="<?= View::e($u['username']) ?>">
                  <?= $csrf ?>
                  <button class="btn small danger" type="submit">Delete</button>
                </form>
              <?php else: ?>
                <span class="muted small-text">Current user</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<section class="card">
  <h2>All recipes</h2>
  <div class="table-scroll">
    <table>
      <thead><tr><th>ID</th><th>Title</th><th>Owner</th><th>Category</th><th></th></tr></thead>
      <tbody>
        <?php if (empty($recipes)): ?>
          <tr><td colspan="5" class="muted">No recipes yet.</td></tr>
        <?php else: ?>
          <?php foreach ($recipes as $r): ?>
            <tr>
              <td><?= (int)$r['recipe_id'] ?></td>
              <td><?= View::e($r['title']) ?></td>
              <td><?= View::e($r['username']) ?></td>
              <td><span class="badge <?= View::e(strtolower($r['category'])) ?>"><?= View::e($r['category']) ?></span></td>
              <td>
                <form method="post" action="<?= View::e(BASE) ?>/admin/recipes/<?= (int)$r['recipe_id'] ?>/delete" class="delete-form" data-title="<?= View::e($r['title']) ?>">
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
