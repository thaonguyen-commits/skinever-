# SKINVERSE

A PHP 8 and MySQL skincare ecosystem for XAMPP. It includes public discovery pages, self-reported Skin DNA profiles, a personal product shelf, printed-expiry reminders, routine planning, an ingredient reference, a Vietnamese beauty concept catalog, a skincare journal, account registration, and a role-protected admin area.

## Install on XAMPP

1. Install XAMPP with PHP 8+ and MySQL/MariaDB. Start Apache and MySQL.
2. Place this folder at `C:\xampp\htdocs\skinevers`.
3. Open phpMyAdmin and import `database/skinverse.sql`. The script creates the `skinverse` database and starter reference content. Existing tables are preserved.
4. Review `config/database.php`. Defaults are XAMPPâ€™s local `root` user with an empty password. Environment variables `SKINVERSE_DB_HOST`, `SKINVERSE_DB_NAME`, `SKINVERSE_DB_USER`, and `SKINVERSE_DB_PASS` override these defaults.
5. Visit `http://localhost/skinevers/`.
6. Register your account. To make an administrator, use phpMyAdmin on your local installation and update that accountâ€™s `users.role` to `admin`. Do not expose a default or public admin-creation path.

## Expiry reminders

The reminder runner is `cron/expiry_notifications.php`. It only uses the printed expiry date entered by the user, never derives an expiry date from PAO. On Windows, create a Task Scheduler job to run daily:

`C:\xampp\php\php.exe C:\xampp\htdocs\skinevers\cron\expiry_notifications.php`

It inserts reminders at 30, 15, 7, 3, and 0 days, deduplicated per product/date/reminder. Customize a userâ€™s `notification_settings.reminders_json` with a JSON integer array. Notifications are stored for the signed-in user.

## Password reset email

Password reset links are random, single-use tokens stored only as SHA-256 hashes and expire after 30 minutes. Configure PHP's `mail()` transport in XAMPP (for local development, configure `sendmail.ini` and `php.ini`), set `SKINVERSE_MAIL_FROM`, and update `APP_URL` in `config/app.php` to the public base URL. Without a working mail transport the application deliberately shows the same generic response but no reset email can be delivered.

## Security and configuration

Prepared statements, `password_hash`/`password_verify`, session ID rotation, HTTP-only/SameSite cookies, CSRF tokens on POST forms, HTML escaping, and backend role checks are included. For production, configure HTTPS, a dedicated database user with a strong password, backups, upload validation, and error logging. Debug output is off by default.

## Scope notes

Skin DNA is a rules-based educational summary based on the userâ€™s own answers. It does not diagnose disease or use AI. Ingredient entries are explicitly general references, not product-specific verification. Beauty from Vietnam records are concepts unless their research status says otherwise; the seeded lip-care concept is not for sale and has no verified formula or claims. Password reset is token-based and requires a functioning PHP `mail()` setup; configure the sender and application URL as described above.

## Main routes

Home: `?r=home` · Register/sign in: `?r=register`, `?r=login` · Skin profile: `?r=survey` · Product shelf: `?r=cosmetics` · Routines: `?r=routines` · Ingredients: `?r=ingredients` · Journal: `?r=knowledge` · Admin: `?r=admin`.

