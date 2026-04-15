# Outdated Components

[← Back to README](../README.md) | [Summary](./summary.md) | [Maintenance Burden →](./maintenance-burden.md)

## High Severity — EOL Runtimes and Frameworks

### FuelPHP 1.8.2 (Framework)
- **Severity**: High
- **Source Files**: `fuelphp/fuel/core/`, `fuelphp/fuel/packages/`
- **Version**: 1.8.2 (copyright 2010-2019)
- **Last Release**: 2019
- **Status**: ⛔ Abandoned / No active development
- **Impact**: No security patches, no PHP 8.x compatibility, no community support
- **Evidence**: Framework header: `@copyright 2010 - 2019 Fuel Development Team` in all source files
- **Migration Path**: Replace with Laravel 13

### PHP 7.4 (Runtime)
- **Severity**: High
- **Source File**: `docker-compose.yml` (`shinsenter/fuelphp:php7.4-tidy`)
- **Version**: 7.4
- **EOL Date**: November 28, 2022
- **Status**: ⛔ End of Life — no security updates
- **Impact**: Known vulnerabilities unpatched, incompatible with modern PHP packages
- **Migration Path**: Upgrade to PHP 8.2+ (required by Laravel 13)

### PHP 5.4+ Compatibility (Code Target)
- **Severity**: High
- **Source Files**: `fuelphp/fuel/app/bootstrap.php`, `fuelphp/public/index.php` (header comments)
- **Version**: PHP 5.4+ (released March 2012, EOL September 2015)
- **Status**: ⛔ Ancient — over 10 years past EOL
- **Impact**: Code does not use modern PHP features (strict typing, union types, named arguments, enums)
- **Migration Path**: Will be resolved by migration to Laravel 13/PHP 8.2+

---

## Medium Severity — Outdated Dependencies

### monolog/monolog ^1.18
- **Severity**: Medium
- **Source File**: `fuelphp/fuel/core/composer.json`
- **Current Constraint**: `^1.18`
- **Current Branch Status**: 1.x — EOL
- **Latest Stable**: 3.x
- **Gap**: 2 major versions behind
- **Impact**: Missing PSR-3 v3 support, missing structured logging features
- **Migration Path**: Laravel 13 includes monolog 3.x by default

### phpseclib/phpseclib ^2.0.0
- **Severity**: Medium
- **Source File**: `fuelphp/fuel/core/composer.json`
- **Current Constraint**: `^2.0.0`
- **Current Branch Status**: 2.x — Legacy maintenance
- **Latest Stable**: 3.x
- **Gap**: 1 major version behind
- **Impact**: Missing modern cryptographic improvements and PHP 8.x optimizations
- **Migration Path**: Not needed in Laravel unless SSH/RSA features are required

### michelf/php-markdown 1.7.0
- **Severity**: Medium
- **Source File**: `fuelphp/fuel/core/composer.json`
- **Current Constraint**: `1.7.0` (exact pin)
- **Latest Stable**: 2.x
- **Gap**: 1 major version behind, pinned to exact version
- **Impact**: Missing performance improvements and spec compliance updates
- **Migration Path**: Use `league/commonmark` in Laravel if markdown is needed

### Bootstrap 3.x (CSS/JS)
- **Severity**: Medium
- **Source File**: `fuelphp/fuel/app/views/template.php` (CDN references via `Asset::css()`, `Asset::js()`)
- **Current Version**: 3.x
- **Latest Stable**: 5.x
- **Gap**: 2 major versions behind
- **Impact**: jQuery dependency, outdated responsive grid, missing modern components
- **Migration Path**: Upgrade to Bootstrap 5.x or switch to Tailwind CSS

---

## Low Severity — Build/Dev Dependencies

### composer/installers ~1.0
- **Severity**: Low
- **Source File**: `fuelphp/fuel/core/composer.json`, `fuelphp/fuel/packages/orm/composer.json`
- **Current Constraint**: `~1.0`
- **Latest Stable**: 2.x
- **Impact**: Build-time only, manages FuelPHP package installation paths
- **Migration Path**: Not needed in Laravel (standard Composer autoloading)

### paragonie/sodium_compat ^1.6
- **Severity**: Low
- **Source File**: `fuelphp/fuel/core/composer.json`
- **Current Constraint**: `^1.6`
- **Status**: Still maintained, but unnecessary on PHP 8.x (native ext-sodium)
- **Migration Path**: Not needed in Laravel/PHP 8.x

---

*[← Back to README](../README.md) | [Maintenance Burden →](./maintenance-burden.md)*
