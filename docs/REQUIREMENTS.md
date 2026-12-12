# 1. PROJECT OVERVIEW

- Project name: Repair Group
- Project type: Small business service booking website
- Industry: Home appliance repair, maintenance and commercial HVAC services
- Target audience: Residential and commercial customers
- Target location: Kolkata and surrounding areas, India
- Public website scope: 10 core page templates
- Development approach: AI-led, developer-supervised
- Initial deployment: Local development environment
- Future deployment: Laravel-compatible production hosting

The website should allow customers to browse appliance categories, view available services and pricing, submit booking requests and contact the business.

The business owner should be able to manage services, prices, bookings, enquiries and selected website content through an administration panel.

Do not develop a marketplace, ERP or advanced field-service management system.
# 3. MANDATORY TECHNOLOGY STACK

Use the following technologies:

- Backend: Laravel
- Programming language: PHP
- Frontend templating: Laravel Blade
- CSS framework: Tailwind CSS
- Custom styling: SCSS
- Frontend interactions: Vanilla JavaScript and Alpine.js where necessary
- Dynamic components: Livewire where required
- Admin panel: Filament
- Database: MySQL or compatible MariaDB
- Asset bundler: Vite
- Dependency management: Composer and npm
- Authentication: Laravel and Filament authentication
- Email: Laravel Mail with configurable SMTP
- Version control: Git
- Automated testing: Laravel-compatible PHPUnit or Pest
- Browser testing: Playwright where supported
- Code formatting: Laravel Pint

Use supported and mutually compatible package versions.

Configure Tailwind CSS and custom SCSS as separate Vite stylesheet entry points where required for compatibility.

Do not use:

- Bootstrap
- React
- Angular
- Vue
- Figma
- WordPress
- Docker unless specifically approved
- Microservices
- Unnecessary third-party packages
- Separate frontend and backend applications

Use a modular monolithic Laravel architecture.
# 4. DESIGN REQUIREMENTS

Use the supplied Repair Group desktop and mobile reference images as the primary visual direction.

Do not create Figma designs, wireframes or separate design prototypes.

Implement the actual website directly using Laravel Blade, Tailwind CSS and custom SCSS.

The visual design should be:

- Professional
- Modern
- Clean
- Mobile-first
- Trustworthy
- Conversion-focused
- Suitable for an Indian home appliance service business

Use the following proposed brand direction:

- Primary colour: Deep navy blue
- Secondary colour: Professional blue
- Accent colour: Red
- Background: White and light blue-grey
- Typography: Clean, modern sans-serif fonts
- Consistent spacing, border radius, shadows and iconography

Extract the visual design direction from the supplied references rather than copying every element blindly.

Improve spacing, typography, alignment, accessibility and responsive behaviour wherever necessary.

Use reusable design tokens and CSS variables.

Create a consistent visual system for:

- Buttons
- Form controls
- Service cards
- Category cards
- Section headings
- Banners
- Breadcrumbs
- Testimonials
- Badges
- Navigation
- Alerts
- Empty states
- Loading states

Avoid excessive animations, unnecessary gradients and generic template-like designs.

Do not invent customer reviews, verified ratings, certifications or business claims. Use clearly identified development placeholders until approved content is provided.
# 5. RESPONSIVE DESIGN

The website must work properly across:

- Small mobile devices
- Standard mobile devices
- Tablets
- Laptops
- Desktop monitors
- Large desktop screens

Test representative viewport widths:

- 360px
- 390px
- 480px
- 768px
- 1024px
- 1280px
- 1440px
- 1920px

Ensure:

- No horizontal overflow
- Proper text wrapping
- Consistent container alignment
- Accessible touch targets
- Responsive images
- Functional mobile navigation
- Mobile-friendly booking forms
- Sticky mobile booking and call-to-action buttons where appropriate

Desktop and mobile layouts should follow the supplied reference images while remaining practical and responsive.
# 6. WEBSITE SITEMAP

Develop the following 10 core public page templates.

## Page 01 — Home

Include:

- Top information bar
- Responsive header
- Logo and navigation
- Hero banner
- Book a Service button
- Call Now button
- Appliance service categories
- AMC and commercial service highlights
- Why Choose Us section
- How It Works section
- Customer testimonials
- Service area information
- Contact call-to-action
- Footer
- Mobile sticky booking and call buttons

## Page 02 — Service Categories

Display all active appliance categories dynamically.

Each category card should include:

- Category image
- Category name
- Short description
- Available appliance types
- View Services button

## Page 03 — Dynamic Service Details

Create one reusable service details template.

Include:

