# Repair Group milestone checklist

- [x] Optimized responsive images, public icons, JavaScript loading, static caching and homepage database queries. Verified desktop and mobile sliders.

- [x] Added admin-managed sitemap and robots.txt settings, public URL redirects and a header theme toggle.

12 December 2026 · Local preview. See REQUIREMENTS.md sections 6, 20 and 24 for the public templates, phase order and acceptance criteria.

## 01 · Environment · High priority · Local exception
- [x] Verified Laravel 13, PHP 8.5, Composer, Git, MariaDB, Node and npm.
- [ ] Windows Application Control prevents loading intl on the development machine, including a verified PHP 8.4 build. Composer confirmed Filament 5 requires it. The local install skipped this requirement. Use an approved runtime with intl before production.

## 02 · Foundation · High priority · Implemented
- [x] Enabled light, dark and system appearance selection in the admin panel.
- [x] All nine core tables, sample catalogue, Eloquent relationships, Livewire 4, tested admin authorization gate, Blade and Vite build.
- [x] Installed Filament 5, connected the gate, verified real sign-in and checked denial for non-admins.

## 03 · Homepage · High priority · Preview working
- [x] Added a responsive header information bar with editable labels and ratings calculated from published reviews.
- [x] Shared responsive header, search, service cards, process, plans, commercial highlights, reviews empty state, FAQs, area information, contact, footer and mobile actions.
- [ ] Approve branding, images and business details. The call action requires a configured phone number.

## 04 · Public pages · High priority · Ten local templates working
- [x] Home, service categories, service details, booking, confirmation, about, AMC / CAMC, commercial, reviews and contact.
- [ ] Approve factual business history, contact details, final rates, service inclusions, warranty, imagery and testimonials. Replace preview copy before production.

## 05 · Backend and admin · High priority · Local implementation verified
- [x] Validated bookings, snapshots, reference, time checks, duplicate token rejection and private confirmation. Rate-limited contact, maintenance and commercial enquiries. Public content visibility checks.
- [x] Filament login, dashboard, Site Pages copy and SEO controls, categories, services, booking management, enquiries, banners, testimonials, FAQs and settings. JPEG upload, admin authorization, booking filters, read-only prices and edits verified.

## 06 · Integrations · Medium priority · Partial
- [x] Local owner mail logging, safe handling of send failures, conditional phone and WhatsApp links, SEO metadata, sitemap, robots rules and structured data.
- [ ] Confirm owner email, phone, WhatsApp number with country code, business address and social links. Verify SMTP in staging, accessibility and performance. Maps and analytics require approval.

## 07 · Testing · High priority · Partial
- [x] 21 PHPUnit tests, 446 assertions. Edge navigation, search, isolated booking through confirmation and all three enquiry submissions passed. Overflow checks covered ten template types at eight widths.
- [x] Admin operations, profile access, mobile dashboard width and MariaDB transaction with rolled-back booking and enquiry updates.
- [x] Automated axe checks on nine public pages and admin login at 390 and 1280 pixels. Checked keyboard opening and Escape focus restoration on mobile.
- [ ] Real content, manual accessibility review and final acceptance.

## 08 · Delivery · High priority · Partial
- [x] Local startup, seed data, frontend build and initial hosting guidance.
- [x] SQLite and MariaDB demo restore checks. Both formats omit accounts. Use repair:admin on the destination.
- [ ] Complete acceptance and verify a clean installation with intl. No live deployment.

## Legal pages
- [x] Added Privacy Policy and Terms & Conditions with footer links and editable copy and SEO in Site Pages.
- [ ] Review the draft wording, business contact details and actual data retention and service policies before publishing.

## Appliance history
- [x] Admin appliance records with searchable customer and equipment details, phone-matched booking links, replaced parts and service history. Existing bookings remain unlinked until staff select an appliance.

