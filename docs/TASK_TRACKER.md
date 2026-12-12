# Repair Group milestone checklist

12 December 2026 · Local preview. See REQUIREMENTS.md sections 6, 20 and 24 for the public templates, phase order and acceptance criteria.

## 01 · Environment · High priority · Blocked for admin
- [x] Verified Laravel 13, PHP 8.5, Composer, Git, MariaDB, Node and npm.
- [ ] Windows Application Control prevents loading intl on the development machine, including a verified PHP 8.4 build. Composer confirmed Filament 5 requires it. Obtain a policy-approved PHP runtime with intl.

## 02 · Foundation · High priority · Partial
- [x] All nine core tables, sample catalogue, Eloquent relationships, Livewire 4, tested admin authorization gate, Blade and Vite build.
- [ ] Install Filament after phase 01. Connect the gate to panel access and verify login and denial paths.

## 03 · Homepage · High priority · Preview working
- [x] Shared responsive header, search, service cards, process, plans, commercial highlights, reviews empty state, FAQs, area information, contact, footer and mobile actions.
- [ ] Approve branding, images and business details. The call action requires a configured phone number.

## 04 · Public pages · High priority · Ten local templates working
- [x] Home, service categories, service details, booking, confirmation, about, AMC / CAMC, commercial, reviews and contact.
- [ ] Approve factual business history, contact details, final rates, service inclusions, warranty, imagery and testimonials. Replace preview copy before production.

## 05 · Backend and admin · High priority · Partial
- [x] Validated bookings, snapshots, reference, time checks, duplicate token rejection and private confirmation. Rate-limited contact, maintenance and commercial enquiries. Public content visibility checks.
- [ ] Filament login, dashboard, categories, services, booking management, enquiries, banners, testimonials, FAQs and settings. Verify file upload restrictions and permissions.

## 06 · Integrations · Medium priority · Partial
- [x] Local owner mail logging, safe handling of send failures, conditional phone and WhatsApp links, SEO metadata, sitemap, robots rules and structured data.
- [ ] Confirm owner email, phone, WhatsApp number with country code, business address and social links. Verify SMTP in staging, accessibility and performance. Maps and analytics require approval.

## 07 · Testing · High priority · Partial
- [x] 9 PHPUnit tests, 83 assertions. Edge navigation, search, isolated booking through confirmation and all three enquiry submissions passed. Overflow checks covered ten template types at eight widths.
- [ ] Admin operations, MariaDB write-path integration, real content, accessibility and final acceptance.

## 08 · Delivery · High priority · Partial
- [x] Local startup, seed data, frontend build and initial hosting guidance.
- [ ] Complete acceptance, update handover notes and verify a clean installation. No live deployment.
