# Program Structure

[← Back to README](../README.md) | [Interfaces](./interfaces.md) | [Data Models →](./data-models.md)

## Complete Structural Hierarchy

```
aws-transform-php-sample/                    # Project Root
├── docker-compose.yml                       # Docker orchestration (web + db)
├── schema.sql                               # Database initialization script
├── README.md                                # Project README
├── LICENSE                                  # License file
├── .gitignore                               # Git ignore rules
│
└── fuelphp/                                 # FuelPHP Application Root
    ├── public/                              # Web Document Root (Apache)
    │   └── index.php                        # Entry Point (lines 1-161)
    │       ├── Defines: DOCROOT, APPPATH, PKGPATH, COREPATH
    │       ├── Loads: Autoloader
    │       ├── Defines: $routerequest closure
    │       ├── Boots: bootstrap.php
    │       └── Handles: HTTP exceptions (400, 403, 404, 500)
    │
    └── fuel/                                # FuelPHP Framework Directory
        ├── app/                             # APPLICATION CODE
        │   ├── bootstrap.php                # App Bootstrap (lines 1-35)
        │   │   ├── Requires: core bootstrap
        │   │   ├── Registers: Autoloader
        │   │   ├── Sets: Environment (FUEL_ENV)
        │   │   └── Calls: Fuel::init('config.php')
        │   │
        │   ├── classes/                     # Application Classes
        │   │   ├── controller/
        │   │   │   └── wiki.php             # Controller_Wiki (lines 1-95)
        │   │   │       ├── extends Controller_Template
        │   │   │       ├── $template = 'template'
        │   │   │       ├── action_index()        [lines 8-17]
        │   │   │       ├── action_view($id)      [lines 19-33]
        │   │   │       ├── action_create()       [lines 35-55]
        │   │   │       ├── action_edit($id)      [lines 57-82]
        │   │   │       └── action_delete($id)    [lines 84-93]
        │   │   │
        │   │   ├── model/
        │   │   │   └── page.php             # Model_Page (lines 1-22)
        │   │   │       ├── extends \Orm\Model
        │   │   │       ├── $_table_name = 'pages'
        │   │   │       ├── $_properties: id, title, content, created_at, updated_at
        │   │   │       └── $_observers: CreatedAt, UpdatedAt
        │   │   │
        │   │   └── presenter/wiki/
        │   │       ├── index.php            # Presenter_Wiki_Index (lines 1-13)
        │   │       │   └── view(): sets pages, total
        │   │       ├── view.php             # Presenter_Wiki_View (lines 1-14)
        │   │       │   └── view(): sets page, created_at, updated_at
        │   │       ├── create.php           # Presenter_Wiki_Create (lines 1-8)
        │   │       │   └── view(): empty
        │   │       └── edit.php             # Presenter_Wiki_Edit (lines 1-10)
        │   │           └── view(): sets page
        │   │
        │   ├── views/                       # View Templates
        │   │   ├── template.php             # Master Layout (lines 1-28)
        │   │   │   ├── HTML5 doctype, lang="ja"
        │   │   │   ├── Bootstrap CSS via Asset::css()
        │   │   │   ├── Conditional: title, back_link, subtitle
        │   │   │   ├── Content: <?php echo $content; ?>
        │   │   │   └── Bootstrap JS via Asset::js()
        │   │   │
        │   │   └── wiki/
        │   │       ├── index.php            # Page List View (lines 1-47)
        │   │       │   ├── "Create new page" button
        │   │       │   ├── Page list with edit/delete actions
        │   │       │   └── Empty state message
        │   │       ├── view.php             # Single Page View (lines 1-20)
        │   │       │   ├── Timestamps display
        │   │       │   ├── Edit/Delete buttons
        │   │       │   └── Content with nl2br(e())
        │   │       ├── create.php           # Create Form (lines 1-33)
        │   │       │   ├── Title input (required)
        │   │       │   ├── Content textarea
        │   │       │   └── Submit/Cancel buttons
        │   │       └── edit.php             # Edit Form (lines 1-31)
        │   │           ├── Pre-filled title input
        │   │           ├── Pre-filled content textarea
        │   │           └── Submit/Cancel buttons
        │   │
        │   ├── config/                      # Configuration
        │   │   ├── config.php               # Main App Config
        │   │   │   ├── security.uri_filter = ['htmlentities']
        │   │   │   ├── security.output_filter = ['Security::htmlentities']
        │   │   │   ├── security.whitelisted_classes = [Presenter, Response, View, ViewModel, Closure]
        │   │   │   ├── package_paths = [PKGPATH]
        │   │   │   └── always_load.packages = ['orm']
        │   │   │
        │   │   ├── routes.php               # Route Definitions
        │   │   │   ├── '_root_' => 'wiki/index'
        │   │   │   └── '_404_' => 'wiki/index'
        │   │   │
        │   │   ├── db.php                   # Base DB Config (PDO MySQL, env vars)
        │   │   ├── development/db.php       # Dev DB Overrides (root/root)
        │   │   ├── production/db.php        # Prod DB Overrides (hardcoded creds)
        │   │   ├── staging/db.php           # Staging DB Overrides
        │   │   └── test/db.php              # Test DB Overrides
        │   │
        │   ├── logs/                        # Application Logs
        │   └── tasks/
        │       └── robots.php               # CLI Task
        │
        ├── core/                            # FUELPHP CORE FRAMEWORK (~145K LOC)
        │   ├── composer.json                # Core dependencies
        │   ├── bootstrap.php                # Core bootstrap
        │   ├── classes/                     # Framework classes (controller, model, router, etc.)
        │   ├── config/                      # Default framework configs
        │   ├── lang/                        # Language files
        │   ├── tasks/                       # CLI tasks
        │   ├── tests/                       # Framework unit tests
        │   └── views/                       # Default error views (400, 403, 404, 500)
        │
        └── packages/                        # FUELPHP PACKAGES
            ├── orm/                         # ORM Package (~10K LOC)
            │   ├── composer.json
            │   ├── classes/                 # Orm\Model, relations, observers, query
            │   └── config/
            ├── auth/                        # Auth Package (not used by app)
            ├── email/                       # Email Package (not used by app)
            ├── oil/                         # CLI Tool Package
            └── parser/                      # Template Parser Package (not used by app)
```