- Category-specific banner
- Breadcrumb navigation
- Category introduction
- Appliance image
- Available services
- Service descriptions
- Service pricing
- Service inclusions
- Warranty information where applicable
- Frequently asked questions
- Book Now buttons

Example URLs:

- /services/ac
- /services/refrigerator
- /services/washing-machine
- /services/microwave
- /services/geyser
- /services/tv
- /services/office-ac

Do not hardcode separate templates for each appliance.

## Page 04 — Service Booking

Display the selected service and current price.

Booking fields:

- Customer full name
- Mobile number
- Email address — optional
- Service address
- PIN code
- Preferred service date
- Preferred time slot
- Additional instructions — optional

Include proper validation, error messages and duplicate submission protection.

Customers must be able to submit bookings without creating an account.

## Page 05 — Booking Confirmation

Display:

- Booking reference number
- Successful submission message
- Selected service
- Preferred appointment details
- Information that the business will contact the customer to confirm the appointment
- Return to Home button
- Contact business button

Do not expose customer information through predictable public URLs.

## Page 06 — About Us

Include:

- Company introduction
- Business experience
- Service approach
- Mission and values
- Why Choose Us
- Contact call-to-action

## Page 07 — AMC / CAMC

Include:

- Annual Maintenance Contract information
- Comprehensive Annual Maintenance Contract information
- Residential and commercial maintenance services
- Benefits
- AMC enquiry form

## Page 08 — Commercial Services

Include:

- Office AC services
- Commercial HVAC services
- VRF / VRV services
- Institutional maintenance
- Tender and commercial projects
- Business enquiry form

## Page 09 — Customer Reviews

Display approved customer testimonials dynamically.

Do not display fabricated ratings or Google review counts.

## Page 10 — Contact Us

Include:

- Business contact details
- Phone number
- Email address
- Business hours
- Service areas
- WhatsApp contact
- Google Maps embed when approved
- Contact enquiry form
# 7. SERVICE CATEGORY MANAGEMENT

Create database-driven appliance categories.

Initial development categories:

- Air Conditioner
- Refrigerator / Deep Freezer
- Washing Machine
- Microwave Oven
- Geyser / Water Heater
- Television
- Office AC / Commercial HVAC

Category fields:

- Name
- Slug
- Short description
- Full description
- Category image
- Banner image
- Appliance types
- Display order
- Active status
- SEO title
- SEO description

Administrators must be able to create, update, activate, deactivate and manage categories.

Prevent accidental deletion of categories containing historical booking records.
# 8. SERVICE AND PRICING MANAGEMENT

Each appliance category can contain multiple services.

Service fields:

- Category ID
- Service name
- Slug
- Short description
- Full description
- Regular price
- Optional offer price
- Pricing type: fixed or starting from
- Service inclusions
- Service exclusions
- Warranty information
- Service icon or image
- Display order
- Active status

Create sample AC services for development:

- AC General Service
- AC Cooling Problem
- AC Gas Charging
- AC Installation
- AC Uninstallation

Use illustrative prices from the supplied reference designs only as development seed data.

The reference images contain inconsistent service prices. Final production prices must be approved by the business owner.

All booking prices must be retrieved and validated on the server.

Never trust a price submitted by the browser.
# 9. BOOKING MANAGEMENT SYSTEM

Implement the following customer workflow:

Home → Select Category → Select Service → Submit Booking → Booking Confirmation.

When a booking is submitted:

1. Validate customer information.
2. Verify that the selected service is active.
3. Retrieve the current service price from the database.
4. Generate a unique booking reference.
5. Store the booking in the database.
6. Preserve the selected service name and price as historical snapshots.
7. Set the initial booking status to Pending.
8. Notify the business owner through the configured email system.
9. Display the booking confirmation page.

Use database transactions where necessary.

Booking statuses:

- Pending
- Confirmed
- Completed
- Cancelled

The business owner will manually contact the customer and confirm the appointment.

The preferred appointment date and time represent customer preferences, not guaranteed availability.

Do not implement real-time scheduling, automated technician assignment or online payment.

A failed email notification must not cause an otherwise successful booking to be lost.
# 10. ADMIN PANEL

Use Filament to create a functional, responsive administration panel.

Do not build a separate custom admin UI from scratch.

Admin URL:

/admin

Implement the following nine administration modules.

## Dashboard

Display:

- Total bookings
- Pending bookings
- Confirmed bookings
- Completed bookings
- Cancelled bookings
- Recent bookings
- Recent enquiries

## Categories

Manage appliance categories, images, descriptions and display order.

## Services

Manage services, descriptions, pricing, category relationships and availability.

## Bookings

Provide:

