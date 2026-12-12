# Public content and SEO architecture

1. Keep the existing public routes and booking workflows. Add a Site Pages editor for each public template and a Shared Website Copy editor for navigation, form labels, actions and other reusable strings.
2. Store text overrides and SEO settings in the database. Maintain versioned defaults in code so current pages continue to render on upgrade. Group editing fields by page and show the current effective values.
3. Keep banners, FAQs, testimonials, categories, services and business contact details in their current resources. Extend category SEO there. Use escaped text and validated image uploads. Keep routes, validation, authentication, and scripts under application control.
4. Resolve metadata through one service. Support per-page title, description, social image and index preference, with self-referencing canonical URLs, structured data and a sitemap that excludes noindex content. Keep booking confirmations and admin pages private. Keep development pages out of search results.
5. Verify save-to-render behavior, SEO output, fallback content, sitemap filtering, upload limits and existing public flows. Document the editing workflow and production checks.
