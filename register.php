<?php
require_once __DIR__ . '/functions.php'; verify_csrf();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['name'] ?? '')); $email = strtolower(trim((string)($_POST['email'] ?? ''))); $password = (string)($_POST['password'] ?? '');
    if ($name === '' || mb_strlen($name) > 100) $errors[] = 'Enter your name (up to 100 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if (!$errors) {
        try { $stmt = $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,"student")'); $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]); session_regenerate_id(true); $_SESSION['user_id']=(int)$pdo->lastInsertId(); $_SESSION['name']=$name; $_SESSION['role']='student'; redirect('dashboard.php'); }
        catch (PDOException $e) { if ($e->getCode()==='23000') $errors[]='That email is already registered.'; else throw $e; }
    }
}
layout_header('Create account'); ?>
<div class="auth-wrap"><section class="auth-card"><span class="eyebrow">START YOUR CAREER JOURNEY</span><h1>Create your account</h1><p class="muted">Register as a student to explore and apply for roles.</p><?php if ($errors): ?><div class="alert error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?><form method="post" class="form-stack"><?php csrf_field(); ?><label>Full name<input name="name" required maxlength="100" autocomplete="name" value="<?= e($_POST['name'] ?? '') ?>"></label><label>Email address<input type="email" name="email" required autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>"></label><label>Password<input type="password" name="password" required minlength="8" autocomplete="new-password"><small>Use at least 8 characters.</small></label><button class="button primary full" type="submit">Create account</button></form><p class="form-foot">Already registered? <a href="login.php">Log in</a></p></section></div>
<?php layout_footer(); ?>
