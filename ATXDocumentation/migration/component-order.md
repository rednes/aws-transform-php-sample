# Component Migration Order — FuelPHP 1.8 → Laravel 13

[← Back to README](../README.md) | [Test Specifications →](./test-specifications.md) | [Validation Criteria →](./validation-criteria.md)

## Migration Strategy: Greenfield Rewrite

Due to the fundamental architectural differences between FuelPHP 1.8 and Laravel 13, and the small size of the application (~321 LOC custom code), a **greenfield rewrite** is recommended over incremental migration.

---

## Phase 1: Project Setup

### Step 1.1: Create Laravel 13 Project
- **Priority**: Must be done first
- **Command**: `composer create-project laravel/laravel wiki-app`
- **Requirements**: PHP 8.2+, Composer 2.x
- **Verification**: `php artisan serve` starts successfully

### Step 1.2: Configure Docker Environment
- **From**: `docker-compose.yml` with `shinsenter/fuelphp:php7.4-tidy`
- **To**: `docker-compose.yml` with `php:8.2-apache` or `serversideup/php:8.2-fpm-nginx`
- **Changes**:
  - Update PHP image to 8.2+
  - Keep MySQL 8.0 service
  - Add Laravel-specific volume mounts
  - Use `.env` for credentials instead of Docker environment variables

---

## Phase 2: Database Layer

### Step 2.1: Create Laravel Migration
- **From**: `schema.sql` (direct SQL)
- **To**: `database/migrations/xxxx_create_pages_table.php`
- **Mapping**:

```php
// database/migrations/xxxx_xx_xx_create_pages_table.php
Schema::create('pages', function (Blueprint $table) {
    $table->id();                           // ← id INT AUTO_INCREMENT PK
    $table->string('title', 255);           // ← title VARCHAR(255) NOT NULL
    $table->text('content')->nullable();    // ← content TEXT (nullable)
    $table->timestamps();                   // ← created_at, updated_at (TIMESTAMP)
});
```

- **Data Migration Note**: If migrating existing data, Unix INT timestamps need conversion to DATETIME format

### Step 2.2: Configure Database Connection
- **From**: `fuelphp/fuel/app/config/db.php` + environment overrides
- **To**: `.env` file + `config/database.php`

```env
# .env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=fuelphp
DB_USERNAME=root
DB_PASSWORD=root
```

---

## Phase 3: Model Layer

### Step 3.1: Create Eloquent Page Model
- **From**: `fuelphp/fuel/app/classes/model/page.php` (Model_Page extends Orm\Model)
- **To**: `app/Models/Page.php`
- **Mapping**:

| FuelPHP | Laravel 13 |
|---------|-----------|
| `protected static $_table_name = 'pages'` | `protected $table = 'pages'` |
| `protected static $_properties = [...]` | `protected $fillable = ['title', 'content']` |
| `Orm\Observer_CreatedAt` (before_insert) | Built-in `$timestamps = true` |
| `Orm\Observer_UpdatedAt` (before_save) | Built-in `$timestamps = true` |
| `mysql_timestamp => false` (Unix INT) | Default DATETIME (or `$dateFormat = 'U'`) |
| `Model_Page::find($id)` | `Page::find($id)` or `Page::findOrFail($id)` |
| `Model_Page::find('all', $options)` | `Page::orderBy('updated_at', 'desc')->get()` |
| `Model_Page::forge($data)` | `new Page($data)` or `Page::create($data)` |
| `$page->save()` | `$page->save()` (same) |
| `$page->delete()` | `$page->delete()` (same) |

```php
// app/Models/Page.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['title', 'content'];
}
```

---

## Phase 4: Routing Layer

### Step 4.1: Define Routes
- **From**: `fuelphp/fuel/app/config/routes.php` + convention-based routing
- **To**: `routes/web.php`

| FuelPHP Route | URL | Laravel 13 Route |
|--------------|-----|-----------------|
| `'_root_' => 'wiki/index'` | `/` | `Route::redirect('/', '/wiki')` |
| Convention: `action_index()` | `/wiki` | `Route::get('/wiki', [WikiController::class, 'index'])->name('wiki.index')` |
| Convention: `action_view($id)` | `/wiki/view/{id}` | `Route::get('/wiki/{page}', [WikiController::class, 'show'])->name('wiki.show')` |
| Convention: `action_create()` GET | `/wiki/create` | `Route::get('/wiki/create', [WikiController::class, 'create'])->name('wiki.create')` |
| Convention: `action_create()` POST | `/wiki/create` | `Route::post('/wiki', [WikiController::class, 'store'])->name('wiki.store')` |
| Convention: `action_edit($id)` GET | `/wiki/edit/{id}` | `Route::get('/wiki/{page}/edit', [WikiController::class, 'edit'])->name('wiki.edit')` |
| Convention: `action_edit($id)` POST | `/wiki/edit/{id}` | `Route::put('/wiki/{page}', [WikiController::class, 'update'])->name('wiki.update')` |
| Convention: `action_delete($id)` GET | `/wiki/delete/{id}` | `Route::delete('/wiki/{page}', [WikiController::class, 'destroy'])->name('wiki.destroy')` |

