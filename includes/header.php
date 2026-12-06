<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/csrf.php';
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= e(app_url('assets/css/app.css')) ?>" rel="stylesheet"></head><body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark"><div class="container">
  <a class="navbar-brand" href="<?= e(app_url('index.php')) ?>">Event Registration</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-nav" aria-controls="main-nav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="main-nav"><div class="navbar-nav ms-auto align-items-lg-center">
    <a class="nav-link" href="<?= e(app_url('events/')) ?>">Upcoming events</a>
    <?php if (is_logged_in() && current_user()['role'] === 'admin'): ?><a class="nav-link" href="<?= e(app_url('admin/events.php')) ?>">Admin</a><?php endif; ?>
    <?php if (is_logged_in()): ?>
      <a class="nav-link" href="<?= e(app_url('dashboard/index.php')) ?>">Dashboard</a>
      <span class="navbar-text px-lg-2">Hi, <?= e(current_user()['name']) ?></span>
      <form method="post" action="<?= e(app_url('auth/logout.php')) ?>" class="d-inline"><?= csrf_field() ?><button class="btn btn-outline-light btn-sm ms-lg-2">Log out</button></form>
    <?php else: ?>
      <a class="nav-link" href="<?= e(app_url('auth/login.php')) ?>">Log in</a>
      <a class="nav-link" href="<?= e(app_url('auth/register.php')) ?>">Register</a>
    <?php endif; ?>
  </div></div>
</div></nav><main class="container py-4">
<?php if ($notice = take_flash()): ?><div class="alert alert-<?= e($notice['type']) ?>" role="alert"><?= e($notice['message']) ?></div><?php endif; ?>
