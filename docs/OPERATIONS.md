# Repair Group operations and security guide

## Local setup and access

The existing Windows checkout is D:\repair-group. Run local.ps1 from the checkout to start the preview on port 8000. Start MariaDB in XAMPP before starting Laravel. For a fresh installation follow the README, use a dedicated empty database, and run php artisan repair:admin to provision the first owner account interactively.

- Public website · http://127.0.0.1:8000
- Filament dashboard · http://127.0.0.1:8000/admin
- Administrator workflow · [ADMIN.md](ADMIN.md)
- Schema and phase status · [DATABASE_SCHEMA.md](DATABASE_SCHEMA.md) and [TASK_TRACKER.md](TASK_TRACKER.md)

Use the admin dashboard to track requests over 7, 30 or 90 days. The status and enquiry type charts cover the entire database. Review an incoming booking and confirm the visit with the customer before changing its status. Contact and internal notes are private. The saved service name and price are snapshots of the submitted request.

## Test data

Run php artisan db:seed --class=DashboardDemoSeeder after seeding the local catalogue. It creates 80 fictional bookings and 20 fictional enquiries with reserved identifiers and example.invalid addresses. Reruns skip existing fixtures. The command accepts local and testing environments and writes without notifications. Keep the local database and uploads separate from staging and production.

## Security controls

- Filament requires authentication and an explicit administrator flag. Provision users through the interactive console command. Protect shell and database access and use unique credentials for each administrator.
- Booking and enquiry forms use Laravel CSRF protection, server-side validation and throttling. Booking submission loads the active service and price from the database. Unique form tokens reject duplicates, including conflicting inserts. Transactions retry transient lock conflicts.
- The confirmation page uses the current user's session. Admin, confirmation, booking form and Livewire responses use private, no-store caching and noindex headers. HTML responses deny framing and restrict base URLs and embedded objects. The CSP does not restrict script sources.
- Admin images are limited to JPEG, PNG or WebP, 3 MB and 4096 pixels per dimension. File paths are checked before they are accepted. Uploaded business images are public. Keep invoices, customer photos and other private material outside public uploads.
- Owner email reports contain a request reference. Keep local mail on the log transport. Notification exceptions are logged and do not reverse a saved request.

References · [OWASP HTTP headers](https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Headers_Cheat_Sheet.html) and [OWASP Laravel security](https://cheatsheetseries.owasp.org/cheatsheets/Laravel_Cheat_Sheet.html).

## Release verification

1. Run php artisan test. It uses SQLite and covers sessions, authorization, booking, enquiry validation, throttling, admin forms, uploads and notification failures.
2. Run npm ci and npm run build. Run Composer audit and npm audit against the locked dependencies.
3. Run node tests/layout.mjs and node tests/journey.mjs against the local preview with Edge installed. Run node tests/submission.mjs for an isolated browser test with SQLite on port 8176. Use a separate browser session to verify confirmation privacy.
4. Sign in to Filament, open the dashboard and verify the date selector, booking list, enquiry list and mobile layout.
5. In staging verify MariaDB migrations, mail delivery, HTTPS, trusted proxy behavior, secure cookies, response headers and read-only booking snapshots. Confirm HTTP redirects to HTTPS and that static uploads are served as assets with execution disabled.
6. Restore a database and upload backup into a separate environment and confirm both are usable before launch.

## Production configuration

Use a supported PHP runtime with intl and install locked dependencies without platform exceptions. The Windows preview uses a Composer exception because its policy blocks intl. Configure the server document root as public, set APP_ENV=production, APP_DEBUG=false and APP_URL to the public HTTPS URL. Explicitly enable SESSION_SECURE_COOKIE and SESSION_ENCRYPT in the production environment, keep SESSION_HTTP_ONLY enabled and leave SESSION_DOMAIN unset for a single host. Existing environment files can override the code defaults. Use an application-specific MariaDB account and private secret storage. Confirm package compatibility, business data, accessibility and performance on staging before publishing.

For rollback, retain the previous release and database backup before migrating. Review migration compatibility before reverting the application. Restoring a backup can discard later bookings and enquiries, so preserve new records first and agree on a recovery plan.
