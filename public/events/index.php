<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/event-functions.php';
$events = public_events(); $pageTitle = 'Upcoming events'; require __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-end mb-4"><div><h1 class="h2 mb-1">Upcoming events</h1><p class="text-muted mb-0">Find an event and check the remaining capacity.</p></div></div>
<?php if (!$events): ?><div class="alert alert-info">There are no upcoming events at the moment.</div><?php else: ?><div class="row g-4"><?php foreach ($events as $event): ?><div class="col-md-6 col-xl-4"><article class="card event-card"><div class="card-body d-flex flex-column"><div class="text-primary small fw-semibold mb-2"><?= e(date('D, M j, Y', strtotime($event['event_date']))) ?></div><h2 class="h5"><?= e($event['title']) ?></h2><p class="text-muted mb-3">Capacity: <?= (int)$event['capacity'] ?> · Available seats: <?= (int)$event['available_seats'] ?></p><a class="btn btn-outline-primary mt-auto" href="<?= e(BASE_URL) ?>/events/details.php?id=<?= (int)$event['id'] ?>">Event details</a></div></article></div><?php endforeach; ?></div><?php endif; ?>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
