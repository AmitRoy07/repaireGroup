# Repair Group design system

The four latest desktop screens in the [Repair Group Stitch project](https://stitch.google.com/projects/4765267748370361603) are the reference for the homepage, appliance selection, service pricing and booking. The Laravel templates share the header, footer, banner, service identity and form styles.

| Role | Value | Use |
| --- | --- | --- |
| Royal blue | #0D47A1 | Hero and page banners, selection actions |
| Crimson | #B6171E | Booking buttons and prices |
| Navy | #0A2540 | Utility strip and footer |
| Ice white | #F6F9FE | Page background |
| White | #FFFFFF | Cards and form panels |
| Ink | #10253C | Page text |

Headings use Radio Canada Big and body text uses Plus Jakarta Sans. The layout stacks on narrow screens. The sticky header and mobile booking actions retain keyboard focus styling and respect reduced motion preferences.

## Page patterns

- Home shows the hero, appliance catalogue, maintenance and commercial shortcuts, trust points, and reviews when published.
- Appliance selection uses responsive category cards with direct links to pricing.
- Service pricing reads active services and prices from the catalogue. Each booking link carries the selected service ID.
- Booking shows the selected service and its current price, then collects contact details and visit preferences. Confirmation remains subject to a follow-up call.
- Contact contains the service area PIN checker. Coverage comes from Service Areas and does not reserve an appointment.

## Admin controls

| Website area | Admin control |
| --- | --- |
| Hero image, copy and action | Banners or fallback fields in Site Pages |
| Header and footer copy | Site Pages → Shared Website Copy |
| Appliance images and service prices | Categories and Services |
| Published reviews | Testimonials |
| PIN coverage | Service Areas |
| Business name, logo and contacts | Settings |
| Search and sharing metadata | Site Pages and Categories |

Stitch sample ratings, contact details, service claims and prices require approved business data. The original Stitch photos were visible in previews, but the export did not supply usable image files. Current pages accept admin uploads and use existing fallback artwork.
