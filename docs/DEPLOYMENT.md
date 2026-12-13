# Future hosting
Deployment pending approval. Require compatible PHP with intl, MariaDB, dedicated database user, HTTPS and web root public. Configure protected environment secrets, production mode, debug off and approved SMTP. Back up before migrations. Build locked dependencies and Vite assets. Exclude demo prices. Verify access controls and smoke test before launch.

## Vercel deployment
Use the Container preset with Dockerfile.vercel. Set APP_ENV=production, APP_DEBUG=false, APP_URL to the deployment URL and a project-specific APP_KEY. Configure a reachable MySQL or MariaDB database with TLS and use database sessions and cache. Run migrations from an authorized machine using php artisan migrate --force. Use an approved catalogue and create the first administrator with php artisan repair:admin. The default demo seeders are restricted to local and test environments.

The container filesystem is ephemeral. Set MEDIA_DISK=s3 and configure AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, AWS_DEFAULT_REGION, AWS_BUCKET and the public AWS_URL. Use a bucket or endpoint that supports public-read uploads, and verify admin uploads and public image URLs. Existing local media must be copied to the same relative paths in the bucket. Verify the website, admin login, booking and enquiry flows against the deployed database before launch.
