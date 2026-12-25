<?php $page_title = $page_title ?? 'JewelCart'; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?> | JewelCart</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= BASE_URL ?>/index.php">JewelCart<span>✦</span></a>
  <nav>
    <a href="<?= BASE_URL ?>/index.php">Home</a>
    <a href="<?= BASE_URL ?>/products.php">Jewelry</a>
    <?php if (is_logged_in()): ?>
      <a href="<?= BASE_URL ?>/orders.php">My Orders</a>
      <?php if (is_admin()): ?><a href="<?= BASE_URL ?>/admin/index.php">Admin</a><?php endif; ?>
      <a href="<?= BASE_URL ?>/logout.php">Logout (<?= e($_SESSION['user']['username']) ?>)</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>/login.php">Login</a>
      <a class="nav-cta" href="<?= BASE_URL ?>/register.php">Register</a>
    <?php endif; ?>
    <a class="cart" href="<?= BASE_URL ?>/cart.php">Bag (<?= cart_count() ?>)</a>
  </nav>
</header>
<main class="container">
