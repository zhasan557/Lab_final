<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function app_url(string $path = ''): string
{
    return rtrim(APP_BASE_URL, '/') . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . app_url($path));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
}

function set_flash(string $type, string $message): void
{
    flash($type, $message);
}

function take_flash(): ?array
{
    $message = $_SESSION['_flash'] ?? $_SESSION['flash'] ?? null;
    unset($_SESSION['_flash'], $_SESSION['flash']);
    return is_array($message) ? $message : null;
}

function csv_safe(mixed $value): string
{
    $text = (string) $value;
    return preg_match('/^[=+@\-\t\r]/', $text) ? "'" . $text : $text;
}

function valid_event_date(string $value): bool
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    $errors = DateTimeImmutable::getLastErrors();
    return $date !== false
        && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
        && $date->format('Y-m-d') === $value
        && $value >= (new DateTimeImmutable('today'))->format('Y-m-d');
}
