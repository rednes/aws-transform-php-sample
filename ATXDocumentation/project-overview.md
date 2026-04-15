# Project Overview

[← Back to README](./README.md) | [Technical Debt Report →](./technical-debt-report.md)

## Project Purpose

This is a **Wiki Application** built with the FuelPHP 1.8.2 framework. It provides basic knowledge management capabilities allowing users to create, read, update, and delete wiki pages. The application is a Japanese-language wiki system (「ナレッジを共有・管理しましょう」— "Let's share and manage knowledge").

## Technology Stack

| Component | Technology | Version | Status |
|-----------|-----------|---------|--------|
| **Framework** | FuelPHP | 1.8.2 | ⛔ EOL/Abandoned (last release 2019) |
| **Language** | PHP | 7.4 (Docker), 5.4+ (target) | ⛔ EOL (Nov 28, 2022) |
| **Database** | MySQL | 8.0 | ✅ Supported |
| **Web Server** | Apache (via Docker) | — | ✅ Active |
| **Container** | Docker Compose | 3.8 | ✅ Active |
| **CSS Framework** | Bootstrap | 3.x (CDN) | ⚠️ Outdated (5.x is current) |

## Dependencies (Composer)

### fuel/core (`fuelphp/fuel/core/composer.json`)

| Package | Required Version | Purpose | Current Status |
|---------|-----------------|---------|---------------|
| `composer/installers` | ~1.0 | Package installer | ⚠️ Outdated |
| `phpseclib/phpseclib` | ^2.0.0 | Cryptography library | ⚠️ Legacy (v3.x is current) |
| `paragonie/sodium_compat` | ^1.6 | Sodium polyfill | ⚠️ Version constraint is legacy |
| `monolog/monolog` | ^1.18 | Logging library | ⚠️ EOL (v3.x is current) |
| `michelf/php-markdown` | 1.7.0 | Markdown parsing | ⚠️ Pinned to old version |

### fuel/orm (`fuelphp/fuel/packages/orm/composer.json`)

| Package | Required Version | Purpose |
|---------|-----------------|---------|
| `composer/installers` | ~1.0 | Package installer |

## Infrastructure

### Docker Compose Configuration (`docker-compose.yml`)

```yaml
Services:
  web:
    image: shinsenter/fuelphp:php7.4-tidy
    ports: 8080:80
    environment: DB_HOST, DB_NAME, DB_USER, DB_PASS
    volumes: ./fuelphp → /var/www/html

  db:
    image: mysql:8.0
    environment: MYSQL_ROOT_PASSWORD, MYSQL_DATABASE
    ports: 3306:3306
    volumes: schema.sql → /docker-entrypoint-initdb.d/
```

## Application File Inventory

### Application Code (Custom)

| File | Type | Lines | Description |
|------|------|-------|-------------|
| `fuelphp/fuel/app/classes/controller/wiki.php` | Controller | ~95 | Main wiki controller with 5 action methods |
| `fuelphp/fuel/app/classes/model/page.php` | Model | ~22 | Page ORM model with timestamp observers |
| `fuelphp/fuel/app/classes/presenter/wiki/index.php` | Presenter | ~15 | Prepares page list for index view |
| `fuelphp/fuel/app/classes/presenter/wiki/view.php` | Presenter | ~20 | Formats timestamps for page view |
| `fuelphp/fuel/app/classes/presenter/wiki/create.php` | Presenter | ~10 | Empty presenter for create form |
| `fuelphp/fuel/app/classes/presenter/wiki/edit.php` | Presenter | ~15 | Passes page data for edit form |
| `fuelphp/fuel/app/views/template.php` | View | ~45 | Master layout with Bootstrap |
| `fuelphp/fuel/app/views/wiki/index.php` | View | ~40 | Page listing view |
| `fuelphp/fuel/app/views/wiki/view.php` | View | ~35 | Single page display view |
| `fuelphp/fuel/app/views/wiki/create.php` | View | ~25 | New page creation form |
| `fuelphp/fuel/app/views/wiki/edit.php` | View | ~25 | Page edit form |

### Configuration Files

| File | Purpose |
|------|---------|
| `fuelphp/fuel/app/config/config.php` | Main application config (security, packages, routing) |
| `fuelphp/fuel/app/config/routes.php` | Route definitions (`_root_` → `wiki/index`, `_404_` → `wiki/index`) |
| `fuelphp/fuel/app/config/db.php` | Base database configuration (PDO/MySQL with env vars) |
| `fuelphp/fuel/app/config/development/db.php` | Development DB config (hardcoded `root`/`root`) |
| `fuelphp/fuel/app/config/production/db.php` | Production DB config (hardcoded credentials) |
| `fuelphp/fuel/app/config/staging/db.php` | Staging DB config |
| `fuelphp/fuel/app/config/test/db.php` | Test DB config |
| `fuelphp/fuel/app/bootstrap.php` | App bootstrap (core bootstrap, autoloader, environment setup) |
| `fuelphp/public/index.php` | Entry point (constants, autoloader, routing, error handling) |

### Framework & Package Code

| Directory | Description | Approximate LOC |
|-----------|-------------|----------------|
| `fuelphp/fuel/core/` | FuelPHP Core framework | ~145,000 |
| `fuelphp/fuel/packages/orm/` | ORM package | ~10,000 |
| `fuelphp/fuel/packages/auth/` | Authentication package (not used by app) | ~5,000 |
| `fuelphp/fuel/packages/email/` | Email package (not used by app) | ~3,000 |
| `fuelphp/fuel/packages/oil/` | CLI tool package | ~3,000 |
| `fuelphp/fuel/packages/parser/` | Template parser package (not used by app) | ~1,000 |

## Database Schema (`schema.sql`)

```sql
CREATE TABLE pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    created_at INT,        -- Unix timestamp (not DATETIME)
    updated_at INT         -- Unix timestamp (not DATETIME)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

## Migration Context: FuelPHP 1.8 → Laravel 13

This codebase is targeted for migration to Laravel 13 with focus on:
1. **Routing**: FuelPHP convention-based (`_root_`, `action_*` methods) → Laravel route files (`routes/web.php`)
2. **Controllers**: `Controller_Template` with `action_*` prefix → Laravel Controllers with resource methods
3. **Models**: `Orm\Model` with observers → Eloquent Model with `$timestamps`, `$fillable`, `$casts`
4. **Views**: PHP templates with `e()` escaping → Blade templates with `{{ }}` auto-escaping
5. **Presenters**: FuelPHP Presenter (ViewModel) pattern → Laravel View Composers or inline logic

See [Migration Component Order](./migration/component-order.md) for the detailed migration plan.

---

*[← Back to README](./README.md)*
