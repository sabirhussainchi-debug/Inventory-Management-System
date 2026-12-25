<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>InventoryPro</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php if (!empty($_SESSION['user'])): ?>
<nav>
  <b>📦 InventoryPro</b>
  <a href="?page=dashboard">Dashboard</a>
  <a href="?page=products">Products</a>
  <?php if (isAdmin()): ?><a href="?page=categories">Categories</a><?php endif ?>
  <a href="?page=orders">Orders</a>
  <?php if (isAdmin()): ?><a href="?page=admin">Admin</a><?php endif ?>
  <form method="post" action="?page=logout"><?= csrf() ?><button>Logout (<?= e($_SESSION['user']['name']) ?>)</button></form>
</nav>
<?php endif ?>
<main>
  <?php if (!empty($_SESSION['flash'])): ?>
    <p class="msg"><?= e($_SESSION['flash']) ?></p>
    <?php unset($_SESSION['flash']) ?>
  <?php endif ?>
  <?php if (!empty($error)): ?><p class="msg error"><?= e($error) ?></p><?php endif ?>
  <?= $content ?>
</main>
<script src="assets/app.js"></script>
</body>
</html>