```php
// routes/web.php
use App\Http\Controllers\WikiController;

Route::redirect('/', '/wiki');
Route::resource('wiki', WikiController::class)->parameters(['wiki' => 'page']);
```

---

## Phase 5: Controller Layer

### Step 5.1: Create WikiController
- **From**: `fuelphp/fuel/app/classes/controller/wiki.php` (Controller_Wiki)
- **To**: `app/Http/Controllers/WikiController.php`

| FuelPHP Method | Laravel Method | Key Changes |
|---------------|---------------|-------------|
| `action_index()` | `index()` | Use `Page::orderBy()->paginate()` |
| `action_view($id)` | `show(Page $page)` | Route model binding (auto 404) |
| `action_create()` GET | `create()` | Separate from store |
| `action_create()` POST | `store(StorePageRequest $request)` | Validated input |
| `action_edit($id)` GET | `edit(Page $page)` | Route model binding |
| `action_edit($id)` POST | `update(StorePageRequest $request, Page $page)` | PUT method + validated |
| `action_delete($id)` | `destroy(Page $page)` | DELETE method + CSRF |

### Step 5.2: Create Form Request
- **New**: `app/Http/Requests/StorePageRequest.php`
- **Adds**: Input validation missing from FuelPHP version

```php
// app/Http/Requests/StorePageRequest.php
public function rules(): array
{
    return [
        'title' => ['required', 'string', 'max:255'],
        'content' => ['nullable', 'string'],
    ];
}
```

---

## Phase 6: View Layer

### Step 6.1: Create Blade Layout
- **From**: `fuelphp/fuel/app/views/template.php`
- **To**: `resources/views/layouts/app.blade.php`
- **Key Changes**: Replace PHP echo with Blade directives, add `@csrf` support

### Step 6.2: Create Wiki Views
| FuelPHP View | Laravel Blade View | Key Changes |
|-------------|-------------------|-------------|
| `views/wiki/index.php` | `resources/views/wiki/index.blade.php` | `{{ }}` escaping, `@foreach`, route helpers |
| `views/wiki/view.php` | `resources/views/wiki/show.blade.php` | `{{ }}` escaping, `$page->created_at->format()` |
| `views/wiki/create.php` | `resources/views/wiki/create.blade.php` | `@csrf`, `route()` helper, `old()` for input |
| `views/wiki/edit.php` | `resources/views/wiki/edit.blade.php` | `@csrf`, `@method('PUT')`, `old()` |

### Step 6.3: Eliminate Presenters
- **From**: `fuelphp/fuel/app/classes/presenter/wiki/{index,view,create,edit}.php`
- **To**: Inline logic in controller or Eloquent accessors
- **Presenter_Wiki_Index** (`total` count): Use `$pages->total()` from pagination
- **Presenter_Wiki_View** (date formatting): Use `$page->created_at->format('Y/m/d H:i')`
- **Presenter_Wiki_Create**: Empty — no replacement needed
- **Presenter_Wiki_Edit**: Data passed directly from controller

---

## Phase 7: Configuration

### Step 7.1: Environment Configuration
- **From**: `fuelphp/fuel/app/config/{env}/db.php` (4 PHP files)
- **To**: `.env` file (single file, excluded from VCS)
- **Remove**: Hardcoded credentials from source code

### Step 7.2: Application Configuration
- **From**: `fuelphp/fuel/app/config/config.php`
- **To**: Laravel's `config/*.php` files (most defaults are suitable)

---

## Phase 8: Assets and Frontend

### Step 8.1: Upgrade Bootstrap
- **From**: Bootstrap 3.x via CDN (`Asset::css()`, `Asset::js()`)
- **To**: Bootstrap 5.x via npm/Vite or CDN
- **Key Changes**: Remove jQuery dependency, update CSS class names

### Step 8.2: Set Up Vite
- **New**: `vite.config.js` for asset compilation
- **Command**: `npm install && npm run build`

---

## Migration Order Summary

| Order | Component | Complexity | Dependencies |
|-------|-----------|-----------|-------------|
| 1 | Project setup (Laravel 13, Docker) | Low | None |
| 2 | Database migration + `.env` config | Low | Step 1 |
| 3 | Eloquent Page model | Low | Step 2 |
| 4 | Route definitions | Low | Step 3 |
| 5 | WikiController + Form Request | Low | Steps 3, 4 |
| 6 | Blade templates (layout + 4 views) | Low | Steps 4, 5 |
| 7 | Configuration cleanup | Low | Step 1 |
| 8 | Frontend assets (Bootstrap 5, Vite) | Low | Step 6 |

---

*[← Back to README](../README.md) | [Test Specifications →](./test-specifications.md)*
