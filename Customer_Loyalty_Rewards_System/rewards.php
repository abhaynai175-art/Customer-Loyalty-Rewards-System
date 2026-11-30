<?php
require_once __DIR__.'/config/config.php';require_once __DIR__.'/includes/helpers.php';require_customer();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $rid=(int)($_POST['reward_id']??0);$cid=customer()['id'];
 try{$pdo->beginTransaction();
  $s=$pdo->prepare('SELECT * FROM rewards WHERE id=? AND active=1 FOR UPDATE');$s->execute([$rid]);$r=$s->fetch();
  $w=$pdo->prepare('SELECT balance FROM wallets WHERE customer_id=? FOR UPDATE');$w->execute([$cid]);$balance=(int)$w->fetchColumn();
  if(!$r) { $pdo->rollBack();flash('Reward is unavailable.','error');}
  elseif($balance<(int)$r['coin_cost']){$pdo->rollBack();flash('You do not have enough coins.','error');}
  else{$pdo->prepare('UPDATE wallets SET balance=balance-? WHERE customer_id=?')->execute([$r['coin_cost'],$cid]);$code='VCH-'.strtoupper(bin2hex(random_bytes(5)));
   $pdo->prepare('INSERT INTO redemptions(customer_id,reward_id,voucher_code,coins_spent) VALUES(?,?,?,?)')->execute([$cid,$rid,$code,$r['coin_cost']]);
   $pdo->prepare("INSERT INTO coin_transactions(customer_id,type,amount,note) VALUES(?,'debit',?,?)")->execute([$cid,-$r['coin_cost'],'Redeemed: '.$r['title']]);
   $pdo->commit();flash("Voucher created: {$code}");
  }
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash('Redemption failed. Please retry.','error');}
}
$rewards=$pdo->query('SELECT * FROM rewards WHERE active=1 ORDER BY coin_cost')->fetchAll();
$s=$pdo->prepare('SELECT d.*,r.title FROM redemptions d JOIN rewards r ON r.id=d.reward_id WHERE d.customer_id=? ORDER BY d.id DESC');$s->execute([customer()['id']]);$vouchers=$s->fetchAll();
$pageTitle='Rewards';require __DIR__.'/includes/header.php';
?>
<h1>Rewards Catalogue</h1><div class="grid"><?php foreach($rewards as $r):?><div class="card"><h3><?=e($r['title'])?></h3><p><?=e($r['description'])?></p><strong><?= (int)$r['coin_cost']?> coins</strong><form method="post"><input type="hidden" name="reward_id" value="<?=(int)$r['id']?>"><button>Redeem</button></form></div><?php endforeach;?><?php if(!$rewards):?><div class="card">No rewards available currently.</div><?php endif;?></div>
<div class="card"><h2>My Vouchers</h2><table><tr><th>Voucher</th><th>Reward</th><th>Coins spent</th><th>Date</th></tr><?php foreach($vouchers as $v):?><tr><td><?=e($v['voucher_code'])?></td><td><?=e($v['title'])?></td><td><?=(int)$v['coins_spent']?></td><td><?=e($v['created_at'])?></td></tr><?php endforeach;?></table></div>
<?php require __DIR__.'/includes/footer.php'; ?>
