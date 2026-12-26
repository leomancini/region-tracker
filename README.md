# Region Tracker

Maps of visited regions in `public/`, saved through `api/index.php`.

## How it runs

Plain PHP inside Apache. There is no Node server, port or pm2 process, and no packages to update.

- Apache settings: `apache.conf`. After changing it, copy it to `/etc/apache2/php-apps/region-tracker.conf` on the server and reload Apache.
- Settings in `.env` (not in git): none
- Deploy: push to `main`.
- Errors: `/var/log/apache2/` on the server.
- Try it locally: `php -S localhost:3122 -t public` for the pages. The API needs Apache's `/api` rule in `apache.conf`.

Each person's map is `data/<name>.json`, which is not in git.

Created: Sat 21 Feb 2026 06:26:58 AM EST
