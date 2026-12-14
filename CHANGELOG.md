# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

### Added
- Dedicated `/members` directory route, `MemberController`, and `pages/members.blade.php` view with search and division filters.
- `AchievementLevel` backed enum implementing Filament `HasColor` and `HasLabel` with Tailwind badge helper classes.
- `scopePublished()` on `News` and `scopeActive()` on `Member` and `Partner`.
- Feature tests in `tests/Feature/PublicPagesTest.php` covering home, achievements filtering, news filtering, and draft access restrictions, plus seeder idempotency coverage in `tests/Feature/AdminSeederTest.php`.
- GitHub Actions CI pipeline (`.github/workflows/ci.yml`) running Composer validation, Laravel Pint, PHPUnit on SQLite and PostgreSQL 15, Vite production builds, and Docker build checks.
- Scheduled and PR security audit workflow (`.github/workflows/security.yml`) and Dependabot configuration (`.github/dependabot.yml`).
- Repository governance and documentation files: `CONTRIBUTING.md`, `SECURITY.md`, `LICENSE`, `pint.json`, `.dockerignore`, `.github/CODEOWNERS`, pull request template, and YAML issue forms.
- `prefers-reduced-motion` support in CSS and Anime.js scroll choreography.

### Changed
- Standardized `AchievementController` search and year extraction across PostgreSQL, SQLite, and MySQL drivers.
- Extracted inline home and achievements scripts into `resources/js/app.js` and `resources/js/home.js`.
- Made `FilamentAdminSeeder` idempotent via `firstOrCreate` and configurable through `FILAMENT_ADMIN_EMAIL` and `FILAMENT_ADMIN_PASSWORD`.
- Rewrote `README.md` in English to match the current codebase and CI workflow.

### Fixed
- Fixed Filament table column names in `MemberResource` (`photo_path`) and `NewsResource` (`thumbnail_path`), and awardee avatar column in `resources/views/pages/achievements.blade.php`.
- Fixed `Admin` model parent class alias typo (`Authenticatable`).
- Fixed dead links and fabricated view counts on news cards, footer links, and news detail share actions.
- Fixed invisible fallback label styling in `resources/views/components/sections/achievements.blade.php` and missing image `alt` attributes.

### Removed
- Removed `.gitlab-ci.yml`, unused `resources/views/welcome.blade.php`, and unused `CreateNewsCategory` / `EditNewsCategory` Filament page classes.
