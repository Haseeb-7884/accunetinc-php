# Accunet website

The website of Accunet Inc., built with Laravel 13, Blade and Tailwind CSS. It has the public pages and IT tools,
help desk tickets and remote support bookings, an IT deals page with vendors, and dashboards for admins and vendors.

## Start on your computer

```sh
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate            # tables, services, FAQs, articles and prices
php artisan admin:create       # your own login
php artisan db:seed            # optional: demo vendor, products, clicks and sales
npm run dev
```

For product pictures, fill in the `CLOUDINARY_` lines in `.env`.

## Where things are

| Folder | What is in it |
| --- | --- |
| `app/Http/Controllers` | Public pages; `Admin`, `Vendor` and `Auth` for the dashboards |
| `app/Support/Content.php` | Reads the texts and prices from the database |
| `app/Checkers` | The website, email and hosting checkers |
| `app/Dashboard` | Menus and notifications of the dashboards |
| `config/site.php` | Menus and search keywords |
| `config/assistant.php`, `config/guides.php` | The chat assistant and the questions on each service page |
| `config/checkers.php`, `config/checks.php` | Texts of the checkers |
| `database/content` | Texts and prices a new website starts with |
| `resources/views`, `resources/js` | Pages, components and scripts |

Services, FAQs, articles, prices, company details and payment terms are changed in the admin area, not in the code.

## Live site

A push to `main` runs the tests and then sends the changed files to the hosting (`.github/workflows/deploy.yml`).

- GitHub repository settings: variable `DEPLOY` = `on`; secrets `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`.
- The FTP account opens a folder outside `public_html`. The domain points to `public` inside that folder.
- PHP 8.4 or newer, and a MariaDB database.
- `.env` is made by hand on the server, with `APP_ENV=production`, `APP_DEBUG=false` and `CACHE_STORE=file`.
- The hosting has no terminal, so a cron job runs `php artisan migrate --force` every 5 minutes. It updates the database after a deploy.

## Commands

| Command | What it does |
| --- | --- |
| `php artisan admin:create` | Creates an admin, or gives an existing login a new password. With an email behind it, it asks nothing and the password is chosen with "Forgot password" |
| `php artisan vendor:login {email}` | Sets a vendor's password without an invite email |
| `php artisan test` | Runs the tests |
| `./vendor/bin/pint` | Formats the PHP code |
| `npm run build` | Builds the CSS and JavaScript for the live site |
