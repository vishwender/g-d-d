# Gall Pakki, Dev Bhoomi Rishtey and Dogri Rishtey

One Laravel 12 codebase for three standalone websites: public pages and member area.
Each installation serves one site, chosen by `SITE` in its `.env`, with its own database.
There is no admin panel or mobile API.

| `SITE` | Website |
| --- | --- |
| `gallpakki.com` | Gall Pakki |
| `devbhoomirishtey.com` | Dev Bhoomi Rishtey |
| `dogririshtey.com` | Dogri Rishtey |

## Setup

```sh
composer install
npm ci --ignore-scripts
npm run build
cp .env.example .env          # then set SITE, the database and service credentials
php artisan key:generate
php artisan storage:link
```

Import the existing site database first: core tables such as `members` have no migration here.
Then run `php artisan migrate`, which adds only the website tables and columns that are missing.
If the database already has a `migrations` table from the combined application, those entries are reused.

## Updating a site

```sh
git pull
composer install              # if composer.lock changed
npm ci --ignore-scripts && npm run build   # if CSS, JS or packages changed
php artisan migrate           # if migrations were added
```

If configuration is cached in production, run `php artisan config:cache` again.

## Notes

- **Shared code:** a change here reaches all three sites. For a difference between sites, add a value to each entry in `config/site.php`.
- **Database:** all code uses the `site` connection, configured from `DB_*`. SQL strict mode is off because the legacy tables need it.
- **Branding:** defaults are in `config/site.php`, overridden by `SITE_*` in `.env`, then by the `site_content_settings` table.
- **Instagram token:** a token saved by the combined admin is encrypted with that application's `APP_KEY`. It is ignored here unless that key is listed in `APP_PREVIOUS_KEYS`.
- **Photos:** member photos are in `public/photos/photo`, which git ignores. Copy the existing files when deploying. Missing photos are requested from the live site.
- **Moderation:** photo approval, success stories, blog posts and contact messages have no screens in this project.
- **Member passwords** are stored and compared as plaintext, as in the combined application.
