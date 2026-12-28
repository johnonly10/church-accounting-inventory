# Putting the security changes online

For the person who takes care of the website.

## Before

1. Make a backup of the database and the files in hPanel, and download it.
2. Save a copy of `APP_KEY` from the live `.env` in a password manager. Health notes, emergency contacts, phone numbers and two-step secrets are encrypted with it. **If the key is lost or changed, they cannot be read again.** To change it later, put the old key in `APP_PREVIOUS_KEYS`.
3. Change the password of every office account that was made by the seeder. Remove the ones nobody uses.

## Online

1. Put the code online, then run `php artisan migrate --force`, `php artisan config:cache`, `php artisan view:clear`.
2. Do not upload `public/hot`. If it is on the server, delete it; it makes the live site ask your own computer for its design.
3. Never run `migrate:fresh`, `db:seed` or `composer update` on the live site.
4. Check these lines in the live `.env`:

| Setting | Value |
|---|---|
| `APP_ENV` / `APP_DEBUG` | `production` / `false` |
| `APP_URL` | `https://ewmchurch.site` |
| `SESSION_ENCRYPT` / `SESSION_SECURE_COOKIE` | `true` / `true` |
| `LOG_LEVEL` | `warning` |
| `BACKUP_KEY` | made with `php artisan backup:key` |
| `TWO_FACTOR_REQUIRED_ROLES` | `PASTOR,STAFF,LEADER,POSTERITY`, after those people were told and have an authenticator app |

5. Add a cron job in hPanel that runs every minute: `php /home/USER/PATH/artisan schedule:run`. Without it there are no backups and no deletion of old records.
6. Open the site, sign in, open a lesson, and send a test message. If something on a page is blocked, set `SECURITY_CSP=report`, tell the developer, and set it back to `enforce` later.

## Server list (cannot be checked from the code)

- hPanel: two-step sign-in for the Hostinger account, and only people who need it.
- SSH: keys instead of passwords; switch SSH off when it is not used.
- Database: remote access off; the website's database user has rights on this database only.
- Files: folders 755, files 644, `.env` 600.
- Turn on the firewall, malware scanner and backups that the hosting plan offers.
- PHP: `expose_php = Off`, `display_errors = Off`, a supported PHP version.
- GitHub: two-step sign-in for everyone, secret scanning on. Think about making the repository private.
- Google Cloud console: only `https://ewmchurch.site/auth/google/callback` as the redirect address of the live client.
- Every month: `composer audit`, `npm audit`, `php artisan audit:verify`, and look at the Activity Log.

## Someone lost the phone and the recovery codes

Be sure who is asking, by meeting or calling them. Then: `php artisan user:reset-two-factor EMAIL`.
