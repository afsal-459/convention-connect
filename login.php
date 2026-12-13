<?php
declare(strict_types=1); require_once __DIR__.'/config/config.php'; verify_csrf(); $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){ $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??''; $q=db()->prepare('SELECT id,name,email,password,role,active FROM users WHERE email=? LIMIT 1'); $q->execute([$email]); $user=$q->fetch();
if($user && (int)$user['active']===1 && password_verify($password,$user['password'])){ session_regenerate_id(true); unset($user['password'],$user['active']); $_SESSION['user']=$user; redirect('dashboard.php'); } $error='Invalid credentials or disabled account.'; }
require __DIR__.'/includes/header.php'; ?>
<section class="auth-card"><h1>Log in</h1><?php if($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="btn">Log in</button></form><p>New here? <a href="<?=e(BASE_URL)?>/register.php">Create an account</a></p></section>
<?php require __DIR__.'/includes/footer.php'; ?>