- Booking listing
- Booking details
- Search by reference number or customer mobile number
- Date filtering
- Status filtering
- Category filtering
- Booking status updates
- Internal administrative notes

## Enquiries

Manage:

- Contact enquiries
- AMC enquiries
- Commercial enquiries

Allow administrators to mark enquiries as new, contacted or closed.

## Banners

Manage homepage banners, images, text, CTA labels, CTA links and display order.

## Testimonials

Manage customer names, review text, optional images, ratings and publication status.

## FAQs

Manage general and category-specific frequently asked questions.

## Settings

Manage:

- Business name
- Logo
- Phone number
- WhatsApp number
- Email address
- Business address
- Business hours
- Service areas
- Social media links
- Notification email address

Use standard Filament components wherever possible.

All administration functionality must be protected by authentication and authorization.
# 11. DATABASE ARCHITECTURE

Create a normalized and maintainable database using Laravel migrations.

Proposed core tables:

1. users
2. categories
3. services
4. bookings
5. enquiries
6. banners
7. testimonials
8. faqs
9. settings

Laravel framework-specific tables may be added as required.

Core relationships:

- Category has many services.
- Service belongs to category.
- Service has many bookings.
- Booking belongs to service.
- Category can have many FAQs.

For the initial scope, store customer contact information directly within each booking.

Do not create a separate customer CRM.

Use:

- Foreign key constraints
- Appropriate indexes
- Unique constraints
- Decimal columns for currency
- Timestamps
- Appropriate nullable fields
- Soft deletion or restricted deletion where historical records must be preserved

Create database factories and seeders for development and testing.

Use a dedicated local database named repair_group.

Do not modify any existing unrelated database.
# 12. PROJECT FOLDER ARCHITECTURE

Maintain standard Laravel conventions.

Organize the application using:

- app/Models
- app/Enums
- app/Http/Controllers
- app/Http/Requests
- app/Services
- app/Policies
- app/Notifications
- app/Filament
- database/migrations
- database/seeders
- database/factories
- resources/views/layouts
- resources/views/components
- resources/views/pages
- resources/views/services
- resources/views/bookings
- resources/views/emails
- resources/css
- resources/scss
- resources/js
- routes
- tests/Feature
- tests/Unit
- docs

Keep controllers lightweight.

Use dedicated Form Request classes for validation.

Use service classes for booking-related business logic when appropriate.

Avoid unnecessary abstraction and overengineering.
# 13. FRONTEND STYLING ARCHITECTURE

Use Tailwind CSS for:

- Layout
- Grid
- Flexbox
- Spacing
- Responsive behaviour
- Utility styling

Use custom SCSS for:

- Brand-specific components
- Complex visual styling
- Custom animations
- Header and navigation
- Hero banners
- Service cards
- Forms
- Reusable visual patterns

Organize SCSS using:

- abstracts/_variables.scss
- abstracts/_mixins.scss
- abstracts/_functions.scss
- base/_global.scss
- base/_typography.scss
- components/_buttons.scss
- components/_cards.scss
- components/_forms.scss
- layouts/_header.scss
- layouts/_footer.scss
- pages/_home.scss
- pages/_services.scss
- pages/_booking.scss
- app.scss

Use modern Sass module syntax.

Avoid excessive CSS specificity, duplicated styling and unnecessary inline styles.

Keep public website styling isolated from Filament admin styling.
# 14. REUSABLE BLADE COMPONENTS

Create reusable components for:

- Header
- Footer
- Navigation
- Mobile navigation
- Hero banner
- Breadcrumb
- Section heading
- Service category card
- Service price card
- Primary button
- Secondary button
- Form input
- Select input
- Textarea
- Validation message
- Testimonial card
- FAQ accordion
- Contact CTA
- Status badge
- Empty state
- Alert message
- Mobile sticky CTA

Do not duplicate large HTML structures across pages.
# 15. SECURITY REQUIREMENTS

Implement:

- CSRF protection
- Server-side validation
- Secure admin authentication
- Authorization policies where necessary
- SQL injection prevention
- XSS prevention
- Booking form rate limiting
- Enquiry form rate limiting
- Secure file upload validation
- Server-side price verification
- Duplicate booking submission protection
- Secure session handling
- Protection of customer personal information

Validate uploaded file types and sizes.

Do not expose secrets, database credentials or SMTP credentials in source code.

Keep sensitive configuration in environment variables.

Never commit the .env file to Git.

Provide a properly configured .env.example file.

Disable debug mode in production configuration.
# 16. SEO AND PERFORMANCE

Implement:

