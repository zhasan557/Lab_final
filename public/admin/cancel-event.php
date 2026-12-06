<?php
require_once __DIR__ . '/../../config/config.php'; require_once __DIR__ . '/../../includes/session.php'; require_once __DIR__ . '/../../includes/csrf.php'; require_once __DIR__ . '/../../includes/helpers.php'; require_event_admin();
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Method not allowed.');}verify_csrf();$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);if(!$id){flash('danger','Invalid event.');redirect('/admin/events.php');}
$s=db()->prepare("UPDATE events SET status='cancelled',updated_at=NOW() WHERE id=? AND status='active'");$s->execute([$id]);flash($s->rowCount()?'success':'warning',$s->rowCount()?'Event cancelled.':'Event was not active or does not exist.');redirect('/admin/events.php');
