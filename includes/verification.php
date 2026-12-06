<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

/** Generate a new opaque token and atomically replace the user's previous token. */
function issue_verification_token(int $userId): string
{
    $rawToken = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $rawToken);
    $expiresAt = (new DateTimeImmutable('now', new DateTimeZone('UTC')))
        ->modify('+' . VERIFICATION_TOKEN_TTL_SECONDS . ' seconds')
        ->format('Y-m-d H:i:s.u');

    $stmt = db()->prepare(
        'UPDATE users SET verification_token = :token, verification_expires_at = :expires, updated_at = UTC_TIMESTAMP() WHERE id = :id AND email_verified_at IS NULL'
    );
    $stmt->execute(['token' => $tokenHash, 'expires' => $expiresAt, 'id' => $userId]);
    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException('Unable to issue verification token.');
    }
    return $rawToken;
}

/** Local delivery adapter. Replace this function body with SMTP delivery later. */
function deliver_verification_link(string $email, string $url): void
{
    error_log('Verification link for ' . $email . ': ' . $url);
}

function verification_url(string $token): string
{
    return app_url('auth/verify.php?token=' . rawurlencode($token));
}
