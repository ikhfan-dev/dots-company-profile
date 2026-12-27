# DOTS Company Profile

Company profile website and Filament CMS for **PT. Digital Otentikasi Teknologi Semesta (DOTS)**.

## Tech Stack
- PHP 8.3+ & Laravel 13
- Filament 5 CMS (`/cms`)
- Spatie Laravel Translatable (`en` & `id`)
- Tailwind CSS v4 + Vite + Alpine.js + Lucide Icons

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

Configure `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` before seeding in staging/production.

## Running Development Server & Tests

```bash
composer dev
composer test
```
