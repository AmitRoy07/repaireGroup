# Verification
Run php artisan test for the in-memory SQLite suite, including content publication, authorization, booking, enquiry, mail failure and metadata checks.

With the local preview and seeded data on port 8000, run node tests/layout.mjs and node tests/journey.mjs using Microsoft Edge. The first checks nine routes across eight widths. The second checks the mobile menu, search and slot selection.

Run node tests/submission.mjs with PHP on the process PATH and port 8176 available. It creates a separate SQLite database in the temporary directory, uses the array mailer, submits a booking, checks the confirmation across eight widths and submits all three enquiry types.

Remaining acceptance work is tracked in TASK_TRACKER.md.
Run php artisan test --filter=AdminTest for panel access, account provisioning, resource forms, uploads, filters and price preservation. Manually verify sign-in, profile and dashboard at desktop and mobile widths.
