# Dependencies

[← Back to README](../README.md) | [System Overview](./system-overview.md) | [Components](./components.md) | [Patterns](./patterns.md)

## Internal Dependency Graph

```
┌─────────────────────────────────────────────────────┐
│                  Application Layer                    │
│                                                       │
│  Controller_Wiki ──→ Model_Page                      │
│       │                   │                           │
│       ├──→ Presenter_Wiki_Index                      │
│       ├──→ Presenter_Wiki_View                       │
│       ├──→ Presenter_Wiki_Create                     │
│       └──→ Presenter_Wiki_Edit                       │
│                                                       │
│  Presenter_Wiki_* ──→ View templates (wiki/*.php)    │
│  Controller_Wiki  ──→ View template (template.php)   │
└───────────────┬───────────────────────────────────────┘
                │ depends on
                ▼
┌─────────────────────────────────────────────────────┐
│                  Framework Layer                      │
│                                                       │
│  FuelPHP Core 1.8.2                                  │
│    ├── Controller_Template (extends Controller)       │
│    ├── Presenter (ViewModel)                         │
│    ├── Response                                      │
│    ├── Input                                         │
│    ├── Uri                                           │
│    ├── Router                                        │
│    ├── View                                          │
│    ├── Config                                        │
│    ├── Security                                      │
│    └── Database (PDO)                                │
│                                                       │
│  FuelPHP ORM Package                                 │
│    ├── Orm\Model                                     │
│    ├── Orm\Observer_CreatedAt                        │
│    └── Orm\Observer_UpdatedAt                        │
└───────────────┬───────────────────────────────────────┘
                │ depends on
                ▼
┌─────────────────────────────────────────────────────┐
│              External Dependencies (Composer)         │
│                                                       │
│  composer/installers     ~1.0                        │
│  phpseclib/phpseclib     ^2.0.0                      │
│  paragonie/sodium_compat ^1.6                        │
│  monolog/monolog         ^1.18                       │
│  michelf/php-markdown    1.7.0                       │
└───────────────┬───────────────────────────────────────┘
                │ runs on
                ▼
┌─────────────────────────────────────────────────────┐
│              Runtime Environment                      │
│                                                       │
│  PHP 7.4 (shinsenter/fuelphp:php7.4-tidy Docker)    │
│  MySQL 8.0 (mysql:8.0 Docker)                       │
│  Apache (embedded in Docker image)                    │
└─────────────────────────────────────────────────────┘
```

## Application → Framework Dependencies

### Controller_Wiki Dependencies

| FuelPHP Class | Method/Property | Usage | Source Line |
|---------------|----------------|-------|-------------|
| `Controller_Template` | Base class (extends) | Template-based controller | `wiki.php` line 3 |
| `Presenter` | `::forge($view)` | Create presenter instances | `wiki.php` lines 12, 28, 53, 76 |
| `Model_Page` | `::find()`, `::forge()` | ORM data access | `wiki.php` lines 13, 23, 44, 64, 87 |
| `Response` | `::redirect($url)` | HTTP redirects | `wiki.php` lines 21, 25, 49, 60, 63, 73, 93 |
| `Input` | `::method()`, `::post()` | HTTP input handling | `wiki.php` lines 38, 39, 40, 68, 69 |
| `Uri` | `::create($url)` | URL generation | `wiki.php` lines 30, 52, 77 |

### Model_Page Dependencies

| FuelPHP Class | Relationship | Source |
|---------------|-------------|--------|
| `Orm\Model` | Extends (parent class) | `page.php` line 3 |
| `Orm\Observer_CreatedAt` | Observer (before_insert) | `page.php` line 14 |
| `Orm\Observer_UpdatedAt` | Observer (before_save) | `page.php` line 18 |

## External Dependencies (Composer)

### fuel/core Dependencies

| Package | Version Constraint | Purpose | Current Latest | Status |
|---------|-------------------|---------|---------------|--------|
| `composer/installers` | `~1.0` | Manages FuelPHP package installation paths | 2.x | ⚠️ Outdated |
| `phpseclib/phpseclib` | `^2.0.0` | PHP Secure Communications Library (SSH, RSA, etc.) | 3.x | ⚠️ Legacy branch |
| `paragonie/sodium_compat` | `^1.6` | Libsodium polyfill for older PHP versions | 1.x (latest) | ✅ Compatible |
| `monolog/monolog` | `^1.18` | PSR-3 logging library | 3.x | ⚠️ EOL branch |
| `michelf/php-markdown` | `1.7.0` | Markdown to HTML converter | 2.x | ⚠️ Pinned to old version |

### fuel/orm Dependencies

| Package | Version Constraint | Purpose |
|---------|-------------------|---------|
| `composer/installers` | `~1.0` | Package installation path management |

## Frontend Dependencies (CDN)

| Library | Version | Source | Status |
|---------|---------|--------|--------|
| Bootstrap CSS | 3.x | CDN link in `template.php` | ⚠️ Outdated (5.x current) |
| Bootstrap JS | 3.x | CDN link in `template.php` | ⚠️ Outdated |
| jQuery | (implied by Bootstrap 3) | CDN link in `template.php` | ⚠️ Outdated |

## Dependency Criticality Analysis

| Dependency | Criticality | Impact if Removed | Migration Impact |
|-----------|-------------|-------------------|-----------------|
| FuelPHP Core | **Critical** | App completely non-functional | Replaced by Laravel framework |
| FuelPHP ORM | **Critical** | All data access fails | Replaced by Eloquent |
| MySQL 8.0 | **Critical** | No data persistence | Can be retained in Laravel |
| phpseclib | **Low** | App doesn't directly use it | Not needed in Laravel |
| monolog | **Low** | Logging functionality lost | Laravel uses Monolog via `illuminate/log` |
| php-markdown | **Low** | App doesn't directly use it | Can use `league/commonmark` in Laravel |
| Bootstrap 3 | **Medium** | UI layout broken | Upgrade to Bootstrap 5 during migration |

---

*[← Back to README](../README.md) | [Dependency Analysis](../analysis/dependency-analysis.md)*
