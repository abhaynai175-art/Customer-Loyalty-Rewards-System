<?php
require_once __DIR__.'/../config/config.php';require_once __DIR__.'/../includes/helpers.php';require_admin();
$customers=(int)$pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn();$codes=(int)$pdo->query("SELECT COUNT(*) FROM qr_codes WHERE status='unused'")->fetchColumn();$claimed=(int)$pdo->query("SELECT COUNT(*) FROM qr_codes WHERE status='used'")->fetchColumn();$coins=(int)$pdo->query('SELECT COALESCE(SUM(balance),0) FROM wallets')->fetchColumn();
$pageTitle='Admin Dashboard';require __DIR__.'/../includes/header.php';?>
<h1>Factory Admin Dashboard</h1><div class="grid">
<div class="card">Customers<div class="stat"><?=$customers?></div></div><div class="card">Unused QR codes<div class="stat"><?=$codes?></div></div><div class="card">Claimed QR codes<div class="stat"><?=$claimed?></div></div><div class="card">Coins in wallets<div class="stat"><?=$coins?></div></div></div>
<div class="grid"><a class="card" href="<?=BASE_URL?>/admin/products.php"><h3>Manage Products</h3></a><a class="card" href="<?=BASE_URL?>/admin/qr_codes.php"><h3>Generate QR Codes</h3></a><a class="card" href="<?=BASE_URL?>/admin/settings.php"><h3>Coin Settings</h3></a><a class="card" href="<?=BASE_URL?>/admin/rewards.php"><h3>Manage Rewards</h3></a><a class="card" href="<?=BASE_URL?>/admin/monitor.php"><h3>Monitor Activity</h3></a></div>
<?php require __DIR__.'/../includes/footer.php';?>
