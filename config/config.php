<?php
declare(strict_types=1);

if (!defined('APP_NAME')) {
    define('APP_NAME', 'Event Registration and Check-in System');
}
if (!defined('APP_BASE_URL')) {
    define('APP_BASE_URL', rtrim(getenv('APP_BASE_URL') ?: 'http://localhost/Lab_final/public', '/'));
}
// BASE_URL is kept for the original event pages.
if (!defined('BASE_URL')) {
    define('BASE_URL', APP_BASE_URL);
}
if (!defined('SESSION_NAME')) {
    define('SESSION_NAME', 'event_registration_session');
}
if (!defined('VERIFICATION_TOKEN_TTL_SECONDS')) {
    define('VERIFICATION_TOKEN_TTL_SECONDS', 30);
}
date_default_timezone_set('UTC');
