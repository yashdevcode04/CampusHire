<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $url): never { header('Location: ' . $url); exit; }
function flash(string $message, string $type = 'success'): void { $_SESSION['flash'] = ['message' => $message, 'type' => $type]; }
function take_flash(): ?array { $item = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $item; }
function require_login(): void { if (empty($_SESSION['user_id'])) { flash('Please log in to continue.', 'error'); redirect('login.php'); } }
function require_admin(): void { if (($_SESSION['role'] ?? '') !== 'admin') { flash('Administrator access is required.', 'error'); redirect('login.php'); } }
function current_user_name(): string { return (string)($_SESSION['name'] ?? ''); }
function csrf_token(): string { return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32)); }
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(csrf_token(), (string)($_POST['csrf_token'] ?? ''))) {
        http_response_code(400); exit('Invalid form token. Please go back and try again.');
    }
}
function layout_header(string $title): void {
    $user = !empty($_SESSION['user_id']); $admin = ($_SESSION['role'] ?? '') === 'admin';
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title) ?> | CampusHire</title><link rel="stylesheet" href="assets/style.css"><script defer src="assets/app.js"></script></head><body>
    <header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">C</span> CampusHire</a><button class="nav-toggle" type="button" aria-label="Toggle menu" onclick="document.querySelector('.nav-links').classList.toggle('open')">☰</button><nav class="nav-links"><a href="index.php">Home</a><a href="jobs.php">Jobs</a><?php if ($user): ?><a href="<?= $admin ? 'admin.php' : 'dashboard.php' ?>"><?= $admin ? 'Admin' : 'Dashboard' ?></a><a href="logout.php">Logout</a><?php else: ?><a href="login.php">Login</a><a class="nav-cta" href="register.php">Register</a><?php endif; ?></nav></header><main class="container">
    <?php if ($notice = take_flash()): ?><div class="alert <?= e($notice['type']) ?>" role="status"><?= e($notice['message']) ?></div><?php endif; ?>
    <?php
}
function layout_footer(): void { ?></main><footer class="footer"><div class="container footer-inner"><span>© <?= date('Y') ?> CampusHire</span><span>Connecting campus talent with opportunity.</span></div></footer></body></html><?php }
function csrf_field(): void { echo '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">'; }
