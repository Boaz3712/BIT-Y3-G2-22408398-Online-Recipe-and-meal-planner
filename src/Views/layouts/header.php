<?php
declare(strict_types=1);
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= View::e($title ?? 'Food & Meal Planner') ?></title>
  <link rel="stylesheet" href="<?= View::e(BASE) ?>/assets/style.css">
  <script>window.APP_BASE = <?= json_encode(BASE) ?>;</script>
</head>
<body>

<header class="topbar">
  <a class="brand" href="<?= View::e(BASE) ?>/"><span class="brand-mark">FM</span> Food &amp; Meal Planner</a>
  <nav>
    <?php if (Auth::check()): ?>
      <a href="<?= View::e(BASE) ?>/dashboard">Dashboard</a>
      <a href="<?= View::e(BASE) ?>/recipes">Recipes</a>
      <a href="<?= View::e(BASE) ?>/meal-plans">Meal Plans</a>
      <a href="<?= View::e(BASE) ?>/profile">Profile</a>
      <?php if (Auth::isAdmin()): ?>
        <a href="<?= View::e(BASE) ?>/admin">Admin</a>
      <?php endif; ?>
      <span class="nav-user"><?= View::e(Auth::user()['username'] ?? '') ?></span>
      <form method="post" action="<?= View::e(BASE) ?>/logout" class="inline-form">
        <?= $csrf ?? Csrf::field() ?>
        <button class="btn small ghost" type="submit">Log out</button>
      </form>
    <?php else: ?>
      <a href="<?= View::e(BASE) ?>/login">Log in</a>
      <a href="<?= View::e(BASE) ?>/register">Register</a>
    <?php endif; ?>
  </nav>
</header>

<main>
  <?php if (!empty($flash)): ?>
    <div class="flash <?= View::e($flash['type']) ?>"><?= View::e($flash['message']) ?></div>
  <?php endif; ?>
