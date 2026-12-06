<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

$success = false;
$message = 'This verification link is invalid, expired, or has already been used.';
$token = (string) ($_GET['token'] ?? '');
if (preg_match('/^[a-f0-9]{64}$/D', $token)) {
    $stmt = db()->prepare('SELECT id FROM users WHERE verification_token = :token AND email_verified_at IS NULL AND verification_expires_at > UTC_TIMESTAMP(6) LIMIT 1');
    $stmt->execute(['token' => hash('sha256', $token)]);
    $user = $stmt->fetch();
    if ($user) {
        $update = db()->prepare('UPDATE users SET email_verified_at = UTC_TIMESTAMP(6), verification_token = NULL, verification_expires_at = NULL, updated_at = UTC_TIMESTAMP() WHERE id = :id AND verification_token = :token AND email_verified_at IS NULL AND verification_expires_at > UTC_TIMESTAMP(6)');
        $update->execute(['id' => $user['id'], 'token' => hash('sha256', $token)]);
        if ($update->rowCount() === 1) {
            $success = true;
            $message = 'Your email is verified. You can now log in.';
        }
    }
}
$pageTitle = 'Email verification';
require __DIR__ . '/../../includes/header.php';
?>
<section class="card shadow-sm auth-card"><div class="card-body p-4 p-md-5">
  <h1 class="h3">Email verification</h1>
  <div class="alert alert-<?= $success ? 'success' : 'danger' ?> mt-3"><?= e($message) ?></div>
  <?php if ($success): ?><a class="btn btn-primary" href="<?= e(app_url('auth/login.php')) ?>">Log in</a>
  <?php else: ?><a class="btn btn-outline-primary" href="<?= e(app_url('auth/resend-verification.php')) ?>">Request a new link</a><?php endif; ?>
</div></section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
