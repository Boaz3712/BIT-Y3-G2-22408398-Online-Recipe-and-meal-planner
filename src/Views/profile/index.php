<?php
declare(strict_types=1);
use App\Support\View;
$old = $old ?? [];
$errors = $errors ?? [];
?>
<section class="page-head">
  <div><h2>My profile</h2><p class="muted">Member since <?= View::e($user['created_at'] ?? '') ?></p></div>
  <span class="pill"><?= View::e(ucfirst((string)($user['role'] ?? ''))) ?></span>
</section>

<section class="card">
  <?php if (!empty($errors)): ?>
    <ul class="errors">
      <?php foreach ($errors as $e): ?><li><?= View::e($e) ?></li><?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <form method="post" action="<?= View::e(BASE) ?>/profile">
    <?= $csrf ?>
    <label>Username
      <input name="username" required minlength="3" maxlength="50" value="<?= View::e($old['username'] ?? $user['username'] ?? '') ?>">
    </label>
    <label>Email
      <input type="email" name="email" required pattern=".+@gmail\.com" placeholder="name@gmail.com" value="<?= View::e($old['email'] ?? $user['email'] ?? '') ?>">
    </label>

    <fieldset class="password-box">
      <legend>Change password (optional)</legend>
      <label>Current password
        <input type="password" name="current_password" autocomplete="current-password">
      </label>
      <label>New password
        <input type="password" name="new_password" minlength="8" autocomplete="new-password">
      </label>
      <label>Confirm new password
        <input type="password" name="confirm_password" minlength="8" autocomplete="new-password">
      </label>
    </fieldset>

    <div class="actions">
      <button class="btn primary" type="submit">Save profile</button>
    </div>
  </form>
</section>
