# Backups and how to restore

`php artisan backup:run` saves an encrypted copy of the database in `storage/app/backups`, checks it, and removes copies older than `BACKUP_KEEP_DAYS` (14). With the cron job it runs every night at 2:00. Sign-in sessions, reset links and the cache are left out.

**What it does not do.** It does not copy uploaded files (`public/storage`, `public/Images`), and it does not send copies to another place. A copy on the same server is lost together with that server, and someone who takes over the server can delete it.

## Every week

1. Download the newest `.ewmc` file and the two picture folders to a place that the website's own passwords cannot reach, for example an encrypted external disk.
2. Keep `BACKUP_KEY` and `APP_KEY` in a password manager, not beside the backups. Both are needed.
3. Decide who may touch the backups, and write the names down: ______________________

## Practise, every three months

1. Make an empty database in hPanel.
2. `php artisan backup:restore FILE --check`
3. `php artisan backup:restore FILE --database=NAME_OF_THE_EMPTY_ONE`
4. Compare the number of users and the newest revenue with the website. Write down the date and how long it took. Delete the practice database.

## When something happened

| What happened | What to do |
|---|---|
| Records deleted by mistake | Restore into an empty database and copy back only the missing records. Do not replace everything. |
| Damaged database | `php artisan down`. Save the damaged one too. Restore the newest good backup, then `php artisan migrate --force` and `php artisan up`. |
| Server lost | New hosting, code from GitHub, `.env` with the old `APP_KEY` and `BACKUP_KEY`, restore the database and the picture folders. |
| Ransomware, or someone changed data | See [breach-response.md](breach-response.md) first. Do not restore on the infected server. Use a clean one, change every password and key, and choose a backup from **before** the attack. |

To replace the live data, `backup:restore` asks you to type the name of the database.
