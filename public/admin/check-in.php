<?php
require_once __DIR__ . '/../../config/config.php'; require_once __DIR__ . '/../../includes/session.php'; require_once __DIR__ . '/../../includes/csrf.php'; require_once __DIR__ . '/../../includes/helpers.php'; require_once __DIR__ . '/../../includes/event-functions.php'; require_event_admin();
$events=db()->query('SELECT id,title,event_date,status FROM events ORDER BY event_date DESC')->fetchAll(); $message=''; $kind=''; $ticket=''; $eventId=''; $attendee=null;
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf(); $ticket=trim((string)($_POST['ticket_code']??'')); $eventId=(string)($_POST['event_id']??''); $eid=filter_var($eventId,FILTER_VALIDATE_INT);
    if($ticket===''||!$eid){$kind='danger';$message='Choose an event and enter a ticket code.';}
    else {
        $pdo=db();
        try {
            $pdo->beginTransaction();
            $q=$pdo->prepare("SELECT r.id,r.status,r.checked_in_at,r.ticket_code,u.name,u.email,e.title AS event_title,e.status AS event_status FROM registrations r JOIN users u ON u.id=r.user_id JOIN events e ON e.id=r.event_id WHERE r.ticket_code=? AND r.event_id=? FOR UPDATE");
            $q->execute([$ticket,$eid]); $attendee=$q->fetch();
            if(!$attendee){$pdo->rollBack();$kind='danger';$message='No registration matches that ticket for the selected event.';}
            elseif($attendee['status']!=='confirmed'){$pdo->rollBack();$kind='danger';$message='Only confirmed registrations can check in.';}
            elseif($attendee['event_status']!=='active'){$pdo->rollBack();$kind='danger';$message='This event is cancelled.';}
            elseif($attendee['checked_in_at']!==null){$pdo->rollBack();$kind='warning';$message='This ticket has already been checked in.';}
            else{$u=$pdo->prepare('UPDATE registrations SET checked_in_at=NOW(),updated_at=NOW() WHERE id=? AND status=\'confirmed\' AND checked_in_at IS NULL');$u->execute([$attendee['id']]);if($u->rowCount()!==1)throw new RuntimeException('Check-in could not be completed.');$pdo->commit();$kind='success';$message='Check-in successful for '. $attendee['name'] .'.';$attendee['checked_in_at']=date('Y-m-d H:i:s');}
        } catch(Throwable $ex){if($pdo->inTransaction())$pdo->rollBack();$kind='danger';$message='Unable to check in this ticket. Please retry.';}
    }
}
$pageTitle='Attendee check-in';require __DIR__ . '/../../includes/header.php';
?>
<h1 class="h2 mb-4">Attendee check-in</h1><?php if($message): ?><div class="alert alert-<?= e($kind) ?>" role="alert"><?= e($message) ?></div><?php endif; ?><form method="post" class="card card-body mb-4"><?= csrf_field() ?><div class="row g-3 align-items-end"><div class="col-md-5"><label class="form-label" for="event_id">Event</label><select class="form-select" id="event_id" name="event_id" required><option value="">Select an event</option><?php foreach($events as $ev): ?><option value="<?= (int)$ev['id'] ?>" <?= (string)$ev['id']===$eventId?'selected':'' ?>><?= e($ev['title']) ?> · <?= e($ev['event_date']) ?><?= $ev['status']==='cancelled'?' (cancelled)':'' ?></option><?php endforeach; ?></select></div><div class="col-md-5"><label class="form-label" for="ticket_code">Ticket code</label><input class="form-control" id="ticket_code" name="ticket_code" autocomplete="off" required value="<?= e($ticket) ?>"></div><div class="col-md-2"><button class="btn btn-primary w-100">Check in</button></div></div></form><?php if($attendee && $attendee['checked_in_at']): ?><div class="card card-body"><h2 class="h5">Registration details</h2><p class="mb-1"><?= e($attendee['name']) ?> · <?= e($attendee['email']) ?></p><p class="mb-1">Event: <?= e($attendee['event_title']) ?></p><p class="mb-0">Checked in: <?= e($attendee['checked_in_at']) ?></p></div><?php endif; ?>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
