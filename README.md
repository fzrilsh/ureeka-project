# Ureeka Platform

Ureeka Platform is the public website and content management system for UREEKA, the software development community in the School of Computer Science at Bina Nusantara University. The repository includes a Blade and Tailwind CSS public site alongside a Filament 3 admin panel for managing divisions, members, news, achievements, and partners.

## Features

### Public Website
- **Home (`/`):** Hero banner, active partners marquee, About Us, Vision and Mission, latest and featured news cards, division-based member directory, and recent achievements.
- **Members (`/members`):** Division directory of active leaders and staff with keyword search (name or role) and division filter.
- **Achievements (`/achievements`):** Paginated competition archive with search by title, description, or awardee name, plus filters for competition level and year.
- **News (`/news` and `/news/{slug}`):** Paginated article index with keyword search, category filtering, article detail view, and related stories.

### Admin Panel (`/ureeka-core-team-admin`)
- **Divisions:** Manage organizational hierarchy and depth order.
- **Members:** Manage member profiles, roles, division assignments, leadership flags, photos, and social links.
- **News and Categories:** Draft, publish, and archive articles with rich text content, thumbnails, categories, and multiple authors.
- **Achievements:** Record competition results, levels, organizers, dates, and linked awardees.
- **Partners:** Manage partner logos, contract periods, and active visibility.

## Tech Stack

| Layer | Technology |
| --- | --- |
| Language | PHP 8.2+ (Docker uses PHP 8.4) |
| Framework | Laravel 12 |
| Admin Panel | Filament 3.2 |
| Templating | Laravel Blade |
| Styling | Tailwind CSS 4 |
| Frontend Build & Motion | Vite 7, Anime.js 4 |
| Database | PostgreSQL (Docker / production) or SQLite (local / tests) |
| Code Style & Testing | Laravel Pint, PHPUnit 11 |

## Project Structure

```text
app/
├── Enums/                  # AchievementLevel, NewsStatus
├── Filament/Resources/     # Admin CRUD resources for all entities
├── Http/Controllers/       # HomeController, MemberController, AchievementController, NewsController
├── Models/                 # Eloquent models with UUID keys and query scopes
└── Providers/              # App and Filament panel providers
database/
├── migrations/             # Schema definitions for admins, divisions, members, achievements, news, partners
└── seeders/                # DatabaseSeeder and FilamentAdminSeeder
resources/
├── css/                    # Tailwind CSS entry and custom animations
├── js/                     # Navbar, clipboard sharing, and scroll reveal scripts
└── views/                  # Layouts, section components, and page templates
routes/
├── web.php                 # Public routes
└── console.php             # Artisan console routes
tests/
└── Feature/                # Admin seeder and public route tests
```

## Getting Started

### Prerequisites
- PHP 8.2 or newer with `pdo_sqlite` or `pdo_pgsql`, `mbstring`, `intl`, `gd`, and `zip` extensions
- Composer
- Node.js 20+ and npm
- PostgreSQL (optional if using SQLite locally)

### Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
npm install
```

Start the development server and asset watcher together:

```bash
composer dev
```

Or run them in separate terminals:

```bash
php artisan serve
npm run dev
```

### Docker Setup

Update your `.env` database settings to match the PostgreSQL container (unless pointing to an external database):

```env
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=ureeka
DB_USERNAME=postgres
DB_PASSWORD=password
```

Start the containers:

```bash
docker-compose up -d --build
```

Run migrations, seed the admin user, and build frontend assets inside the container:

```bash
docker-compose exec app php artisan storage:link
docker-compose exec app php artisan migrate --seed
docker-compose exec app npm run build
```

> Note for Apple Silicon (ARM64) macOS users: packages with native binaries such as `sharp` must match the container OS architecture. Run `composer install`, `npm install`, and `php artisan` commands inside the container when developing with Docker.

## Admin Panel

Access the Filament dashboard at `/ureeka-core-team-admin`.

`FilamentAdminSeeder` creates an idempotent admin account configured by environment variables (`FILAMENT_ADMIN_EMAIL` and `FILAMENT_ADMIN_PASSWORD`, falling back to the local development defaults in `database/seeders/FilamentAdminSeeder.php`). Set custom credentials in `.env` before seeding in any shared or production environment.

## Development Commands

| Command | Description |
| --- | --- |
| `composer setup` | Install PHP/JS dependencies, generate app key, migrate database, and build assets |
| `composer dev` | Run Laravel server, queue listener, Pail log tail, and Vite concurrently |
| `composer lint` | Format PHP files with Laravel Pint |
| `./vendor/bin/pint --test` | Check PHP code formatting without modifying files |
| `composer test` | Clear config cache and run PHPUnit on in-memory SQLite |
| `npm run dev` | Start the Vite development server |
| `npm run build` | Build production CSS and JS bundles |

## Naming Conventions

| Scope | Convention | Example |
| --- | --- | --- |
| Classes | `PascalCase` | `AchievementController`, `MemberResource` |
| Methods and variables | `camelCase` | `$availableYears`, `badgeClasses()` |
| Models | Singular `PascalCase` | `Member`, `Achievement`, `NewsCategory` |
| Database tables | Plural `snake_case` | `members`, `achievements`, `news_categories` |
| Routes | Plural resource paths | `/achievements`, `/news`, `/news/{slug}` |
| Migrations | Descriptive plural names | `create_members_table` |

## Continuous Integration

GitHub Actions workflows live in `.github/workflows/`:

- **CI (`.github/workflows/ci.yml`):** Runs on pushes and pull requests to `main`. Checks `composer validate --strict` and `./vendor/bin/pint --test`, executes PHPUnit against both SQLite and a PostgreSQL 15 service container, builds Vite production assets (`npm run build`), and validates the `Dockerfile` build.
- **Security Audit (`.github/workflows/security.yml`):** Runs on pushes/pull requests to `main` and every Monday at 02:00 UTC to audit Composer dependencies (`composer audit --locked`) and production npm dependencies (`npm audit --omit=dev --audit-level=high`).
- **Dependabot (`.github/dependabot.yml`):** Checks weekly for updates across Composer, npm, Docker, and GitHub Actions.

## Contributing and Security

See [CONTRIBUTING.md](CONTRIBUTING.md) for branch, commit, and testing guidelines, [SECURITY.md](SECURITY.md) for reporting security issues, and [CHANGELOG.md](CHANGELOG.md) for release history.

## Team

UREEKA Core Software Development Team:

| Name | Role |
| --- | --- |
| Fazril Syaveral Hillaby | Team Leader |
| Felicia Natania Rahardjo | Team Member |
| Rafael Bastian Narawangsa | Team Member |
| Fransisca Sherine Gunawan | Team Member |
| Jhovino Thedero | Team Member |

## License

This project is licensed under the [MIT License](LICENSE).
