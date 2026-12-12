# Repair Group

A Laravel service-booking preview for home appliances and commercial HVAC in Kolkata. Customers can browse services, request a visit and submit enquiries. All prices are samples. The Filament 5 administration panel is available at /admin. Sign in with an explicitly authorized user.

## Local setup

Use PHP with intl and the extensions required by Composer, MariaDB or SQLite, Composer 2, Node.js and npm. The development machine uses PHP 8.5, MariaDB 10.11 and Node 26.

1. Run `composer install` and `npm ci`.
2. Copy `.env.example` to `.env` and run `php artisan key:generate`.
3. Configure a new, dedicated database. For SQLite, create an empty database/database.sqlite file. Keep APP_ENV local and MAIL_MAILER set to log.
4. Run `php artisan migrate --seed`, `php artisan storage:link` and `npm run build`. For a new installation run `php artisan repair:admin` once and use the private prompts.
5. Run `php artisan serve` and visit http://127.0.0.1:8000. Use `npm run dev` separately for hot reload.

The optional local.ps1 launcher assumes the existing D: and E: Windows development setup. No background worker is required. Use fictional contact details. Test requests persist locally.

Use [Admin guide](docs/ADMIN.md) for settings and booking management. See [progress](docs/TASK_TRACKER.md), [testing](docs/TESTING_CHECKLIST.md) and [deployment notes](docs/DEPLOYMENT.md).

See the [operations and security guide](docs/OPERATIONS.md) for testing, demo data, hardening and staging release checks.
