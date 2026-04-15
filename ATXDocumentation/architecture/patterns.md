# Architectural Patterns

[← Back to README](../README.md) | [System Overview](./system-overview.md) | [Components](./components.md)

## Primary Pattern: MVC + Presenter

The application implements the **Model-View-Controller** pattern extended with **Presenters** (also known as ViewModels in FuelPHP).

```
                    HTTP Request
                         │
                         ▼
              ┌──────────────────┐
              │   Controller     │  Controller_Wiki
              │  (action_*)      │  extends Controller_Template
              └───┬─────────┬───┘
                  │         │
         Data     │         │  View Model
         Access   │         │  Preparation
                  ▼         ▼
          ┌──────────┐  ┌──────────────┐
          │  Model   │  │  Presenter   │  Presenter_Wiki_*
          │(Orm\Model)│  │ (ViewModel)  │  extends Presenter
          └────┬─────┘  └──────┬───────┘
               │               │
               │               ▼
               │        ┌──────────────┐
               │        │    View      │  PHP templates
               │        │ (template)   │  (.php files)
               │        └──────────────┘
               │
               ▼
          ┌──────────┐
          │ Database  │  MySQL 8.0
          │ (pages)   │
          └──────────┘
```

### Pattern Details

#### 1. Template Controller Pattern
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, line 3

```php
class Controller_Wiki extends Controller_Template
{
    public $template = 'template';  // Auto-loads views/template.php
```

- `Controller_Template` automatically loads and renders a master template
- Controller actions assign variables to `$this->template->property`
- The template wraps all content in a consistent layout
- **Laravel Equivalent**: Blade layouts with `@extends('layouts.app')` and `@section('content')`

#### 2. Presenter (ViewModel) Pattern
**Source**: `fuelphp/fuel/app/classes/presenter/wiki/*.php`

```php
$presenter = Presenter::forge('wiki/index');  // Creates Presenter_Wiki_Index
$presenter->pages = $data;                     // Assigns data
$this->template->content = $presenter;         // Assigns to template
```

- Separates data preparation from view rendering
- Each presenter has a `view()` method that prepares view data
- Automatically resolves to a corresponding view file
- **Laravel Equivalent**: View Composers (`View::composer()`) or returning data directly from controllers

#### 3. Convention-Based Routing Pattern
**Source**: `fuelphp/fuel/app/config/routes.php`

```
URL segments: /controller/action/param1/param2
Convention:   Controller_{Segment1}::action_{segment2}($param1, $param2)
```

- Controller class names use underscores mapped from URL: `wiki` → `Controller_Wiki`
- Action methods are prefixed with `action_`: `view` → `action_view()`
- Parameters are passed positionally from URI segments
- Special routes: `_root_` (home page), `_404_` (not found)
- **Laravel Equivalent**: Explicit route definitions in `routes/web.php`

#### 4. ORM Observer Pattern
**Source**: `fuelphp/fuel/app/classes/model/page.php`, lines 13-20

```php
protected static $_observers = array(
    'Orm\Observer_CreatedAt' => array(
        'events' => array('before_insert'),
        'mysql_timestamp' => false,       // Uses Unix timestamp
    ),
    'Orm\Observer_UpdatedAt' => array(
        'events' => array('before_save'),
        'mysql_timestamp' => false,       // Uses Unix timestamp
    ),
);
```

- Observers hook into ORM lifecycle events (`before_insert`, `before_save`)
- Automatically manage `created_at` and `updated_at` fields
- Unix timestamps (INT) instead of MySQL DATETIME columns
- **Laravel Equivalent**: Eloquent's built-in `$timestamps = true` with `$dateFormat = 'U'` or Carbon-based DATETIME

#### 5. Environment-Based Configuration Pattern
**Source**: `fuelphp/fuel/app/config/db.php` + `config/{env}/db.php`

```
config/db.php             → Base configuration (with env vars)
config/development/db.php → Development overrides (hardcoded)
config/production/db.php  → Production overrides (hardcoded)
config/staging/db.php     → Staging overrides
config/test/db.php        → Test overrides
```

- Base config uses `getenv()` for flexible deployment
- Environment-specific configs are merged on top of the base
- Environment determined by `FUEL_ENV` variable in `bootstrap.php`
- **Laravel Equivalent**: `.env` file with `config/*.php` reading `env()` values

#### 6. Factory Pattern (forge)
**Source**: Various locations in the controller

```php
Model_Page::forge($data);           // Create model instance
Presenter::forge('wiki/index');      // Create presenter instance
Response::forge($response);          // Create response instance
```

- FuelPHP uses `::forge()` as a factory method instead of `new`
- Enables static factory creation with configuration
- **Laravel Equivalent**: `new Model($data)` or `Model::create($data)`, `view()` helper

## Anti-Patterns Identified

### 1. GET-Based Delete Operation
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 84-93

```php
public function action_delete($id = null)
{
    if ($id) {
        $page = Model_Page::find($id);
        if ($page) {
            $page->delete();
        }
    }
    return Response::redirect('wiki');
}
```

- DELETE operations use GET method (accessible via URL in browser)
- No CSRF token verification
- Could be exploited via URL pre-fetching or cross-site requests
- **Fix in Laravel**: Use `Route::delete()` with `@csrf` and `@method('DELETE')` in forms

### 2. Combined GET/POST Handler
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 35-55, 57-82

```php
public function action_create()
{
    if (Input::method() == 'POST') { /* handle create */ }
    // ... render form
}
```

- Single method handles both form display (GET) and form processing (POST)
- **Fix in Laravel**: Separate into `create()` (GET) and `store()` (POST) methods

### 3. No Input Validation
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`

- User input from `Input::post()` is used directly without validation
- No length checks, required field validation, or sanitization
- **Fix in Laravel**: Use Form Request classes with validation rules

### 4. Hardcoded Credentials
**Source**: `fuelphp/fuel/app/config/production/db.php`, lines 24-26

```php
'username' => 'fuel_app',
'password' => 'super_secret_password',
```

- Database credentials hardcoded in source code for all environments
- **Fix in Laravel**: Use `.env` file (excluded from version control)

---

*[← Back to README](../README.md) | [System Overview](./system-overview.md)*