- Dynamic page titles
- Meta descriptions
- Semantic HTML
- Canonical URLs
- XML sitemap
- robots.txt
- Open Graph metadata
- LocalBusiness structured data using approved business information
- Relevant Service structured data
- Image alt attributes
- Lazy loading where appropriate
- Optimized image assets
- Efficient database queries
- Pagination where required
- Production asset compilation

Prevent indexing of admin pages and private booking confirmation pages.

Do not use fabricated business ratings in structured data.

Ensure accessibility through appropriate labels, keyboard navigation, visible focus states and readable colour contrast.
# 17. INTEGRATIONS

Include:

- Click-to-call functionality
- WhatsApp click-to-chat
- Configurable SMTP email notifications
- Google Maps embed when business location is supplied
- Optional Google Analytics configuration

Use development-safe email logging or a local mail testing solution until actual SMTP credentials are provided.

Do not send test emails to real customers.

Do not integrate paid APIs without approval.
# 18. OUT OF SCOPE


Do not implement:

- Customer registration or login
- Customer dashboard
- Technician management
- Technician login
- Live technician tracking
- Online payments
- SMS notifications
- OTP verification
- Automated WhatsApp Business API
- Real-time appointment availability
- Advanced CRM
- Inventory management
- Invoice generation
- Coupon system
- Multi-branch management
- Advanced reporting
- Mobile applications
- Multilingual functionality
- Comprehensive CMS for every page
- Marketplace functionality

The architecture should remain extensible for future development without implementing these features now.
# 20. DEVELOPMENT PHASES

Execute development in the following order.

## Phase 01 — Environment verification

- Verify existing software.
- Resolve PHP and Composer requirements.
- Check PHP extensions.
- Verify database connectivity.
- Confirm compatible dependency versions.
- Initialize the project workspace.

## Phase 02 — Architecture and foundation

- Install Laravel.
- Configure environment variables.
- Initialize Git.
- Install frontend dependencies.
- Configure Tailwind CSS and SCSS.
- Configure Filament.
- Create database migrations.
- Create models, relationships and seeders.
- Create project documentation.

## Phase 03 — Global UI and homepage

- Establish design tokens.
- Build reusable components.
- Implement responsive header and footer.
- Develop homepage.
- Test desktop and mobile layouts.
- Present the working homepage for visual approval.

Do not wait for approval to continue unrelated backend foundation work, but do not finalize all remaining visual layouts before the homepage direction is approved.

## Phase 04 — Public website pages

- Implement service category listing.
- Implement dynamic service details.
- Implement booking interface.
- Implement booking confirmation.
- Implement remaining business pages.
- Complete responsive behaviour.

## Phase 05 — Backend and administration

- Complete category management.
- Complete service management.
- Complete booking functionality.
- Complete enquiry functionality.
- Configure Filament administration resources.
- Implement banners, testimonials, FAQs and settings.

## Phase 06 — Integrations and optimization

- Configure email notifications.
- Add WhatsApp and phone links.
- Implement SEO functionality.
- Optimize assets and database queries.
- Review accessibility.

## Phase 07 — Testing and refinement

- Execute automated tests.
- Test customer booking flow.
- Test admin operations.
- Test form validation.
- Test inactive services.
- Test booking price manipulation protection.
- Test duplicate submissions.
- Test responsive layouts.
- Fix identified issues.
- Review application logs.

## Phase 08 — Local delivery

- Verify all public pages.
- Verify all administration modules.
- Build production frontend assets.
- Prepare database seed data.
- Prepare local startup instructions.
- Document known limitations.
- Prepare deployment instructions for future hosting.
- Deliver the complete working project locally.

Do not deploy to a live production server without my approval.
# 24. TESTING AND ACCEPTANCE CRITERIA

The project is considered locally complete when:

- Laravel starts successfully.
- The database connects successfully.
- All migrations execute successfully.
- Frontend assets compile successfully.
- All 10 public page templates function.
- Appliance categories are database-driven.
- Services and pricing are database-driven.
- Customers can submit valid bookings.
- Invalid bookings are rejected correctly.
- Booking references are generated.
- Booking prices are preserved accurately.
- Administrators can authenticate.
- Administrators can manage categories and services.
- Administrators can view and update bookings.
- Enquiry forms function correctly.
- Homepage banners and testimonials are manageable.
- FAQs and global settings are manageable.
- Mobile and desktop layouts are verified.
- No known critical application errors remain.
- Relevant automated tests pass.
- Production assets build successfully.
- Project documentation is complete.

Do not mark a feature as completed unless it has been implemented and appropriately verified.

Clearly distinguish between implemented, tested, partially tested and pending functionality.
