<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf_token($_POST['_csrf_token'] ?? null)) {
    http_response_code(400);
    exit('Invalid request.');
}
logout_user();
header('Location: ' . app_url('index.php'));
exit;
