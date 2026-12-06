<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

$error = null;
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        $error = 'Your form expired. Please try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Email or password is incorrect.';
    } else {
        $stmt = db()->prepare('SELECT id, name, email, password, role, email_verified_at FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password'])) {
            $error = 'Email or password is incorrect.';
        } elseif ($user['email_verified_at'] === null) {
            $error = 'Verify your email before logging in. <a href="' . e(app_url('auth/resend-verification.php')) . '">Resend verification link</a>.';
        } else {
            login_user($user);
            header('Location: ' . app_url('dashboard/index.php'));
            exit;
        }
    }
}
$pageTitle = 'Log in';
require __DIR__ . '/../../includes/header.php';
?>
<section class="card shadow-sm auth-card"><div class="card-body p-4 p-md-5">
  <h1 class="h3 mb-4">Log in</h1>
  <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
  <form method="post"><?= csrf_field() ?><div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" type="email" name="email" id="email" autocomplete="email" required value="<?= e($email) ?>"></div>
  <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" type="password" name="password" id="password" autocomplete="current-password" required></div><button class="btn btn-primary w-100">Log in</button></form>
  <p class="mt-3 mb-0"><a href="<?= e(app_url('auth/resend-verification.php')) ?>">Resend verification</a></p>
</div></section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
