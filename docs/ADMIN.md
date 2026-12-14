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

## Public copy and SEO

Open [Site Pages](http://127.0.0.1:8000/admin/site-pages) and choose Edit beside a page. Update page headings, paragraphs, actions and booking or confirmation copy under Public Page Copy. Use Shared Website Copy for navigation, footer, service search and enquiry forms. Empty fields restore the defaults shown in the form. Preserve :count in result-count messages. Changes appear as soon as you save.

The active homepage banner takes precedence over the default hero. Use Banners for the hero image, headline and button destination. Continue to use Categories, Services, FAQs and Testimonials for listings and Settings for business identity and contact information.

Under Search and social, enter a unique search title and description and upload an optional sharing image. Category-specific overrides are in Categories. Turn off Allow search indexing to keep a public page out of the sitemap and set its robots meta tag. The Service Details Template indexing setting applies to all category pages. Booking, confirmation and preview pages remain excluded from indexing.

Production canonicals and sitemap URLs use APP_URL. Set it to the final HTTPS origin in production and verify /robots.txt and /sitemap.xml after deploy. Canonicals follow the existing public routes. If you change a category slug after launch, arrange a permanent redirect from its old URL. Search engines choose what to show from the published signals.

This editor covers the copy in the existing public templates. Page layouts, navigation destinations other than banner links, booking rules, framework validation messages and assets managed by the application remain in code.

Homepage service price tabs and the catalogue are generated from active Categories and Services. Change a price in Services; the public page and booking form both read the server-side service price. Manage the homepage PIN checker through Service Areas. An empty or inactive service-area list is shown as unconfigured or unavailable, not as guaranteed coverage. The homepage expectation cards are editable under Site Pages → Home.

## Super Admin and Employee accounts

Super Admin manages accounts, site content, pricing, settings and exports. Employee can view and update existing bookings, enquiries, customers and appliance records. The database keeps the existing owner and staff role values.

For a local preview, copy the example credentials file to database/seeders/local-admin.php and enter a different email and private password for each role. Run php artisan db:seed --class=LocalAdminSeeder against the local database. The credentials file is ignored by Git. On the live site, provision the Super Admin through the deployment's private access path, then create the Employee under Admin users. Use the private password values at setup if the two environments need matching logins.
