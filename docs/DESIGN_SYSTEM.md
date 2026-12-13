# Repair Group design system

The public site and Filament administration use the Stitch direction “Repair Group — Warm Utility” as the shared brand reference. The implementation is built in the Laravel Blade, Tailwind, SCSS and Vite application; it does not depend on a separate design export at runtime.

## Tokens

| Role | Value | Use |
| --- | --- | --- |
| Warm paper | `#FBF9F6` | Main page background |
| Surface | `#FFFEFA` | Cards, forms and content panels |
| Primary terracotta | `#9B2F00` | Main actions, highlighted words and price emphasis |
| Deep teal | `#006A63` | Secondary actions, confirmation and footer |
| Link blue | `#0051AF` | Links and keyboard focus |
| Ink | `#20262B` | Body and heading text |
| Tinted surface | `#F3EEE7` | Supporting panels and process band |
| Fine border | `#E4DDD3` | Card and form boundaries |

Body text uses locally bundled Plus Jakarta Sans. Headings use locally bundled Radio Canada Big. Currency and PIN values use a monospace face. The shared container maxes out at 1280px with fluid gutters. Section spacing scales from 64px to 104px. Cards use a 20px radius; primary actions and category filters use pill shapes. Motion is restrained and disabled for reduced-motion preferences.

## Page patterns

- The homepage combines the admin-managed banner, active catalogue, responsive PIN checker, expectation summary, active service prices, maintenance and commercial entry points, booking steps, published reviews, FAQs and service-area contact action.
- Prices are rendered from active `Service` records and `amount()` on the server. The category tabs only change which already-rendered price panel is visible; each action points to the existing booking flow.
- The PIN checker reads the admin-managed service area list. It reports listed, unlisted or not-yet-configured states and does not promise a slot or immediate appointment confirmation. Requests are CSRF protected and rate limited.
- Service, booking, confirmation, category, enquiry, legal and error views share the same tokens, forms, borders, typography and spacing. The mobile booking and call controls keep the shared brand colors.
- Filament uses the same primary terracotta and Plus Jakarta Sans in the light color scheme, while retaining its standard admin interactions and accessible component behavior.

## Admin content controls

| Website area | Admin control |
| --- | --- |
| Hero heading, description, image and action | Banners; fallback copy in Site Pages |
| Navigation, footer and shared wording | Site Pages → Shared Website Copy |
| Homepage headings, steps and expectation cards | Site Pages → Home |
| Appliance cards, price panels and category tabs | Categories and Services; only active records publish |
| PIN checker coverage | Service Areas; activate or deactivate PIN records |
| FAQ list and image description | FAQs and Settings |
| Reviews | Testimonials; only active records publish |
| Contact data, logo, FAQ image and business area | Settings |
| Page-specific SEO | Site Pages; categories also have category-level fields |

The design tokens and layout rules are code-managed; business copy, catalogue values, availability and public imagery remain manageable through the existing admin resources. Do not add ratings, certifications, guarantees, technician credentials or coverage claims unless the business has supplied and approved them.

## Verification notes

The Vite production build and Blade view compilation are the basic release checks for design changes. Check the shared header, footer, hero, catalogue, price tabs, forms, confirmation and admin sign-in at mobile and desktop widths after changing layout rules. Pricing, service-area status, bookings and admin authentication must continue to use server-side application records and policies.
