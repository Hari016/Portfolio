# Hari Singh Thagunna — Full-Stack Developer Portfolio

A modern, dark-themed, responsive, database-driven personal portfolio built with **Laravel 12**, **PHP 8.3**, **MySQL**, **Tailwind CSS v4**, **Vite**, **AOS**, and **Lucide Icons**, complete with a secure **Admin Dashboard** for dynamic content management.

---

## Features

- **Premium Dark UI**: `#070817` / `#0D1025` dark navy gradient background, `#8657F5` & `#B05CFF` accents, glassmorphism cards, subtle background grid overlay, custom animated developer SVG illustration, and typing role animation.
- **Dynamic Database-Driven Sections**:
  - **Hero**: Availability badge, gradient headline, typing roles, intro, tech badges, action buttons (`View Projects`, `Contact Me`, `Download CV`), social links, and custom animated SVG illustration.
  - **About Me**: Profile photograph, biography, education summary, Full Scholarship highlight, and CV download.
  - **Technical Skills**: Categorized skills with visual icons (Programming Languages, Frontend, Backend, Database, Development Tools, Core Concepts).
  - **Education & Achievements**: Vertical timeline for BCA, Higher Secondary (NEB), and SEE, plus Full Scholarship card.
  - **Project Portfolio**: Responsive project cards with thumbnails, features modal (`<dialog>`), technology tags, GitHub links, and conditional Live Demo links.
  - **Contact Form**: AJAX (`fetch`) submission with non-JS fallback, accessible validation (`:user-invalid`, `aria-invalid`, live announcements), honeypot spam protection, and rate limiting (`throttle:5,1`).
- **Secure Admin Dashboard (`/admin`)**:
  - Protected by session authentication, password hashing, CSRF protection, rate limiting, and `EnsureUserIsAdmin` middleware.
  - Dashboard analytics: total projects, total/unread messages, total skills, education records, and recent messages.
  - Full CRUD for **Projects** (with image upload), **Skills & Categories**, **Education & Achievements**, **Profile & CV PDF upload**, **Social Media Links**, and **Contact Messages** inbox.
- **Extensible Repository Architecture**:
  - `App\Contracts\PortfolioRepositoryInterface` is bound to `App\Repositories\EloquentPortfolioRepository` in `AppServiceProvider`, allowing future Firebase/Firestore integration without changing controllers.
- **SEO & Accessibility**:
  - Dynamic `<title>`, meta description, Open Graph & Twitter tags, JSON-LD `Person` schema, `/sitemap.xml`, `/robots.txt`, semantic landmarks, skip link, keyboard-accessible dialogs, and `prefers-reduced-motion` support.

---

## Database Schema

Migrations in `database/migrations/`:

1. `users` (`is_admin` flag added)
2. `profiles`
3. `skill_categories`
4. `skills` (`skill_category_id` FK -> `skill_categories.id`)
5. `projects`
6. `education`
7. `achievements`
8. `social_links`
9. `contact_messages` (indexed on `is_read, created_at`)

---

## Local Setup Instructions

### 1. Prerequisites

- PHP 8.2+ (with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `zip`)
- Composer
- MySQL 8+ / MariaDB
- Node.js 20+ & npm

### 2. Install Dependencies

```bash
composer install
npm install
npm run build
```

### 3. Configure Environment & MySQL

Copy `.env.example` to `.env` if needed and configure MySQL credentials:

```env
APP_NAME="Hari Singh Thagunna | Software Developer"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hari_portfolio
DB_USERNAME=root
DB_PASSWORD=

PORTFOLIO_ADMIN_EMAIL=admin@harithagunna.com
PORTFOLIO_ADMIN_PASSWORD=ChangeMeInProduction!
```

Create the database, generate the app key, link storage, and run migrations + seeders:

```bash
mysql -h 127.0.0.1 -u root -e "CREATE DATABASE IF NOT EXISTS hari_portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
```

### 4. Run Locally

```bash
php artisan serve
```

- **Public Portfolio**: `http://127.0.0.1:8000`
- **Admin Login**: `http://127.0.0.1:8000/admin/login`
  - Default seeded email: `admin@harithagunna.com` (configured via `PORTFOLIO_ADMIN_EMAIL` / `config/portfolio.php`)
  - Default seeded password: `HariAdmin@2026!` (change immediately via `.env` / database in production)

### 5. Run Automated Tests

Ensure the `hari_portfolio_test` MySQL database exists (configured in `phpunit.xml`), then run:

```bash
php artisan test
```

---

## Production Deployment Guide

1. **Server Requirements**: Nginx or Apache pointing document root to `/path/to/Portfolio/public`, PHP-FPM 8.2+, MySQL 8+.
2. **Environment Configuration**:
   - Set `APP_ENV=production`
   - Set `APP_DEBUG=false`
   - Set `APP_URL=https://yourdomain.com`
   - Configure strong `PORTFOLIO_ADMIN_EMAIL` and `PORTFOLIO_ADMIN_PASSWORD` (and update the admin user password in MySQL).
   - Enable HTTPS (`SESSION_SECURE_COOKIE=true`).
3. **Build & Optimize**:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   php artisan migrate --force
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
4. **Permissions**: Ensure `storage/` and `bootstrap/cache/` are writable by the web server user (`www-data`).
5. **Backups & Security**: Schedule automated `mysqldump` backups and keep `.env` out of version control.
