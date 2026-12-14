# Contributing to Ureeka Platform

Contributions follow a standard pull request workflow targeting `main`.

## Branching and Commits

1. Branch from `main` using a descriptive name (`feat/news-rss`, `fix/achievement-filter`).
2. Write commit messages following Conventional Commits (`feat:`, `fix:`, `refactor:`, `ci:`, `docs:`, `test:`).
3. Keep each pull request focused on one change.

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
npm install
```

## Verification Before Opening a Pull Request

Run formatting, tests, and the production asset build locally:

```bash
./vendor/bin/pint
npm run build
composer test
```

CI runs `composer validate --strict`, `./vendor/bin/pint --test`, PHPUnit against both SQLite and PostgreSQL 15, `npm run build`, and a Docker image build check on every pull request to `main`.

## Review Expectations

- Add or update PHPUnit feature tests for new routes, query filters, or Filament resource behavior.
- Keep migrations reversible with working `down()` methods.
- Do not commit `.env`, `vendor/`, `node_modules/`, or `public/build/`.
