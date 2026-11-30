<?php
require_once __DIR__.'/../config/config.php';require_once __DIR__.'/../includes/helpers.php';require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){$title=trim($_POST['title']??'');$cost=max(1,(int)($_POST['coin_cost']??1));$desc=trim($_POST['description']??'');if($title!==''){$s=$pdo->prepare('INSERT INTO rewards(title,description,coin_cost,active) VALUES(?,?,?,1)');$s->execute([$title,$desc,$cost]);flash('Reward added.');}redirect('admin/rewards.php');}
$rows=$pdo->query('SELECT * FROM rewards ORDER BY id DESC')->fetchAll();$pageTitle='Rewards Management';require __DIR__.'/../includes/header.php';?>
<div class="card"><h1>Add Reward / Discount</h1><form method="post"><label>Reward title</label><input name="title" required><label>Description</label><input name="description"><label>Coin cost</label><input type="number" name="coin_cost" min="1" required><button>Add reward</button></form></div>
<div class="card"><table><tr><th>Reward</th><th>Description</th><th>Cost</th><th>Active</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['title'])?></td><td><?=e($r['description'])?></td><td><?=$r['coin_cost']?></td><td><?=$r['active']?'Yes':'No'?></td></tr><?php endforeach;?></table></div>
<?php require __DIR__.'/../includes/footer.php';?>
