<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/verification.php';

$errors = [];
$name = '';
$email = '';
$verificationLink = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) $errors[] = 'Your form expired. Please try again.';
    $nameLength = preg_match_all('/./us', $name);
    if ($name === '' || $nameLength === false || $nameLength > 150) $errors[] = 'Enter a name up to 150 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 8 || strlen($password) > 4096) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        try {
            $stmt = db()->prepare('INSERT INTO users (name, email, password, role, email_verified_at, verification_token, verification_expires_at, created_at, updated_at) VALUES (:name, :email, :password, \'user\', NULL, NULL, NULL, UTC_TIMESTAMP(), UTC_TIMESTAMP())');
            $stmt->execute(['name' => $name, 'email' => $email, 'password' => password_hash($password, PASSWORD_DEFAULT)]);
            $token = issue_verification_token((int) db()->lastInsertId());
            $verificationLink = verification_url($token);
            deliver_verification_link($email, $verificationLink);
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') $errors[] = 'An account with that email already exists.';
            else throw $ex;
        }
    }
}
$pageTitle = 'Create account';
require __DIR__ . '/../../includes/header.php';
?>
<section class="card shadow-sm auth-card"><div class="card-body p-4 p-md-5">
  <h1 class="h3 mb-4">Create your account</h1>
  <?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
  <?php if ($verificationLink): ?>
    <div class="alert alert-success">Account created. Verify your email within 30 seconds using this link:</div>
    <p class="verification-link"><a href="<?= e($verificationLink) ?>"><?= e($verificationLink) ?></a></p>
    <p class="small text-muted">The local development link is also written to the PHP/Apache error log. You cannot log in until verification succeeds.</p>
    <a href="<?= e(app_url('auth/login.php')) ?>">Continue to login</a>
  <?php else: ?>
  <form method="post" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label" for="name">Full name</label><input class="form-control" id="name" name="name" maxlength="150" autocomplete="name" required value="<?= e($name) ?>"></div>
    <div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" type="email" id="email" name="email" maxlength="254" autocomplete="email" required value="<?= e($email) ?>"></div>
    <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" type="password" id="password" name="password" minlength="8" autocomplete="new-password" required></div>
    <div class="mb-3"><label class="form-label" for="confirm_password">Confirm password</label><input class="form-control" type="password" id="confirm_password" name="confirm_password" minlength="8" autocomplete="new-password" required></div>
    <button class="btn btn-primary w-100">Register</button>
  </form>
  <p class="mt-3 mb-0">Already registered? <a href="<?= e(app_url('auth/login.php')) ?>">Log in</a></p>
  <?php endif; ?>
</div></section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
