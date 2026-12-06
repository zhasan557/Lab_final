# Event Registration and Check-in System

PHP 8+, MySQL/MariaDB, PDO, PHP sessions, Bootstrap 5 and Apache/XAMPP. The project combines account registration and email verification with event browsing, admin event management, ticket check-in and attendance reports.

## Setup

1. Place this folder under your Apache document root, for example `htdocs/Lab_final`.
2. Import `database/schema.sql` into MySQL/phpMyAdmin. It creates the `event_registration` database and the `users`, `events` and `registrations` tables. For an existing team database, migrate the columns and indexes into its canonical schema before importing; do not replace existing production data with this fresh-install schema.
3. Configure `DB_HOST`, `DB_NAME`, `DB_USER` and `DB_PASS` as environment variables, or edit the defaults in `config/database.php` for local development.
4. Set `APP_BASE_URL` to the public URL prefix ending in `/public`; the default for the example folder is `http://localhost/Lab_final/public`.
5. Open `http://localhost/Lab_final/public/`. To grant admin access, change a verified account's `role` to `admin` in the `users` table.

## Features and routes

- `public/index.php` and `public/events/`: landing page, upcoming event list and event details.
- `public/auth/`: registration, email verification, login, resend verification and logout.
- `public/dashboard/`: signed-in account dashboard.
- `public/admin/`: admin-only event creation/edit/cancellation, ticket check-in and attendance report with CSV export.

Verification links are logged to the PHP/Apache error log for local development and expire after 30 seconds. Configure SMTP delivery in `includes/verification.php` before using this outside local development. Logout and all state-changing admin forms use CSRF protection. Event cancellation is a soft status change; confirmed registrations are retained. The admin pages use existing registration rows and do not provide a public ticket-registration flow.

## Database contract

The event pages expect `events` to have `title`, `event_date`, `capacity`, `status`, `created_at` and `updated_at`. Registrations use `user_id`, `event_id`, `ticket_code`, `status`, `checked_in_at`, `created_at` and `updated_at`. `database/schema.sql` includes the indexes and foreign keys needed by the pages. The authentication module adds password, role and email verification fields to `users` for a fresh installation.

## Verification

Run PHP syntax checks from this directory with:

```sh
find . -name '*.php' -not -path './.git/*' -print0 | xargs -0 -n1 php -l
```

With MySQL and Apache running, register a user and follow the local verification link, log in, create an event as an admin, inspect the public listing, and test check-in and CSV export with confirmed registration rows.
