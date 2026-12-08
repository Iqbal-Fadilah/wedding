# Wedding Invitation

Responsive digital wedding invitation inspired by the supplied screen recording.

## Features
- Public, read-only invitation page.
- One-time admin setup and password-protected admin panel.
- Admin can edit names, event details, story text, bank/gift details and upload photos.
- Changes are saved to data.json and appear on the public invitation.
- Guest wishes and attendance are submitted separately from admin editing.
- Server-side session and CSRF checks protect all write operations.

## Install on PHP hosting
1. Upload the repository contents to your PHP hosting directory (PHP 8.0+ recommended).
2. Ensure PHP can write to the project directory and uploads/.
3. Open /setup.php once and create the admin username and password.
4. Delete setup.php after setup, or leave it in place: it automatically refuses to run once admin credentials exist.
5. Open /admin.php to edit the invitation.

The sample photos are remote placeholders. Replace them through the admin panel with the couple's own photos. Use HTTPS in production.

## Important
Do not expose data.json or admin_auth.php. The included .htaccess denies direct access to private data and PHP execution in uploads on Apache hosting. If your host uses Nginx, configure equivalent rules in the hosting panel.