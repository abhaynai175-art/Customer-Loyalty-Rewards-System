<?php require_once __DIR__ . '/helpers.php'; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? APP_NAME) ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= BASE_URL ?>/index.php">Loyalty Rewards</a>
  <nav>
    <?php if (customer()): ?>
      <a href="<?= BASE_URL ?>/dashboard.php">Dashboard</a>
      <a href="<?= BASE_URL ?>/claim.php">Claim Coins</a>
      <a href="<?= BASE_URL ?>/rewards.php">Rewards</a>
      <a href="<?= BASE_URL ?>/logout.php">Logout</a>
    <?php elseif (admin()): ?>
      <a href="<?= BASE_URL ?>/admin/index.php">Admin</a>
      <a href="<?= BASE_URL ?>/logout.php">Logout</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>/register.php">Register</a>
      <a href="<?= BASE_URL ?>/login.php">Customer Login</a>
      <a href="<?= BASE_URL ?>/admin/login.php">Admin</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php show_flash(); ?>
