<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/event-functions.php';

$upcomingEvents = public_events();
$pageTitle = 'Welcome';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="hero-panel p-4 p-md-5 mb-4 rounded-4">
  <div class="row align-items-center g-4">
    <div class="col-lg-8">
      <p class="text-uppercase fw-semibold small mb-2">Events, made easy</p>
      <h1 class="display-5 fw-bold">Find your next event.</h1>
      <p class="lead mb-0">Browse upcoming events, check availability, and manage attendance in one place.</p>
    </div>
    <div class="col-lg-4 text-lg-end"><a class="btn btn-light btn-lg" href="<?= e(app_url('events/')) ?>">Browse events</a></div>
  </div>
</section>
<div class="d-flex justify-content-between align-items-end mb-3">
  <div><h2 class="h3 mb-1">Upcoming events</h2><p class="text-muted mb-0">See what is coming up.</p></div>
  <a href="<?= e(app_url('events/')) ?>">View all</a>
</div>
<?php if (!$upcomingEvents): ?>
  <div class="alert alert-info">There are no upcoming events yet.</div>
<?php else: ?>
  <div class="row g-3">
    <?php foreach (array_slice($upcomingEvents, 0, 3) as $event): ?>
      <div class="col-md-6 col-xl-4"><article class="card event-card"><div class="card-body d-flex flex-column">
        <div class="text-primary small fw-semibold mb-2"><?= e(date('D, M j, Y', strtotime($event['event_date']))) ?></div>
        <h3 class="h5"><?= e($event['title']) ?></h3>
        <p class="text-muted">Available seats: <?= (int) $event['available_seats'] ?></p>
        <a class="btn btn-outline-primary mt-auto" href="<?= e(app_url('events/details.php?id=' . (int) $event['id'])) ?>">Event details</a>
      </div></article></div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
