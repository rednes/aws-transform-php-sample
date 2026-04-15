# Dependency Analysis

[← Back to README](../README.md) | [Architecture Dependencies](../architecture/dependencies.md) | [Security Patterns →](./security-patterns.md)

## Internal Dependency Map

### Module-to-Module Dependencies

```
Application Code (fuelphp/fuel/app/)
├── controller/wiki.php
│   ├── DEPENDS ON: Model_Page (model/page.php)
│   ├── DEPENDS ON: Presenter (core framework)
│   ├── DEPENDS ON: Controller_Template (core framework)
│   ├── DEPENDS ON: Response (core framework)
│   ├── DEPENDS ON: Input (core framework)
│   └── DEPENDS ON: Uri (core framework)
│
├── model/page.php
│   ├── DEPENDS ON: Orm\Model (packages/orm)
│   ├── DEPENDS ON: Orm\Observer_CreatedAt (packages/orm)
│   └── DEPENDS ON: Orm\Observer_UpdatedAt (packages/orm)
│
├── presenter/wiki/*.php
│   └── DEPENDS ON: Presenter (core framework)
│
├── views/*.php
│   ├── DEPENDS ON: Uri (core framework) - URL generation
│   ├── DEPENDS ON: e() function (core framework) - HTML escaping
│   └── DEPENDS ON: Bootstrap 3.x CSS/JS (CDN)
│
└── config/*.php
    └── DEPENDS ON: getenv() / $_SERVER / $_ENV - environment variables
```

### Framework Internal Dependencies

```
fuel/core (FuelPHP 1.8.2)
├── Controller_Template → Controller → Request → Router → Route
├── Presenter → View → Finder
├── Input → Security → Sanitization
├── Response → Fuel
├── Uri → Router
├── Orm\Model → Database\Connection → Database\Query
│   └── Orm\Observer_* → Event system
└── Config → Finder → File system
```

## External Dependency Analysis

### Direct Dependencies (from composer.json)

| Package | Constraint | Resolved Range | Used By App | Risk Level |
|---------|-----------|---------------|-------------|------------|
| `composer/installers` | `~1.0` | 1.0.x - 1.x.x | No (build tool) | Low |
| `phpseclib/phpseclib` | `^2.0.0` | 2.0.0 - 2.x.x | No (framework) | Medium |
| `paragonie/sodium_compat` | `^1.6` | 1.6.0 - 1.x.x | No (framework) | Low |
| `monolog/monolog` | `^1.18` | 1.18.0 - 1.x.x | No (framework) | Medium |
| `michelf/php-markdown` | `1.7.0` | 1.7.0 (exact) | No (framework) | Low |

### Dependency Usage in Application Code

The application code (`fuelphp/fuel/app/`) does **not directly** reference any Composer dependency. All external packages are consumed indirectly through the FuelPHP framework:

- **monolog/monolog**: Used by FuelPHP's `Log` class for application logging
- **phpseclib/phpseclib**: Used by FuelPHP's `Crypt` class for encryption
- **paragonie/sodium_compat**: Sodium polyfill for PHP versions without native ext-sodium
- **michelf/php-markdown**: Used by FuelPHP's `Markdown` class
- **composer/installers**: Build-time only, manages FuelPHP package installation paths

### Transitive Dependencies

Since the FuelPHP core vendored packages are included in the repository (not via a `vendor/` directory from Composer install), transitive dependencies are already resolved within the framework code itself.

## Migration Dependency Mapping: FuelPHP → Laravel 13

| FuelPHP Dependency | Laravel 13 Equivalent | Notes |
|-------------------|----------------------|-------|
| `fuel/core` | `laravel/framework` | Complete framework replacement |
| `fuel/orm` (Orm\Model) | `illuminate/database` (Eloquent) | Built into Laravel |
| `phpseclib/phpseclib` | Not needed | Laravel uses OpenSSL natively |
| `monolog/monolog` ^1.18 | `monolog/monolog` ^3.x | Laravel includes modern Monolog |
| `michelf/php-markdown` | `league/commonmark` (optional) | If markdown is needed |
| `paragonie/sodium_compat` | Not needed | PHP 8.x has native sodium |
| `composer/installers` | Not needed | Standard Composer autoloading |
| Bootstrap 3.x (CDN) | Bootstrap 5.x or Tailwind CSS | Via Vite/npm |

## Dependency Health Summary

| Metric | Value |
|--------|-------|
| Total direct dependencies | 5 (via fuel/core) + 1 (via fuel/orm) |
| Dependencies with known EOL | 2 (monolog ^1.x, phpseclib ^2.x) |
| Dependencies with updates available | 4 of 5 |
| Dependencies used directly by app | 0 |
| Security-sensitive dependencies | 2 (phpseclib, sodium_compat) |
| Build-only dependencies | 1 (composer/installers) |

---

*[← Back to README](../README.md) | [Architecture Dependencies](../architecture/dependencies.md)*