## Technician management
- [x] Phase 1 includes admin profiles, phone numbers, appliance specializations, active status and manual booking assignment.
- [ ] Future phases cover technician login, live location, attendance, automated assignment and commission.

## Notifications and integrations
- [x] Owner and optional customer email, call and WhatsApp links, and configurable Maps, Analytics and Search Console.
- [ ] Verify Brevo delivery and set live contact details and Google values.
- [ ] Set up automated WhatsApp, SMS, OTP and payments after provider onboarding.

## Admin architecture
- [x] Customer records, booking status history and audited status edits.
- [x] Owner/staff access and filtered, owner-only booking CSV.
- [x] Service area PIN management and published AMC plans.
- [x] Render startup caches and scheduled backup workflow.
- [ ] Provision private backup and media buckets, configure the workflow and verify a restore.

## Public feedback and error pages
- [x] Add loading feedback to public forms and slow internal navigation.
- [x] Add a branded 404, refresh the booking thank-you page and add HTML email templates with plain-text alternatives.
- [x] Fit appliance SVG artwork to its viewport and show a fallback for custom categories.

## 09 · Stitch design system · In progress · Local implementation
- [x] Apply the Warm Utility brand palette, locally bundled Plus Jakarta Sans and Radio Canada Big, fluid spacing, warm surfaces, rounded controls and teal footer across public templates.
- [x] Match the Filament primary color and font to the new public brand.
- [x] Add an admin-managed service-area PIN checker with CSRF protection, rate limiting, honest unavailable/unconfigured states and a non-JavaScript fallback.
- [x] Add active-category price tabs with server-rendered active service prices and existing booking links; category/service records remain editable in admin.
- [x] Add editable homepage expectation copy and document how all new page content maps to admin resources.
- [x] Build Vite assets, compile Blade views, lint route/provider PHP, confirm the admin login route and check the PIN endpoint's unconfigured state locally.
- [x] Check 11 public routes and admin login for HTTP errors and horizontal overflow at eight viewport widths (360–1920 px). All 96 checks passed in Edge.
- [x] Load the signed-in dashboard and 15 admin resource pages at 360, 768, and 1440 px against an isolated database. No HTTP errors, login redirects, or document overflow.
- [x] Pass all 26 Laravel tests, including admin updates, uploads and settings, and public copy and SEO rendering.
- [x] Complete a booking and submit AMC, commercial and contact enquiries in Edge with an isolated database. Verify the delayed booking indicator, confirmation reference, and missing-page behavior.
- [x] Capture representative public and signed-in admin screens at 390, 768, and 1440 px. Inspect homepage, booking, dashboard, and settings captures. Correct the header CTA wrapping and verify one line with no document overflow at 360, 375, 390, 480, and 768 px.

## Public copy and mobile action review

- [x] Clarify default demo and contact copy, correct homepage heading spacing, and remove the duplicate footer booking arrow.
- [x] Check 12 routes in Edge at 390 px, including both sticky action hover states. Build and all 26 Laravel tests passed.

## Stitch blue and red refresh


- Reuse one page banner for the category, service and booking screens and retain the existing booking submission flow.
- Align the homepage, shared navigation, footer and admin colors to the new design.
- Restrict Employee access to operational records and include both roles in the private local seed configuration.

## Homepage service slider and trust section

- [x] Center appliance labels and use responsive Slick Carousel with keyboard and swipe navigation.
- [x] Add admin management for homepage trust cards, including icons, order and publication status.
- [x] Display the first published customer review by position, with an optional photo and star rating managed in Customer Reviews.
- [x] Tighten the header and appliance selection cards, and align Select buttons across each row.
- [x] Audit CMS coverage and group the header contact and booking actions with responsive styling.
- [x] Document admin access, daily workflows, CMS controls and hosting in the admin guide.
- [x] Add CMS controls for policy section ordering, selected fallback images and transactional email copy.
- [x] Add custom public pages, editable navigation, built-in page layouts, appliance fallback uploads and HTML email layout controls.
