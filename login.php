<?php
require_once __DIR__ . '/functions.php'; verify_csrf(); $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email=strtolower(trim((string)($_POST['email']??''))); $password=(string)($_POST['password']??'');
    $stmt=$pdo->prepare('SELECT id,name,email,password,role FROM users WHERE email=? LIMIT 1'); $stmt->execute([$email]); $user=$stmt->fetch();
    if ($user && password_verify($password,$user['password'])) { session_regenerate_id(true); $_SESSION['user_id']=(int)$user['id']; $_SESSION['name']=$user['name']; $_SESSION['role']=$user['role']; redirect($user['role']==='admin'?'admin.php':'dashboard.php'); }
    $error='Email or password is incorrect.';
}
layout_header('Log in'); ?>
<div class="auth-wrap"><section class="auth-card"><span class="eyebrow">GOOD TO HAVE YOU BACK</span><h1>Log in to CampusHire</h1><p class="muted">Access your opportunities and applications.</p><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form method="post" class="form-stack"><?php csrf_field(); ?><label>Email address<input type="email" name="email" required autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="button primary full" type="submit">Log in</button></form><p class="form-foot">New to CampusHire? <a href="register.php">Create an account</a></p><p class="demo-hint">Demo admin: <strong>admin@campushire.test</strong> / <strong>admin123</strong></p></section></div>
<?php layout_footer(); ?>
