<?php
declare(strict_types=1);
use App\Support\View;
$old = $old ?? [];
$errors = $errors ?? [];
?>
<div class="auth-wrap">
  <section class="card auth-card">
    <h2>Create account</h2>
    <p class="muted">Save recipes and organise your week in one place.</p>

    <?php if (!empty($errors)): ?>
      <ul class="errors">
        <?php foreach ($errors as $e): ?><li><?= View::e($e) ?></li><?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" action="<?= View::e(BASE) ?>/register">
      <?= $csrf ?>
      <label>Username
        <input name="username" required minlength="3" maxlength="50" value="<?= View::e($old['username'] ?? '') ?>">
      </label>
      <label>Email
        <input type="email" name="email" required pattern=".+@gmail\.com" placeholder="name@gmail.com" value="<?= View::e($old['email'] ?? '') ?>">
      </label>
      <label>Password
        <input type="password" name="password" required minlength="8">
      </label>
      <label>Confirm password
        <input type="password" name="confirm_password" required minlength="8">
      </label>
      <div class="actions">
        <button class="btn primary" type="submit">Register</button>
        <a class="btn ghost" href="<?= View::e(BASE) ?>/login">Back to login</a>
      </div>
    </form>
  </section>
</div>
