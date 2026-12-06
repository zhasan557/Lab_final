# Event Registration and Check-in System — Member 2

PHP 8+, MySQL, PDO, Bootstrap 5 and PHP sessions. The module provides admin event management, public upcoming events, ticket check-in and attendance CSV export.

## XAMPP setup

1. Copy the project into `xampp/htdocs/event-system` (or configure Apache's document root to this project).
2. In phpMyAdmin, create/select the shared database (default name: `event_registration`) and apply the team's common schema for `users`, `events` and `registrations`.
3. Configure environment values `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`. Defaults are `127.0.0.1`, `event_registration`, `root`, and an empty password. Set `APP_BASE_URL` to the application URL prefix if the project is served from a subdirectory (for example `/event-system/public`).
4. Point the browser at the `public` directory, e.g. `http://localhost/event-system/public/events/`.
5. Add Member 1's shared `includes/auth.php`. It must provide `current_user()`, `require_login()`, `require_role('admin')`, and `is_logged_in()`. The admin pages call `require_role('admin')`; this module intentionally does not create a login flow.
6. If the shared header/footer already exist, keep the team's versions and adapt the module's includes to match their rendering contract. `session.php` and `csrf.php` are included here as shared utility implementations for this standalone workspace.

## Shared schema contract

No new table is required. The module uses the existing `events`, `registrations`, and `users` tables and the fields listed in the project brief. Expected types are `events.event_date DATE`, `events.capacity INT`, `events.status VARCHAR/ENUM`, `registrations.status VARCHAR/ENUM`, `registrations.ticket_code` string, `registrations.checked_in_at DATETIME NULL`, and `users.name` / `users.email` strings. `created_at` and `updated_at` are expected to accept `NOW()`.

Coordinate these constraints with Members 1 and 3 before applying them. In particular, ticket codes should be unique, and registrations should have indexes on `(event_id, status)` and `(ticket_code, event_id)`. The module does not apply schema changes automatically.

## Routes

- Public: `/events/`, `/events/details.php?id={event_id}`
- Admin: `/admin/events.php`, `/admin/create-event.php`, `/admin/edit-event.php?id={id}`, `/admin/cancel-event.php`, `/admin/check-in.php`, `/admin/attendance-report.php`

All admin pages require the shared admin role and state-changing forms use session CSRF tokens. Cancellation is a soft status change and does not modify registrations. Public availability subtracts only confirmed registrations and clamps at zero. Check-in locks the matching registration in a transaction and updates only confirmed tickets that have not already been checked in.

## Manual test checklist

Sign in as an admin using the shared authentication module and test:

1. Create an event with a title, today/future date and capacity >= 1. Confirm blank title, past date and capacity 0 are rejected.
2. Edit the event title/date/capacity and confirm the changes in the admin list.
3. Cancel an event and confirm it remains in admin history but is hidden from public listing and details.
4. Create multiple future events and verify public order is ascending by date; past and cancelled events must not appear.
5. Add confirmed and waitlisted registrations. Confirm available seats equal `max(0, capacity - confirmed count)` and waitlisted rows have no effect.
6. Check in a confirmed ticket for the selected event. Try an invalid code, a code from another event, a waitlisted/cancelled registration and the same ticket twice; each must be rejected with an explanatory result.
7. Compare attended and absent lists with `checked_in_at`, verify totals, filter by event, and download/open the CSV.

PHP is not installed in the current workspace, so PHP linting and browser/database execution could not be run here. Run the checklist under XAMPP after the shared auth stub/schema are integrated.

## Git integration

This provided workspace had no `.git` directory or remote. After placing these files in the team's checkout, create/use the requested branch and commit:

```sh
git switch -c feature/member-2-events
git add README.md config includes public
git commit -m "Add event management and check-in module"
git push -u origin feature/member-2-events
```

Merge into the team's common project after Members 1 and 3 confirm the auth function contract and schema field names. Retain their authentication and registration implementations; replace/merge shared config and utility files according to the team's existing versions.
