# TITIV — Titi Vacation Homes

## 1. What this site is

The website for Titi Vacation Homes (titivacationhomes.com): five holiday villas in Antigua (Villa Ordnance,
Casa Chiesa, Little Rock Cottage, Goat Hill Studio, Goat Rock Studio) plus the TITO 2 yacht charter page.
Villa details, amenities, prices and photos come from a MySQL database and are managed in the admin portal;
everything else on the pages is plain HTML in `app/pages/`. Built on Tropical core (`core/`, see `core/VERSION`); the rules every site follows are in `core/STANDARD.md`.

## 2. Where it lives

| | |
|---|---|
| Production | https://titivacationhomes.com (branch `main`) |
| Staging | https://staging.titivacationhomes.com (branch `staging`, not indexed) |
| Server | Tropical Studios InMotion VPS, cPanel account in `site.json` |
| Code on the server | `/home/<cpanel user>/sites/titivacationhomes.com/production/` and `…/staging/`, outside `public_html`; each domain's document root is that folder's `public/` |
| Database | MySQL; name and user are in the server's `.env` (`DB_NAME`, `DB_USER`) |
| PHP | 8.1 or newer (version in `site.json`) |

## 3. How to edit content

**Data (villas, amenities, prices, photos):** log in at `/admin`.

- **Villas → Details:** name, numbers of guests/bedrooms/beds/bathrooms, description, "Useful information"
  (one bullet per line), address and links, and the three photos on the home page card.
- **Amenities:** tick boxes, grouped by type.
- **Pricing & minimum stays:** the pricing table rows; add, edit, delete and reorder.
- **Photos:** upload (several at once), reorder, describe, delete. Uploads are resized automatically.
- **Admin users, Audit log, Password:** manage the admin accounts. Every change is recorded in the audit log.

**Page text** lives in `app/pages/` (`home.php`, `villa.php`, `tito.php`, `faq.php`, `contact.php`, `404.php`)
and the menus/footer in `app/partials/`. These are HTML files: edit the words between the tags. Leave anything
inside `<?= ... ?>` or `<?php ... ?>` alone. Then: commit → push to `staging` → check the staging site →
open a pull request from `staging` into `main` on GitHub → merge.

Styles are in `public/assets/css/site.css`; behaviour (sliders, menus, FAQ) in `public/assets/js/site.js`.

## 4. Running it locally

Needs PHP 8.1+ (with `mysqli` and `gd`) and a local MySQL or MariaDB (MAMP is fine).

```sh
cp .env.example .env              # set APP_ENV=local, APP_URL=http://127.0.0.1:8080 and your DB_* values
php core/bin/migrate.php          # creates all tables in an empty database
mysql -u USER -p DB_NAME < database/seeds/0001_sample_data.sql   # sample villas (local only)
php app/bin/import-villa-photos.php                              # after copying photos into public/uploads/villas/
php core/bin/create-admin.php you@example.com "Your Name"        # asks for a password
php -S 127.0.0.1:8080 -t public public/index.php
```

Then open http://127.0.0.1:8080 and http://127.0.0.1:8080/admin. Photos, videos and the TITO brochure are not
in git: copy `public/uploads/` from the server (or a backup) to see them locally.

Before pushing, run `php core/bin/check-layout.php` (it checks the repo still matches the standard layout).

## 5. Deploying

Push to `staging` → staging.titivacationhomes.com within a minute or two. Merge a pull request from `staging` into `main` →
production. Nobody pushes to `main` directly.

How it works: on every push GitHub runs the `ci` workflow. Its `checks` job checks PHP syntax and the layout.
When that passes on `staging` (or on `main`, for a merged pull request from `staging`), the `deploy` job rings
the site's deploy doorbell (`https://<domain>/_deploy`) and waits. The server then runs `core/bin/deploy.sh`,
which verifies the commit with GitHub again, backs up the database to `storage/backups/`, runs the new
migrations and switches the site to the new commit. If anything is wrong (uncommitted changes on the server,
failed checks, a failed migration) the site stays as it was and the `deploy` job fails on GitHub with the reason.
A direct push to `main` is never deployed. Log: `storage/logs/deploy.log`. Deploys never touch `public/uploads/`,
`storage/` or `.env`.

**Setting up a checkout on the server** (once per branch; production uses `main` and `production/`):

1. cPanel → Git Version Control → Create: clone `https://github.com/<owner>/<repo>.git` into
   `/home/<cpanel user>/sites/titivacationhomes.com/staging`, branch `staging`.
2. Create the database and a user with SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, REFERENCES on it.
3. Create `staging/.env` from `.env.example` (`APP_ENV=staging`, `APP_URL=https://staging.titivacationhomes.com`) and
   `chmod 600 .env`.
4. Point the domain's document root at `…/staging/public` (untick "Share document root") and set its PHP
   version in MultiPHP Manager. If cPanel changes `public/.htaccess`, commit that change so the checkout stays clean.
5. In Terminal: `php core/bin/migrate.php`, then `php core/bin/create-admin.php <email> "<name>"`.
6. Doorbell: generate a secret (`openssl rand -hex 32`), put it in the checkout's `.env` as `DEPLOY_SECRET=…` and
   in the GitHub repo as the Actions secret `DEPLOY_SECRET` (same value for staging and production).
7. Optional: cPanel → Cron Jobs → every 15 minutes, a safety net that retries a deploy if a ring was lost (without it, re-run the failed `deploy` job on GitHub):
   `/bin/bash /home/<cpanel user>/sites/titivacationhomes.com/staging/core/bin/deploy.sh`

## 6. Server-only data and backups

None of these are in git; they exist only on the server and must be backed up there:

- `.env` — settings and database password
- `public/uploads/` — villa photos (`villas/<Folder>/{original,1500,2000,3000}/`), TITO 2 photos, video and
  brochure (`tito/`), the home page video (`media/`)
- `storage/` — logs, sessions, cache, and the database backup taken before each deploy (`storage/backups/`, newest 10)
- the MySQL database

## 7. Database

Schema changes are plain SQL files in `database/migrations/`, applied in file-name order by
`php core/bin/migrate.php` (core's own tables come from `core/migrations/`). Applied files are recorded in the
`schema_migrations` table and never run twice. `--dry-run` lists what would run.

To change the schema, add the next numbered file (e.g. `0004_add_villa_tagline.sql`) with one change in it.
Never edit a migration that has already run anywhere.

**Additive only:** during a deploy, the old code may briefly run against the new schema. Add tables and nullable
columns; do not rename or drop anything in the same release as the code that stops using it.

`0001_baseline.sql` describes the tables that already existed. On a database that already has them, record it
without running it: `php core/bin/migrate.php --mark-applied=site/0001_baseline.sql`.

`database/seeds/` holds sample data for local development only. Never load it on staging or production.
