# Notifications, live updates and pop-ups

For the person who takes care of the website.

## How it works

1. Something happens, for example a member applies for a ministry.
2. `SiteNotifier` saves a notification for each person who may know about it, in the `notifications` table. People who are away see it when they sign in.
3. Reverb sends a signal to the private channel of each person. The signal has no text in it. The browser then asks the website for the list.
4. The bell shows the number, and SweetAlert2 shows a small message.

Without Reverb everything still works. The bell then asks for news once a minute.

| To change | Look in |
|---|---|
| Who gets what | `config/permissions.php`, the lines that end with `.notify` |
| Categories | `app/Support/Notice.php` |
| Who may listen to a channel | `routes/channels.php` |
| Pop-ups | `resources/js/alerts/kit.js`, in pages `window.Alerts` |

To tell someone something new:

```php
app(SiteNotifier::class)->tell($people, new Notice('event', 'Title', 'A short text', route('events.index', [], false)));
```

Never put amounts, health notes, phone numbers or passwords in a notice.

## On your own computer

```
php artisan migrate
composer run dev
```

`composer run dev` also starts Reverb. The secure address works with the certificate of Herd (`herd secure`).

## On the live site: first choose

Reverb is a program that must always run. Shared hosting usually does not allow that. Ask Hostinger which plan the church has.

| Hosting | What to do |
|---|---|
| Shared hosting | `BROADCAST_CONNECTION=log`. News arrives within a minute. Nothing else is needed |
| VPS | Follow the steps below. News arrives right away |

## Every time the code goes online

```
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan reverb:restart
```

The last line is only for a VPS with Reverb. Run `migrate` right after the code is online: people who are signed in get an error until the `notifications` table exists. `vendor` and `public/build` are in Git, so Composer and npm are not needed on the server.

The cron job that runs `php artisan schedule:run` every minute sends the event reminders.

These notifications do not need a queue worker.

## VPS: settings

Make new values for the live site, never copy them from your computer. This makes a random one: `php -r "echo bin2hex(random_bytes(20));"`

```
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=
REVERB_APP_KEY=
REVERB_APP_SECRET=
REVERB_HOST=ewmchurch.site
REVERB_PORT=443
REVERB_SCHEME=https
REVERB_SERVER_HOST=127.0.0.1
REVERB_SERVER_PORT=8080
REVERB_BACKEND_HOST=127.0.0.1
REVERB_BACKEND_PORT=8080
REVERB_BACKEND_SCHEME=http
```

There are no `VITE_REVERB_` settings. The page gives the public key to the browser, so the same build works everywhere. The secret stays on the server.

## VPS: Nginx

Inside the `server` block of the website that listens on 443:

```nginx
location /app/ {
    proxy_pass http://127.0.0.1:8080;
    proxy_http_version 1.1;
    proxy_set_header Host $host;
    proxy_set_header Upgrade $http_upgrade;
    proxy_set_header Connection "upgrade";
    proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
    proxy_read_timeout 120s;
}
```

Then `sudo nginx -t && sudo systemctl reload nginx`.

Firewall: only 80, 443 and SSH are open. Keep 8080 closed, only Nginx on the same server uses it.

## VPS: keep Reverb running

`/etc/supervisor/conf.d/reverb.conf`, with the real path and user:

```ini
[program:reverb]
command=php /PATH/artisan reverb:start
user=USER
autostart=true
autorestart=true
stopwaitsecs=10
redirect_stderr=true
stdout_logfile=/PATH/storage/logs/reverb.log
stdout_logfile_maxbytes=5MB
```

Then `sudo supervisorctl reread && sudo supervisorctl update && sudo supervisorctl status reverb`.

## Check it

1. Sign in with two accounts in two browsers. Let the first one join an event. A leader should see it without loading the page again.
2. In the browser, F12, Network, WS: there is a line with status 101.

| Problem | Look at |
|---|---|
| News comes after a minute, not right away | Is Reverb running? Is `BROADCAST_CONNECTION=reverb`? Was `config:cache` run again? |
| WS line with 502 or 404 | The Nginx part |
| "Origin not allowed" | `APP_URL`, or add the address to `REVERB_ALLOWED_ORIGINS` |
| `/broadcasting/auth` gives 403 | The person is signed out, or it is the channel of someone else |
