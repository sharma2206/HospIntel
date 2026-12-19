# HospIntel

HospIntel is a modular hospital information management system under development. The Laravel backend currently lives at the repository root to preserve the existing application. React dependencies are locked in `frontend/`; the frontend application and its workflows are subsequent deliverables.

## Requirements

- PHP 8.5 with PDO MySQL and PDO SQLite
- Composer 2
- MySQL 8.4
- Node.js compatible with the installed Vite release and npm

## Local development

In Laragon, select PHP 8.5 before running Artisan or Composer. If PowerShell blocks npm scripts, use `npm.cmd`.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Skip copying the example and generating a new key if an existing environment is already configured. Create an empty development MySQL database named `hospintel` and configure the database connection in `.env`. Confirm the target is a development database before executing the migrations.

```powershell
php artisan migrate:status
php artisan migrate
php artisan db:seed
php artisan serve
```

The development seeder creates a synthetic hospital, facility, department, doctor and patients. It is disabled in production. No default login credentials are seeded.

## Testing

```powershell
php artisan test
php scripts/verify-mysql-schema.php
php scripts/verify-mysql-schema.php --tests --docs
php scripts/generate-database-docs.php
```

The default automated suite uses in-memory SQLite. The MySQL verification script creates a unique local test schema and cleans it up after verification. It does not use the configured application schema for the tests.

## Database and implementation status

- [Phase 2 database foundation and module boundaries](docs/phase-2-database-foundation.md)
- [Database data dictionary](docs/database-dictionary.md)
- [Entity relationship diagram](docs/database-erd.md)

The schema and model foundation is under development. Authentication, authorization, transactional business services, master workflows, frontend production builds, container deployment and CI verification remain part of later implementation work.
