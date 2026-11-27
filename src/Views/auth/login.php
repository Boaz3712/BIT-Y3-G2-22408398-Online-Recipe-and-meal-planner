<?php
declare(strict_types=1);
use App\Support\View;
$old = $old ?? [];
$errors = $errors ?? [];
?>
<div class="auth-wrap">
  <section class="card auth-card">
    <h2>Log in</h2>
    <p class="muted">Sign in to plan your meals and generate shopping lists.</p>

    <?php if (!empty($errors)): ?>
      <ul class="errors">
        <?php foreach ($errors as $e): ?><li><?= View::e($e) ?></li><?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" action="<?= View::e(BASE) ?>/login">
      <?= $csrf ?>
      <label>Email
        <input type="email" name="email" required pattern=".+@gmail\.com" placeholder="name@gmail.com" value="<?= View::e($old['email'] ?? '') ?>">
      </label>
      <label>Password
        <input type="password" name="password" required>
      </label>
      <div class="actions">
        <button class="btn primary" type="submit">Log in</button>
        <a class="btn ghost" href="<?= View::e(BASE) ?>/register">Create account</a>
      </div>
    </form>

    <div class="demo-note">
      <strong>Demo accounts</strong><br>
      Member: <code>botest@gmail.com</code> / <code>Student123!</code><br>
      Admin: <code>admin@gmail.com</code> / <code>Admin123!</code>
    </div>
  </section>
</div>
