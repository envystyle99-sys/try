# Open Dreams - Counselor Assist System (Minimal PHP Starter)

This package contains a minimal, well-commented PHP application to manage student registrations, uploads, events, and simple admin tasks for the Open Dreams counselor team.

## What's included
- PHP files (public/)
- src/ configuration and helper files
- SQL schema (sql/schema.sql)
- Basic upload handling (stores files under public/uploads/)
- Admin pages (basic)
- Placeholder stubs for Google Drive and mail integrations

## Quick start (local)
1. Copy files to your PHP-enabled server (e.g., LAMP/LEMP).
2. Create MySQL database:
   - `mysql -u root -p < sql/schema.sql`
3. Edit `src/config.php` and set DB credentials and base_url.
4. Ensure `public/uploads/` is writable by the web server.
5. Access the site via your web server (e.g., http://localhost/open-dreams/public/)

## Notes & Next steps
- For reliable email, integrate PHPMailer and SMTP provider.
- For Drive uploads, implement `src/google_drive.php` using google/apiclient.
- Harden security (CSRF tokens, HTTPS, input sanitization).
- Add pagination, search, and filters for admin pages.
- Consider using Composer for dependencies.

## File structure
- public/ (web root)
- src/ (PHP helpers)
- sql/ (database schema)

## License
Use as you wish for Open Dreams development and learning.
