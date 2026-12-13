# Future hosting
Deployment pending approval. Require compatible PHP with intl, MariaDB, dedicated database user, HTTPS and web root public. Configure protected environment secrets, production mode, debug off and approved SMTP. Back up before migrations. Build locked dependencies and Vite assets. Exclude demo prices. Verify access controls and smoke test before launch.

## Vercel deployment
Use the Container preset with Dockerfile.vercel. Set APP_ENV=production, APP_DEBUG=false, APP_URL to the deployment URL and a project-specific APP_KEY. Configure a reachable MySQL or MariaDB database with TLS and use database sessions and cache. Run migrations from an authorized machine using php artisan migrate --force. Use an approved catalogue and create the first administrator with php artisan repair:admin. The default demo seeders are restricted to local and test environments.

The container filesystem is ephemeral. Set MEDIA_DISK=s3 and configure AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, AWS_DEFAULT_REGION, AWS_BUCKET and the public AWS_URL. Use a bucket or endpoint that supports public-read uploads, and verify admin uploads and public image URLs. Existing local media must be copied to the same relative paths in the bucket. Verify the website, admin login, booking and enquiry flows against the deployed database before launch.

## Notifications and Google integrations

Set MAIL_NOTIFICATION_ADDRESS to the owner's inbox. Admin Settings can override it. For Brevo SMTP, set MAIL_MAILER=smtp, MAIL_HOST=smtp-relay.brevo.com, MAIL_PORT=2525, MAIL_REQUIRE_TLS=true, MAIL_USERNAME to the technical SMTP login, MAIL_PASSWORD to the SMTP key, and MAIL_FROM_ADDRESS to a verified sender. Store SMTP secrets in the hosting dashboard. Render Free blocks ports 25, 465, and 587. Verify delivery to the owner and a test customer from the deployed app before enabling real bookings.

Add the confirmed phone and WhatsApp number, including country code, in Admin Settings. Set GOOGLE_MAPS_PLACE to the confirmed public address, GOOGLE_ANALYTICS_ID to the GA4 measurement ID, and GOOGLE_SITE_VERIFICATION to the Search Console HTML-tag token. Verify ownership and submit /sitemap.xml in Search Console. The demo remains excluded from indexing.

Automated WhatsApp requires a WhatsApp Business sender and approved templates. SMS and mobile OTP require a provider and sender configuration. Payment requires an approved merchant account and webhook setup.
