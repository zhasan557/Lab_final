<?php
require_once __DIR__ . '/../../config/config.php'; require_once __DIR__ . '/../../includes/session.php'; require_once __DIR__ . '/../../includes/helpers.php'; require_once __DIR__ . '/../../includes/event-functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT); $event = $id ? event_row($id) : null;
if (!$event || $event['status'] !== 'active' || $event['event_date'] < date('Y-m-d')) { http_response_code(404); $event = null; }
if ($event) { $s=db()->prepare("SELECT COUNT(*) FROM registrations WHERE event_id=? AND status='confirmed'"); $s->execute([(int)$id]); $confirmed=(int)$s->fetchColumn(); $available=max(0,(int)$event['capacity']-$confirmed); }
$pageTitle = $event['title'] ?? 'Event not found'; require __DIR__ . '/../../includes/header.php';
?>
<?php if (!$event): ?><div class="alert alert-warning">This event is unavailable.</div><a href="<?= e(BASE_URL) ?>/events/">Back to events</a><?php else: ?><a href="<?= e(BASE_URL) ?>/events/" class="text-decoration-none">← All events</a><article class="card mt-3"><div class="card-body p-4"><p class="text-primary fw-semibold"><?= e(date('l, F j, Y', strtotime($event['event_date']))) ?></p><h1><?= e($event['title']) ?></h1><p>Capacity: <?= (int)$event['capacity'] ?></p><p>Available seats: <?= $available ?></p></div></article><?php endif; ?>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
