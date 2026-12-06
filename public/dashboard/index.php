<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="card"><div class="card-body"><h1 class="h3">Welcome, <?= e(current_user()['name']) ?></h1><p>You are signed in as <strong><?= e(current_user()['role']) ?></strong>.</p>
<?php if (current_user()['role'] === 'admin'): ?><p class="text-success">Admin access is active.</p><?php endif; ?></div></div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
