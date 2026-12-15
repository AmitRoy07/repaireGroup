# Repair Group admin guide

Repair Group accepts appliance service bookings and contact, maintenance and commercial enquiries. The admin panel is where staff follow up on requests and the Super Admin manages the public website.

## Sign in

| Environment | Admin login | Where changes appear |
| --- | --- | --- |
| Live | [Render admin login](https://repair-group.onrender.com/admin/login) | The hosted website and its configured database |
| Local | [Local admin login](http://127.0.0.1:8000/admin/login) | Your local website and database while the Laravel server is running |

Sign in with your assigned email and password. Open **Profile** to change your password. For account setup, see [Deployment](DEPLOYMENT.md). The menu reflects your role and the version deployed in that environment.

Use the admin user menu's theme switcher to select **Light**, **Dark**, or **System**. System follows your device appearance by default.

### Live verification

The Render health endpoint returned HTTP 200. Opening /admin while signed out redirected to /admin/login, which displayed the sign-in form. The public Services page also returned HTTP 200 and still serves an older header than the checkout. Treat the feature list below as a guide to the checked-out source. Sign-in with either live role, deployed menus and live email delivery still need authenticated verification.

| Role | Access |
| --- | --- |
| Super Admin | All admin modules, including content, pricing, settings, user accounts and booking exports |
| Employee | Access only the modules and actions selected by the Super Admin |

To add an Employee as Super Admin, open **Admin users → Create**, enter their name, unique email and password, and check **Allow employee admin access**. Select the required checkboxes under **Employee permissions**. **View** allows opening a module. **Manage** includes viewing and permits the module's available create and edit actions. Leave both unchecked to block the module. Employees cannot manage admin accounts or export booking reports. Passwords must be at least 14 characters. To revoke all dashboard access, uncheck **Allow employee admin access**. Provision additional Super Admin accounts through the private `php artisan repair:admin` workflow. Keep credentials in a private password manager.

Existing employees retain access to bookings, enquiries, customers and appliances when the permissions migration runs. Review their selections after upgrading.

## Handle customer requests

1. Open **Dashboard** to see recent bookings and enquiries, request trends, and counts by booking status and enquiry type.
2. Open **Bookings** and search by reference or mobile number. Use filters for visit date, category, technician or status. A new request starts as **Pending**. Call the customer to agree on the visit and record the outcome in internal notes.
3. Open the booking and choose **Assigned technician** when needed. Use an active technician from **Technicians**. Change the status to **Confirmed**, **In progress**, **Completed** or **Cancelled** as the job progresses. Open **Status history** to review recorded changes.
4. Open **Enquiries** for contact, AMC and commercial messages. Update each entry to **Contacted** or **Closed** after follow-up.
5. Use **Customers** for contact records and **Appliances** for equipment and repair history. Link an appliance to a booking for the same customer when recording work or replaced parts.

The Super Admin can export the filtered booking list as CSV. The export excludes customer contact details.

### Booking fields and technician assignment

| What you need to do | Where and how |
| --- | --- |
| Review the original request | Open **Bookings → Edit**. The reference, service, saved price, requested date and slot, and customer details are read-only. |
| Record the outcome of a call | Use the internal notes and update **Status**. The date and slot remain the original request. |
| Add a technician | As Super Admin, open **Technicians → Create** and enter the name, phone and appliance specialization. Set the technician to active. |
| Assign or unassign work | Open **Bookings → Edit → Assigned technician**. Choose an active technician or clear the field to unassign. |
| Link equipment to a job | Choose **Customer appliance** on the booking. The record must belong to the booking customer. |
| Review an audit trail | Open **Status history** on the booking row to see recorded status changes and the user who made them, where available. |

Technician assignment is manual. The current workflow has no technician login, tracking, attendance or commission dashboard.

## Manage the website

| Admin menu | What you can change | Where customers see it |
| --- | --- | --- |
| Settings | Business name, logo, phone, WhatsApp, email, address, hours, service area text and technician photo | Header, footer, contact and relevant service screens |
| Site Pages → Home → Homepage banner | Homepage headline, description, image, image description, button label and destination | Homepage hero. This is the only place to edit it |
| Categories | Appliance names, slugs, descriptions, photos, banners and category SEO | Appliance catalogue and category pages |
| Services | Service names, prices, offers, inclusions, exclusions and warranty details | Category pricing lists and booking screens. Existing bookings retain their saved prices |
| Why Choose Us | Card titles, icons, position and visibility | Homepage trust cards |
| Customer Reviews | Reviewer name, text, rating, photo, position and visibility | Reviews page. The homepage shows the first active review by position |
| AMC Plans | Plan name, description, price and visibility | Maintenance plans page |
| Service Areas | Active serviceable PIN codes | Contact page PIN checker and booking eligibility |
| Site Pages | Page text, legal copy, shared labels and SEO | The corresponding public page or shared website component |
| Admin users | Staff accounts and access | Admin panel only |

The former **Banners** menu has been retired. During the upgrade, the first active banner by position and ID is copied into **Site Pages → Home → Homepage banner**. Old banner records are retained for recovery and no longer affect the website. If there was no active banner, the existing Home hero text is carried forward.

To publish a category, service, review or trust card, save it with **Active** enabled. Where **Position** is available, lower numbers appear first. Deactivate outdated catalogue records to preserve historical bookings. Use JPEG, PNG or WebP for admin image uploads, up to 3 MB. Check the affected public page after saving.

The header call button uses the phone in **Settings**. With no number configured, it opens the Contact page. For WhatsApp, enter the country code and number using digits only. The public WhatsApp link opens a chat.

The dark information bar above the header uses the service area from **Settings**. Edit the support, technician and rating labels in **Site Pages → Shared Website Copy**. Use **Header and footer navigation → Hide top information bar** to hide it. The rating and count come from active customer reviews with a rating from 1 to 5 and appear only when such reviews exist. Confirm any service-hour or technician claims before adding them to the labels.

### Publish or update an appliance service

1. Open **Categories** and create or edit the appliance. Set its name, lowercase hyphenated slug, summary, image, position and active status.
2. Open **Services**, select the category, and enter the service name, regular price and optional offer price. Add what is included, excluded and covered under warranty. Set the service to active when ready.
3. Open the public category page and follow its booking link. Verify the displayed price and service before submitting any test request. Arrange a redirect with the developer if you change a published category slug.

### Set up PIN coverage

Open **Service Areas** and add each supported six-digit PIN. Once any service-area record exists, booking eligibility is restricted to active PINs. Review the full coverage list before adding the first record. The live contact page can be used to check a PIN without submitting a booking.

## Edit text and SEO

In **Site Pages**, select **Edit** beside the page. Use **Shared Website Copy** for navigation labels, footer text and common form labels. Blank fields use the built-in defaults. Preserve the `:count` placeholder in search-result messages.

Under **Search and social**, edit the SEO title, meta description, sharing image and indexing preference. **Categories** provides overrides for individual appliance pages. Booking, confirmation and demo pages are excluded from indexing. In production, disabling indexing for a supported public page also removes it from the sitemap.

### Create a page and add it to the menu

1. Open **Site Pages → Create public page**. Enter a slug such as `visit-preparation`, a title and one or more text sections. Drag the sections into the order you want.
2. Add a page image and set SEO fields if needed. Enable **Publish page** and save. The page is available at `/pages/visit-preparation`. Leave publication off for drafts or turn it off to remove the page from public view.
3. Open **Site Pages → Shared Website Copy → Header and footer navigation**. Turn on the custom menu you want to edit, add labels with internal paths, and drag the links into order. A custom menu replaces that location's default links. Turn off the custom menu to restore the defaults.
4. In the same section, set the booking and fallback contact destinations. You can hide the header buttons, change their order or move them before or after navigation. The footer supports inline and stacked layouts. The contact and social groups have separate visibility controls.

This is a structured CMS. Use **Page layout** to reorder built-in blocks and insert text on existing pages. When a page includes a second layout editor, use it to reorder related elements such as service prices and details, or the booking summary and form. Built-in blocks omitted from the list are appended so important forms and request information stay available. In Site Pages, Home and About have default image uploads, and Shared Website Copy has a default social sharing image. Privacy Policy and Terms & Conditions have reorderable Policy sections. Owner Email and Customer Email expose the subject, HTML email copy and plain-text body with :kind and :reference placeholders. Each HTML email also has a **Page layout** for section order and insertable text, plus **Email appearance** for brand colors and alignment. Plain text uses the separate Plain Text field. See the [CMS audit](CMS_AUDIT.md) for the full scope.

| Code-managed item | Source location |
| --- | --- |
| Built-in component markup and responsive styling | `resources/views/`, `resources/views/components/layout.blade.php` and `resources/scss/` |
| Built-in application routes | `routes/web.php` and the Blade templates |
| Bundled illustration and fallback photos | `public/appliances.svg`, `public/appliance-photos/` and `public/service.webp` |
| Email wrapper markup and mail transport | `app/Mail/`, `resources/views/emails/` and `resources/views/components/email-layout.blade.php` |

## Search settings, redirects and appearance

Open **Search engine settings** as a Super Admin to enable or disable `/sitemap.xml`, edit the rules served at `/robots.txt`, and choose whether the sitemap is listed in robots.txt. Published, indexable pages are included automatically. Add extra public paths one per line when needed. The sitemap reference is included in production only. Keep administrative and booking paths disallowed in the crawler rules.

Open **URL redirects** to create a local old path and its new local path. Choose 301 for a permanent move or 302 for a temporary move. Disable a rule to stop it. External URLs, reserved application paths and redirect loops are rejected. Redirects apply to GET and HEAD requests. Employee access can be granted through the URL redirects view and manage permissions.

Use the moon or sun button in the admin header to switch between dark and light themes. The selection is saved in the current browser. The profile menu also offers the system theme.

## Notifications and hosting

The Laravel and Filament app runs on Render. The deployment uses PostgreSQL through its configured Neon database connection. Admin changes are saved in that environment. Local changes use a separate database.

The app attempts an owner email after a request is saved and a customer acknowledgement when an email address is provided. The acknowledgement confirms receipt of the request. Staff confirm the appointment by phone. Configure the owner inbox under **Settings → Notification email**. The Render blueprint uses Brevo for email delivery. Local owner notifications go to the application log and local customer confirmations stay in memory.

For deployment, mail credentials, database migrations and backups, see [Deployment](DEPLOYMENT.md) and [Operations](OPERATIONS.md).

## Troubleshooting

| Symptom | What to check |
| --- | --- |
| Credentials are rejected | Confirm the login URL, email and account status on that environment. A reset in the local database does not update Render. |
| A menu is missing | Confirm your role. Employee access is limited to operational records. If you are using Super Admin, confirm the deployed version before looking for a new module. |
| A service or review is missing | Check **Active**, the parent category for a service, and **Position** for the homepage review. The homepage displays a single review. |
| A customer received no email | Confirm an email was supplied, then have the deployment operator check the app logs, Brevo delivery logs and sender configuration. Check Bookings or Enquiries separately for the saved record. |
| A PIN is rejected | In **Service Areas**, check that the six-digit PIN exists and is active. |
| A saved image is missing | Check the upload format and size, then have the deployment operator verify the configured media disk and public access. |

## Practice locally

On a local or test database with a seeded catalogue, run `php artisan db:seed --class=DashboardDemoSeeder` to add 80 fictional bookings and 20 fictional enquiries. The dashboard includes these records in its totals. The seeder skips existing fixtures on repeat runs and sends no notifications.
