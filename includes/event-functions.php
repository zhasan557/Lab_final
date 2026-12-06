<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

function event_row(int $id): ?array
{
    $s = db()->prepare('SELECT * FROM events WHERE id = ?'); $s->execute([$id]);
    return $s->fetch() ?: null;
}
function save_event(?int $id, string $title, string $date, int $capacity): void
{
    $title = trim($title);
    $titleLength = preg_match_all('/./us', $title);
    if ($title === '' || $titleLength === false || $titleLength > 255) throw new InvalidArgumentException('Enter an event title (up to 255 characters).');
    if (!valid_event_date($date)) throw new InvalidArgumentException('Event date must be today or a future date.');
    if ($capacity < 1) throw new InvalidArgumentException('Capacity must be at least 1.');
    if ($id === null) {
        $s = db()->prepare("INSERT INTO events (title,event_date,capacity,status,created_at,updated_at) VALUES (?, ?, ?, 'active', NOW(), NOW())");
        $s->execute([$title, $date, $capacity]);
    } else {
        $s = db()->prepare("UPDATE events SET title=?, event_date=?, capacity=?, updated_at=NOW() WHERE id=? AND status='active'");
        $s->execute([$title, $date, $capacity, $id]);
        if (!$s->rowCount()) {
            $check = event_row($id);
            if (!$check || $check['status'] !== 'active') throw new RuntimeException('This event no longer exists or has been cancelled.');
        }
    }
}
function public_events(): array
{
    return db()->query("SELECT e.*, GREATEST(e.capacity - COUNT(CASE WHEN r.status='confirmed' THEN 1 END), 0) AS available_seats
        FROM events e LEFT JOIN registrations r ON r.event_id=e.id
        WHERE e.status='active' AND e.event_date >= CURDATE()
        GROUP BY e.id ORDER BY e.event_date ASC, e.id ASC")->fetchAll();
}
function require_event_admin(): void
{
    require_once __DIR__ . '/auth.php';
    require_role('admin');
}
