# Repair Group administration

Open http://127.0.0.1:8000/admin/login while the local server is running. Use your administrator account. Change your password under Profile. Keep credentials outside this repository.

## First setup
- For a fresh installation, run `php artisan repair:admin` in a trusted terminal. The command creates a new account and does not promote existing users.
- In Settings create one business record, then edit it for future changes. Enter a full international WhatsApp number using digits only. The notification email is for the business owner.
- Use JPEG, PNG or WebP images up to 3 MB. Run `php artisan storage:link` once on a new machine. Only upload images approved for public viewing.
- New content starts inactive. Set Active to publish it. Lower position values appear first. The homepage displays the first active banner and up to three active testimonials. Leave the FAQ category empty for homepage questions.
- Use stable lowercase slugs with hyphens. Set offer prices at or below the standard price. Starting from indicates a minimum estimate.

## Daily operations
Open Bookings to search by reference or mobile, filter by status, appointment date or category and record the confirmation call in internal notes. Update the status to Confirmed, Completed or Cancelled as appropriate. A new request is pending until confirmed by phone.

Open Enquiries for contact, maintenance and commercial messages. Mark each Contacted or Closed when handled. Local notifications go to the log. No live email, scheduled visits or payments are enabled by this preview.

Deactivate outdated services and categories to preserve booking records. Verify public pages after changing availability or pricing.

## Dashboard testing

The dashboard charts show incoming requests over 7, 30 or 90 days, booking status totals and enquiry type totals. Charts include demo records when those exist.

Run `php artisan db:seed --class=DashboardDemoSeeder` in a local or test environment with a seeded catalogue to load 80 fictional bookings and 20 fictional enquiries. Repeat runs skip existing fixtures. Demo bookings use DEMO-RG references, and demo enquiry emails end in @example.invalid. The seeder writes directly to the database without sending notifications.
