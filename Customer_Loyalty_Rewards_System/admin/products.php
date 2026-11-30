<?php
require_once __DIR__.'/../config/config.php';require_once __DIR__.'/../includes/helpers.php';require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){$name=trim($_POST['name']??'');$desc=trim($_POST['description']??'');if($name!==''){$s=$pdo->prepare('INSERT INTO products(name,description) VALUES(?,?)');$s->execute([$name,$desc]);flash('Product added.');}else flash('Product name is required.','error');redirect('admin/products.php');}
$rows=$pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();$pageTitle='Products';require __DIR__.'/../includes/header.php';?>
<div class="card"><h1>Products</h1><form method="post"><label>Product name</label><input name="name" required><label>Description</label><input name="description"><button>Add product</button></form></div>
<div class="card"><table><tr><th>ID</th><th>Name</th><th>Description</th></tr><?php foreach($rows as $r):?><tr><td><?=$r['id']?></td><td><?=e($r['name'])?></td><td><?=e($r['description'])?></td></tr><?php endforeach;?></table></div>
<?php require __DIR__.'/../includes/footer.php';?>
