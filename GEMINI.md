# ProfilingSiswa (StudentProfiling-API)

A hybrid project combining a **Laravel API** and an **Expo (React Native)** mobile application in a single repository.

## Project Overview

- **Purpose:** Student profiling system for tracking portfolios and certifications.
- **Architecture:** Monorepo-style structure where Laravel and Expo share the root directory.
  - **Laravel (API):** Handles business logic, database management, and authentication.
  - **Expo (Mobile):** Provides the user interface for students to manage their profiles.
- **Unusual Pattern:** Both frameworks share the `app/` directory.
  - Laravel files: `app/Http`, `app/Models`, `app/Providers`, etc.
  - Expo Router files: `app/(tabs)`, `app/_layout.tsx`, `app/modal.tsx`, etc.

## Tech Stack

### Backend (Laravel)
- **Framework:** Laravel 13.x (PHP 8.3+)
- **Authentication:** Laravel Sanctum
- **Database:** SQLite (The database file is `profilingsiswa` located in the root directory).
- **Testing:** Pest PHP

### Mobile (Expo)
- **Framework:** React Native / Expo
- **Routing:** Expo Router (File-based)
- **Language:** TypeScript
- **Styling:** React Native Stylesheets (standard Expo conventions)

## Getting Started

### Prerequisites
- PHP 8.3+ & Composer
- Node.js & npm/yarn/bun
- SQLite

### Initial Setup
The project includes a comprehensive setup script defined in `composer.json`:

```bash
composer run setup
```
This command will:
1. Install Composer dependencies.
2. Create `.env` from `.env.example`.
3. Generate Laravel key.
4. Run migrations.
5. Install npm dependencies (Note: `package.json` must be present).
6. Build assets.

### Running the Project

#### 1. Backend & Frontend (Concurrently)
```bash
composer run dev
```
Runs `php artisan serve`, queue listener, and `npm run dev` in parallel.

#### 2. Mobile App Only
```bash
npx expo start
```

#### 3. Backend Only
```bash
php artisan serve
```

## Development Conventions

### Backend
- **Models:** Located in `app/Models`. Uses PHP 8.3+ attributes (e.g., `#[Fillable]`, `#[Hidden]`).
- **Controllers:** Located in `app/Http/Controllers`. APIs return JSON responses with a consistent `status`, `message`, and `data` structure.
- **Routes:** API routes are defined in `routes/api.php`.
- **Migrations:** Follow standard Laravel migration patterns in `database/migrations`.

### Mobile
- **Screens/Routing:** Follows Expo Router conventions in `app/`.
- **Components:** Reusable UI components are in `components/`.
- **Hooks:** Custom hooks are in `hooks/`.
- **Constants:** Theme and configuration constants are in `constants/`.

## Important Notes & TODOs

- **[CRITICAL] Missing `package.json`:** The `package.json` file is currently missing from the root directory. This is required for `npm` commands and Expo to function. It needs to be restored or recreated.
- **Database:** Ensure the SQLite database file exists and is writable.
- **Shared `app/` Directory:** Be careful when creating files in `app/` to avoid namespace collisions between PHP classes and Expo routes.
- **Environment Variables:** Update `.env` with correct database and API URL configurations.

## API Endpoints (Quick Reference)

- `POST /api/login` - User login
- `POST /api/register` - User registration
- `GET /api/user/{id}` - Get user profile
- `GET /api/portofolio` - List all portfolios
- `POST /api/portofolio` - Create new portfolio
- `GET /api/sertifikasi` - List all certifications
