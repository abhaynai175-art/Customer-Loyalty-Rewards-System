<?php
require_once __DIR__.'/../config/config.php';require_once __DIR__.'/../includes/helpers.php';require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){$min=max(1,(int)$_POST['min_coins']);$max=max($min,(int)$_POST['max_coins']);$s=$pdo->prepare('UPDATE settings SET min_coins=?,max_coins=? WHERE id=1');$s->execute([$min,$max]);flash('Coin range updated.');redirect('admin/settings.php');}
$settings=$pdo->query('SELECT * FROM settings WHERE id=1')->fetch();$pageTitle='Coin Settings';require __DIR__.'/../includes/header.php';?>
<div class="card"><h1>Random Coin Allocation</h1><form method="post"><label>Minimum coins</label><input type="number" name="min_coins" min="1" value="<?=$settings['min_coins']?>" required><label>Maximum coins</label><input type="number" name="max_coins" min="1" value="<?=$settings['max_coins']?>" required><button>Save range</button></form><p>For every successful claim, the server randomly selects an integer in this inclusive range.</p></div>
<?php require __DIR__.'/../includes/footer.php';?>
