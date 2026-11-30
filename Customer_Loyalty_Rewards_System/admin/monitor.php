<?php
require_once __DIR__.'/../config/config.php';require_once __DIR__.'/../includes/helpers.php';require_admin();
$claims=$pdo->query("SELECT q.id,p.name product,c.name customer,q.claimed_at FROM qr_codes q JOIN products p ON p.id=q.product_id LEFT JOIN customers c ON c.id=q.claimed_by WHERE q.status='used' ORDER BY q.claimed_at DESC LIMIT 100")->fetchAll();
$fraud=$pdo->query('SELECT f.*,c.email FROM fraud_logs f LEFT JOIN customers c ON c.id=f.customer_id ORDER BY f.id DESC LIMIT 100')->fetchAll();
$red=$pdo->query('SELECT d.*,c.email,r.title FROM redemptions d JOIN customers c ON c.id=d.customer_id JOIN rewards r ON r.id=d.reward_id ORDER BY d.id DESC LIMIT 100')->fetchAll();
$pageTitle='Monitoring';require __DIR__.'/../includes/header.php';?>
<div class="card"><h1>QR Claims</h1><table><tr><th>Product</th><th>Customer</th><th>Claimed at</th></tr><?php foreach($claims as $r):?><tr><td><?=e($r['name'])?></td><td><?=e($r['customer']??'')?></td><td><?=e($r['claimed_at']??'')?></td></tr><?php endforeach;?></table></div>
<div class="card"><h2>Fraud / Invalid Attempts</h2><table><tr><th>Customer</th><th>Reason</th><th>Time</th></tr><?php foreach($fraud as $f):?><tr><td><?=e($f['email']??'Unknown')?></td><td><?=e($f['reason'])?></td><td><?=e($f['created_at'])?></td></tr><?php endforeach;?></table></div>
<div class="card"><h2>Redemptions</h2><table><tr><th>Customer</th><th>Reward</th><th>Voucher</th><th>Coins</th></tr><?php foreach($red as $d):?><tr><td><?=e($d['email'])?></td><td><?=e($d['title'])?></td><td><?=e($d['voucher_code'])?></td><td><?=$d['coins_spent']?></td></tr><?php endforeach;?></table></div>
<?php require __DIR__.'/../includes/footer.php';?>
