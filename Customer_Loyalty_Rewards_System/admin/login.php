<?php
require_once __DIR__.'/../config/config.php';require_once __DIR__.'/../includes/helpers.php';
if($_SERVER['REQUEST_METHOD']==='POST'){$s=$pdo->prepare('SELECT * FROM admins WHERE email=?');$s->execute([strtolower(trim($_POST['email']??''))]);$a=$s->fetch();
 if($a && password_verify($_POST['password']??'',$a['password_hash'])){session_regenerate_id(true);$_SESSION['admin']=['id'=>$a['id'],'name'=>$a['name'],'email'=>$a['email']];redirect('admin/index.php');}flash('Invalid admin credentials.','error');}
$pageTitle='Admin Login';require __DIR__.'/../includes/header.php';?>
<div class="card"><h1>Admin Login</h1><form method="post"><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button>Login</button></form><small>Demo: admin@example.com / password</small></div>
<?php require __DIR__.'/../includes/footer.php';?>
