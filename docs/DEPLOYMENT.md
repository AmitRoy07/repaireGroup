# Future hosting
Deployment pending approval. Require compatible PHP with intl, MariaDB, dedicated database user, HTTPS and web root public. Configure protected environment secrets, production mode, debug off and approved SMTP. Back up before migrations. Build locked dependencies and Vite assets. Exclude demo prices. Verify access controls and smoke test before launch.

## Vercel deployment
Use the Container preset with Dockerfile.vercel. Set APP_ENV=production, APP_DEBUG=false, APP_URL to the deployment URL and a project-specific APP_KEY. Configure a reachable MySQL or MariaDB database with TLS and use database sessions and cache. Run migrations from an authorized machine using php artisan migrate --force. Use an approved catalogue and create the first administrator with php artisan repair:admin. The default demo seeders are restricted to local and test environments.

The container filesystem is ephemeral. Set MEDIA_DISK=s3 and configure AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, AWS_DEFAULT_REGION, AWS_BUCKET and the public AWS_URL. Use a bucket or endpoint that supports public-read uploads, and verify admin uploads and public image URLs. Existing local media must be copied to the same relative paths in the bucket. Verify the website, admin login, booking and enquiry flows against the deployed database before launch.

## Notifications and Google integrations

Set MAIL_NOTIFICATION_ADDRESS to the owner's inbox. Admin Settings can override it. For Brevo SMTP, set MAIL_MAILER=smtp, MAIL_HOST=smtp-relay.brevo.com, MAIL_PORT=2525, MAIL_REQUIRE_TLS=true, MAIL_USERNAME to the technical SMTP login, MAIL_PASSWORD to the SMTP key, and MAIL_FROM_ADDRESS to a verified sender. Store SMTP secrets in the hosting dashboard. Render Free blocks ports 25, 465, and 587. Verify delivery to the owner and a test customer from the deployed app before enabling real bookings.

The Render blueprint uses Brevo's HTTPS transactional email API. Set BREVO_API_KEY to a Brevo API key, MAIL_FROM_ADDRESS to a sender verified in Brevo, and MAIL_NOTIFICATION_ADDRESS to the owner's inbox in Render's environment settings. The API key stays in the hosting environment. Verify delivery to both recipients after deployment.

Add the confirmed phone and WhatsApp number, including country code, in Admin Settings. Set GOOGLE_MAPS_PLACE to the confirmed public address, GOOGLE_ANALYTICS_ID to the GA4 measurement ID, and GOOGLE_SITE_VERIFICATION to the Search Console HTML-tag token. Verify ownership and submit /sitemap.xml in Search Console. The demo remains excluded from indexing.

Automated WhatsApp requires a WhatsApp Business sender and approved templates. SMS and mobile OTP require a provider and sender configuration. Payment requires an approved merchant account and webhook setup.

## Admin operations

Use Bookings to filter by technician, customer, category, visit date or status. The status history shows changes made after the upgrade and records the status found during migration for older bookings. The CSV export follows the current booking filters and excludes contact details. The owner can create and revoke staff access in Admin users. Existing admin accounts retain owner access. Use the private repair:admin command for additional owners.

A service-area list starts unrestricted. Adding any service-area record enables PIN checking. Bookings are then accepted only for active PIN codes. Publish only client-approved AMC plans.

## Scheduled PostgreSQL and media backups

Configure a dedicated PostgreSQL backup connection with TLS and read access. Use a dedicated AWS IAM identity with read access to the media bucket and permission to write only to the backup prefix. Block public access to the backup bucket and set its retention policy. In GitHub Actions secrets set BACKUP_DATABASE_URL, BACKUP_AWS_ACCESS_KEY_ID and BACKUP_AWS_SECRET_ACCESS_KEY. In Actions variables set BACKUP_AWS_REGION, BACKUP_MEDIA_BUCKET and BACKUP_BUCKET. Set REPAIR_BACKUPS_ENABLED=true after both buckets exist. The workflow targets AWS S3 for both buckets.

Run Repair Group backup manually and verify the encrypted archive appears in the private bucket. Download it to a protected environment and restore the dump with pg_restore into a disposable PostgreSQL database. Restore the media directory to a separate test bucket and verify a booking and an image before relying on scheduled backups. GitHub Actions then runs nightly at 20:30 UTC. Failed executions appear in Actions. Render startup logs show migration and runtime failures.

### S3-compatible endpoints

Set BACKUP_S3_ENDPOINT to the private destination endpoint. Set BACKUP_RECIPIENT_KEY to the armored public key for the owner who will restore backups. Keep the matching private key offline. The workflow encrypts each archive with this public key before sending it to a custom endpoint. Use the backend's required region for BACKUP_AWS_REGION. Set MEDIA_S3_ENDPOINT for a custom media source and configure its separate read-only MEDIA_BACKUP_ACCESS_KEY and MEDIA_BACKUP_SECRET_KEY in GitHub Actions. Decrypt a test archive before following the database and media restore steps above.
