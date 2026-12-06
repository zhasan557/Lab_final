<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/verification.php';

$errors = [];
$link = null;
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) $errors[] = 'Your form expired. Please try again.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!$errors) {
        $stmt = db()->prepare('SELECT id FROM users WHERE email = :email AND email_verified_at IS NULL LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        // Same public response whether or not the address exists, to limit account enumeration.
        if ($user) {
            $token = issue_verification_token((int) $user['id']);
            $link = verification_url($token);
            deliver_verification_link($email, $link);
        }
    }
}
$pageTitle = 'Resend verification';
require __DIR__ . '/../../includes/header.php';
?>
<section class="card shadow-sm auth-card"><div class="card-body p-4 p-md-5">
  <h1 class="h3 mb-3">Resend verification</h1>
  <?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
  <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$errors): ?>
    <div class="alert alert-info">If that address has an unverified account, a fresh link has been issued. It expires after 30 seconds.</div>
    <?php if ($link): ?><p>Local development link:</p><p class="verification-link"><a href="<?= e($link) ?>"><?= e($link) ?></a></p><?php endif; ?>
  <?php endif; ?>
  <form method="post"><?= csrf_field() ?><div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" type="email" name="email" id="email" required value="<?= e($email) ?>"></div><button class="btn btn-primary">Send new link</button></form>
</div></section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
