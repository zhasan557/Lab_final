<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/helpers.php';
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= e(BASE_URL) ?>/assets/css/app.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark"><div class="container"><a class="navbar-brand" href="<?= e(BASE_URL) ?>/events/">Events</a><button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="nav"><div class="navbar-nav ms-auto"><a class="nav-link" href="<?= e(BASE_URL) ?>/events/">Upcoming events</a><a class="nav-link" href="<?= e(BASE_URL) ?>/admin/events.php">Admin</a></div></div></div></nav><main class="container py-4">
<?php if ($notice = take_flash()): ?><div class="alert alert-<?= e($notice['type']) ?>" role="alert"><?= e($notice['message']) ?></div><?php endif; ?>
