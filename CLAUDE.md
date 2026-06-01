# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Framework

- Framework: CodeIgniter 4 (PHP 8.2+). Entry point is `public/index.php`; the web server must point to `public/`.
- Language: PHP 8.2+
- Database: MySQL 8.0+

## Commands

```bash
# Run all tests
composer test
# or
php vendor/bin/phpunit

# Run a single test file
php vendor/bin/phpunit tests/unit/HealthTest.php

# Run a single test method
php vendor/bin/phpunit --filter testBaseUrlHasBeenSet tests/unit/HealthTest.php

# CLI spark tool (CodeIgniter's artisan equivalent)
php spark <command>

# Start the built-in dev server
php spark serve
```

## Architecture

- `app/Controllers/` — HTTP controllers extending `BaseController`
- `app/Models/` — database models extending CI4's `Model`
- `app/Views/` — PHP view templates
- `app/Config/Routes.php` — all route definitions
- `app/Config/` — all framework config classes (override vendor defaults here)
- `app/Filters/` — before/after request filters (registered in `Config/Filters.php`)
- `app/Libraries/` — custom service/library classes
- `tests/_support/` — shared fixtures, seeds, and helpers for tests
- `writable/` — runtime-generated files (cache, logs, sessions, uploads); never commit contents

## Environment

Copy `.env` and set `app.baseURL` and database credentials before running. The `CI_ENVIRONMENT` variable controls which boot file loads (`app/Config/Boot/{development,production,testing}.php`).

## Database

NEVER: DROP TABLE, DROP DATABASE, TRUNCATE, DELETE FROM without WHERE
NEVER: ALTER TABLE DROP COLUMN without explicit user approval
NEVER modify production DB directly under any circumstance
Always confirm a backup exists before any destructive operation

## Git

NEVER: git push --force, git reset --hard, git commit --no-verify
NEVER auto-commit or auto-push — always wait for explicit user request
If committing seems needed after finishing work, ask first

@PRD.md
