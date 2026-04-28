# Ureeka Platform

## Overview
Ureeka Platform is the official corporate website and content management system (CMS) for UREEKA.  
It consists of a public-facing website and an admin panel built with Filament to manage dynamic content.

---

## Tech Stack
- **Backend:** Laravel (PHP 8.4)
- **Templating:** Blade
- **Admin Panel:** Filament
- **Styling:** Pure CSS
- **Database:** PostgreSQL (Supabase)

---

## Features

### Public Website
The main website includes:
- Hero Section
- About Section
- Achievements Section
- Members Section
- News Section

### CMS (Filament Admin Panel)
The admin panel allows management of:
- Achievements
- Members
- News

---

## Getting Started

### Requirements
- PHP 8.3+
- Composer
- PostgreSQL (or Supabase connection)

### Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```

### Running the Project Native

```bash
# Run Laravel server
php artisan serve

# Run Vite for frontend assets compilation
npm run dev
```

---

## Docker Setup

Using Docker ensures a consistent development environment across the team and prevents architecture-related issues, especially for **macOS Apple Silicon (ARM64)** users. 

> **⚠️ IMPORTANT WARNING FOR ARM USERS:** > Packages with binary dependencies (like `sharp` used by Vite/Filament) must be installed inside the same OS architecture where they will run. **Always run `npm install`, `composer install`, and `php artisan` commands from inside the Docker container**, not from your native Mac terminal.

### Running with Docker

Update your `.env` database host to point to the Docker container (unless using Supabase URL):
```env
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=ureeka
DB_USERNAME=postgres
DB_PASSWORD=password
```

Build and run the containers:
```bash
docker-compose up -d --build
```

Execute migrations and Vite inside the container:
```bash
docker-compose exec app php artisan migrate:fresh --seed
docker-compose exec app npm run build
```

---

## Admin Access

**Filament Admin Panel URL:**  
`/ureeka-core-team-admin`

**Technician Account:**
- Email: `softwaredevelopment@ureeka.club`
- Password: `Ur33k4_T3chn!c14n`

> This account is intended for internal development use only.

---

## Development Commands

### Run Tests

```bash
composer test
```

### Lint / Code Formatting

```bash
composer lint
```

---

## Database Setup

Run migrations and seed initial data:

```bash
php artisan migrate --seed
```

---

## Naming Conventions

To maintain consistency across the codebase, please follow these naming conventions:

### General
- Use **PascalCase** for class names  
  Example: `AdminUser`, `AchievementController`

- Use **camelCase** for variables and methods  
  Example: `$userData`, `getUserProfile()`

---

### Models
- Use **singular form**  
  Example: `User`, `Member`, `Achievement`

---

### Database Tables
- Use **plural form**  
  Example: `users`, `members`, `achievements`

---

### Controllers
- Use suffix `Controller`  
  Example: `MemberController`, `NewsController`

---

### Filament Resources
- Follow model naming  
  Example: `MemberResource`, `AchievementResource`

---

### Routes
- Use plural naming for resources  
  Example: `/members`, `/news`, `/achievements`

---

### Migration Files
- Use plural table naming  
  Example: `create_members_table`

---

### Variables
- Use descriptive names  
  ❌ `$data`  
  ✅ `$memberList`, `$achievementData`

---

### Notes
Consistency is more important than preference. Always follow existing patterns in the codebase.

---

## Continuous Integration

This project uses **GitLab CI** for:
- Dependency installation
- Linting
- Testing

CI configuration is defined in `.gitlab-ci.yml`.

---

## Team

**UREEKA Core Software Development Team**

- Fazril Syaveral Hillaby — Team Leader
- Felicia Natania Rahardjo — Team Member
- Rafael Bastian Narawangsa — Team Member
- Fransisca Sherine Gunawan — Team Member
- Jhovino Thedero — Team Member

---

## Notes
- Future development will expand features and improve system capabilities.