## File Count Summary

| Directory | File Count | Lines of Code (est.) | Status |
|-----------|-----------|---------------------|--------|
| `fuel/app/classes/` | 7 PHP files | ~170 LOC | **Application Code** |
| `fuel/app/views/` | 5 PHP files | ~160 LOC | **Application Code** |
| `fuel/app/config/` | 7 PHP files | ~300 LOC | **Application Config** |
| `fuel/core/` | ~160 PHP files | ~145,000 LOC | Framework (vendored) |
| `fuel/packages/` | ~80 PHP files | ~20,000 LOC | Framework packages (vendored) |

## Laravel 13 Target Structure

```
laravel-wiki/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── WikiController.php       ← Controller_Wiki
│   │   └── Requests/
│   │       └── StorePageRequest.php     ← Input validation (new)
│   ├── Models/
│   │   └── Page.php                     ← Model_Page
│   └── View/
│       └── Composers/                   ← Presenters (optional)
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php            ← template.php
│       └── wiki/
│           ├── index.blade.php          ← wiki/index.php
│           ├── show.blade.php           ← wiki/view.php
│           ├── create.blade.php         ← wiki/create.php
│           └── edit.blade.php           ← wiki/edit.php
├── routes/
│   └── web.php                          ← config/routes.php
├── database/
│   └── migrations/
│       └── xxxx_create_pages_table.php  ← schema.sql
├── .env                                 ← config/db.php + env configs
└── docker-compose.yml                   ← docker-compose.yml
```

---

*[← Back to README](../README.md) | [Interfaces](./interfaces.md)*
