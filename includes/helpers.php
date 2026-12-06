<?php
declare(strict_types=1);

function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . (defined('BASE_URL') ? BASE_URL : '') . $path); exit; }
function flash(string $type, string $message): void { $_SESSION['_flash'] = ['type' => $type, 'message' => $message]; }
function take_flash(): ?array { $f = $_SESSION['_flash'] ?? null; unset($_SESSION['_flash']); return $f; }
function csv_safe(mixed $value): string
{
    $text = (string)$value;
    return preg_match('/^[=+@\-\t\r]/', $text) ? "'" . $text : $text;
}
function valid_event_date(string $value): bool
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    $errors = DateTimeImmutable::getLastErrors();
    return $date !== false && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
        && $date->format('Y-m-d') === $value && $value >= (new DateTimeImmutable('today'))->format('Y-m-d');
}
