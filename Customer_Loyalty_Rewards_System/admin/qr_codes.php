<?php
require_once __DIR__.'/../config/config.php';require_once __DIR__.'/../includes/helpers.php';require_admin();
$products=$pdo->query('SELECT * FROM products ORDER BY name')->fetchAll();$generated=[];
if($_SERVER['REQUEST_METHOD']==='POST'){$pid=(int)($_POST['product_id']??0);$qty=max(1,min(100,(int)($_POST['quantity']??1)));$check=$pdo->prepare('SELECT id FROM products WHERE id=?');$check->execute([$pid]);
 if($check->fetch()){$ins=$pdo->prepare('INSERT INTO qr_codes(product_id,token_hash,status) VALUES(?,?,"unused")');for($i=0;$i<$qty;$i++){$token=new_token();$ins->execute([$pid,hash('sha256',$token)]);$generated[]=$token;}$_SESSION['generated_tokens']=$generated;flash('Codes generated. Copy/print them now; plaintext is shown only once.');redirect('admin/qr_codes.php');}}
$generated=$_SESSION['generated_tokens']??[];unset($_SESSION['generated_tokens']);
$pageTitle='QR Codes';require __DIR__.'/../includes/header.php';?>
<div class="card"><h1>Generate Box QR Tokens</h1><p>Tokens do not expire. Each can be claimed once. Copy the generated values now; only hashes are stored.</p><form method="post"><label>Product</label><select name="product_id" required><?php foreach($products as $p):?><option value="<?=$p['id']?>"><?=e($p['name'])?></option><?php endforeach;?></select><label>Quantity (1–100)</label><input type="number" name="quantity" min="1" max="100" value="10" required><button>Generate tokens</button></form></div>
<?php if($generated):?><div class="card"><h2>New tokens — save/print now</h2><?php foreach($generated as $t):?><p><code><?=e($t)?></code></p><?php endforeach;?></div><?php endif;?>
<?php require __DIR__.'/../includes/footer.php';?>
