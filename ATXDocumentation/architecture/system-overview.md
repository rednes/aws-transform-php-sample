# System Overview

[← Back to README](../README.md) | [Components →](./components.md) | [Dependencies →](./dependencies.md) | [Patterns →](./patterns.md)

## System Architecture

This is a **monolithic web application** built on the FuelPHP 1.8.2 framework, implementing a Wiki system with full CRUD functionality. The application follows the **MVC + Presenter** architectural pattern.

### High-Level Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                        Browser                               │
│                    (HTTP Client)                              │
└─────────────┬───────────────────────────────┬───────────────┘
              │ HTTP Request                   ▲ HTTP Response
              ▼                               │
┌─────────────────────────────────────────────────────────────┐
│                 Docker: web service                          │
│                 (shinsenter/fuelphp:php7.4-tidy)            │
│  ┌──────────────────────────────────────────────────────┐   │
│  │                   Apache / PHP 7.4                    │   │
│  │  ┌────────────────────────────────────────────────┐  │   │
│  │  │              FuelPHP 1.8.2 Framework            │  │   │
│  │  │                                                │  │   │
│  │  │  public/index.php                              │  │   │
│  │  │       │                                        │  │   │
│  │  │       ▼                                        │  │   │
│  │  │  bootstrap.php → Fuel::init()                  │  │   │
│  │  │       │                                        │  │   │
│  │  │       ▼                                        │  │   │
│  │  │  Router → Controller_Wiki                      │  │   │
│  │  │       │                                        │  │   │
│  │  │       ├─→ Model_Page (Orm\Model)               │  │   │
│  │  │       │                                        │  │   │
│  │  │       └─→ Presenter_Wiki_* → View (template)   │  │   │
│  │  └────────────────────────────────────────────────┘  │   │
│  └──────────────────────────────────────────────────────┘   │
└─────────────┬───────────────────────────────────────────────┘
              │ PDO MySQL Connection
              ▼
┌─────────────────────────────────────────────────────────────┐
│                 Docker: db service                           │
│                 (mysql:8.0)                                  │
│                                                             │
│  Database: fuelphp                                          │
│  Table: pages (id, title, content, created_at, updated_at)  │
└─────────────────────────────────────────────────────────────┘
```

## Request Lifecycle

The FuelPHP request lifecycle processes each HTTP request through the following stages:

### 1. Entry Point (`fuelphp/public/index.php`, lines 1-161)

```
HTTP Request → Apache → public/index.php
```

- Defines path constants: `DOCROOT`, `APPPATH`, `PKGPATH`, `COREPATH`
- Sets up profiling markers (`FUEL_START_TIME`, `FUEL_START_MEM`)
- Loads the `Autoloader` class from core
- Defines the `$routerequest` closure for exception-based routing
- Boots the application via `bootstrap.php`
- Executes the main request and catches HTTP exceptions (400, 403, 404, 500)

### 2. Bootstrap (`fuelphp/fuel/app/bootstrap.php`, lines 1-35)

```
bootstrap.php → Core bootstrap → Autoloader → Environment → Fuel::init()
```

- Requires core bootstrap (`COREPATH . 'bootstrap.php'`)
- Registers the autoloader
- Determines environment from `FUEL_ENV` (server var, env var, or getenv)
- Initializes the framework with `Fuel::init('config.php')`

### 3. Routing

FuelPHP uses convention-based routing with two explicit route definitions:

**Route Configuration** (`fuelphp/fuel/app/config/routes.php`, lines 13-16):
```php
return array(
    '_root_' => 'wiki/index',   // Root URL (/) maps to Controller_Wiki::action_index()
    '_404_'  => 'wiki/index',   // 404 errors also route to wiki index
);
```

**Convention-Based Routing Pattern**:
```
URL: /wiki/{action}/{param}
Maps to: Controller_Wiki::action_{action}($param)

Examples:
  /              → Controller_Wiki::action_index()     [via _root_ route]
  /wiki          → Controller_Wiki::action_index()     [convention]
  /wiki/index    → Controller_Wiki::action_index()     [explicit]
  /wiki/view/1   → Controller_Wiki::action_view(1)     [convention]
  /wiki/create   → Controller_Wiki::action_create()    [convention]
  /wiki/edit/1   → Controller_Wiki::action_edit(1)     [convention]
  /wiki/delete/1 → Controller_Wiki::action_delete(1)   [convention]
```

### 4. Controller Execution

The `Controller_Wiki` extends `Controller_Template`, which provides:
- Automatic template loading and rendering
- The `$template` property for assigning view variables
- Before/after hooks for template setup

### 5. Presenter Processing

Presenters (FuelPHP's ViewModel pattern) prepare data for views:
```
Controller → Presenter::forge('wiki/action') → Presenter_Wiki_{Action}::view() → View rendering
```

### 6. Response Generation

```
View template renders → Response body assembled → HTTP Response sent → Profiling injected
```

## Technology Stack Summary

| Layer | Technology | Source File |
|-------|-----------|-------------|
| Entry Point | `public/index.php` | `fuelphp/public/index.php` |
| Bootstrap | `bootstrap.php` | `fuelphp/fuel/app/bootstrap.php` |
| Framework | FuelPHP 1.8.2 Core | `fuelphp/fuel/core/` |
| Routing | Config-based + Convention | `fuelphp/fuel/app/config/routes.php` |
| Controller | `Controller_Template` | `fuelphp/fuel/app/classes/controller/wiki.php` |
| Model (ORM) | `Orm\Model` | `fuelphp/fuel/app/classes/model/page.php` |
| Presenters | `Presenter` (ViewModel) | `fuelphp/fuel/app/classes/presenter/wiki/*.php` |
| Views | PHP templates | `fuelphp/fuel/app/views/wiki/*.php` |
| Database | MySQL 8.0 (PDO) | `fuelphp/fuel/app/config/db.php` |
| CSS | Bootstrap 3.x (CDN) | Embedded in `template.php` |
| Container | Docker Compose 3.8 | `docker-compose.yml` |

## Laravel 13 Equivalent Architecture

| FuelPHP Component | Laravel 13 Equivalent |
|-------------------|----------------------|
| `public/index.php` → `bootstrap.php` | `public/index.php` → `bootstrap/app.php` |
| `config/routes.php` (`_root_`, convention) | `routes/web.php` (explicit `Route::` definitions) |
| `Controller_Template` | Base Controller with Blade layout |
| `Presenter::forge()` | View Composers or inline controller logic |
| `Orm\Model` | Eloquent Model |
| PHP template views | Blade templates (`.blade.php`) |
| Environment-specific PHP configs | `.env` file with `config/*.php` |

---

*[← Back to README](../README.md) | [Components →](./components.md)*
