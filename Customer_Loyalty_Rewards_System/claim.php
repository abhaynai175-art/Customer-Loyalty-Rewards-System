<?php
require_once __DIR__.'/config/config.php';require_once __DIR__.'/includes/helpers.php';require_customer();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $token=strtoupper(trim($_POST['token']??''));$hash=hash('sha256',$token);$cid=customer()['id'];
 try{
  $pdo->beginTransaction();
  $s=$pdo->prepare('SELECT * FROM qr_codes WHERE token_hash=? FOR UPDATE');$s->execute([$hash]);$qr=$s->fetch();
  if(!$qr){$pdo->prepare('INSERT INTO fraud_logs(customer_id,attempted_hash,reason) VALUES(?,?,?)')->execute([$cid,$hash,'Invalid token']);$pdo->commit();flash('Invalid code. Please check the code inside your box.','error');}
  elseif($qr['status']==='used'){$pdo->prepare('INSERT INTO fraud_logs(customer_id,qr_code_id,attempted_hash,reason) VALUES(?,?,?,?)')->execute([$cid,$qr['id'],$hash,'Reused token']);$pdo->commit();flash('This code has already been used.','error');}
  else{
   $settings=$pdo->query('SELECT min_coins,max_coins FROM settings WHERE id=1')->fetch();$coins=random_int((int)$settings['min_coins'],(int)$settings['max_coins']);
   $pdo->prepare("UPDATE qr_codes SET status='used',claimed_by=?,claimed_at=NOW() WHERE id=?")->execute([$cid,$qr['id']]);
   $pdo->prepare('UPDATE wallets SET balance=balance+? WHERE customer_id=?')->execute([$coins,$cid]);
   $pdo->prepare("INSERT INTO coin_transactions(customer_id,qr_code_id,type,amount,note) VALUES(?,?,'credit',?,?)")->execute([$cid,$qr['id'],$coins,'Random box reward']);
   $pdo->commit();flash("Success! You received {$coins} coins.");
  }
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash('Could not claim this code. Please try again.','error');}
}
$pageTitle='Claim Coins';require __DIR__.'/includes/header.php';
?>
<div class="card"><h1>Claim Coins</h1><p>Enter the unique code printed inside your product box. Each code can be used once and does not expire.</p>
<form method="post"><label>Box QR token</label><input name="token" maxlength="64" required placeholder="Example: A1B2C3D4E5F60708"><button>Verify & Claim Coins</button></form>
<p class="muted">Camera scanning can be added later; manual code entry is included for this assignment demo.</p></div>
<?php require __DIR__.'/includes/footer.php'; ?>
