# Components

[← Back to README](../README.md) | [System Overview](./system-overview.md) | [Dependencies →](./dependencies.md)

## Component Inventory

### 1. Controller_Wiki

**File**: `fuelphp/fuel/app/classes/controller/wiki.php` (lines 1-95)
**Extends**: `Controller_Template`
**Role**: Primary request handler for all wiki operations

#### Action Methods

| Method | HTTP Method | URL Pattern | Description | Lines |
|--------|------------|-------------|-------------|-------|
| `action_index()` | GET | `/wiki`, `/wiki/index`, `/` | Lists all pages ordered by `updated_at DESC` | 8-17 |
| `action_view($id)` | GET | `/wiki/view/{id}` | Displays a single page; redirects to index if not found | 19-33 |
| `action_create()` | GET/POST | `/wiki/create` | Displays form (GET) or creates page (POST) | 35-55 |
| `action_edit($id)` | GET/POST | `/wiki/edit/{id}` | Displays edit form (GET) or updates page (POST) | 57-82 |
| `action_delete($id)` | GET | `/wiki/delete/{id}` | Deletes page and redirects to index | 84-93 |

#### Template Properties Set

| Property | Description | Used In |
|----------|------------|---------|
| `$this->template->page_title` | Page heading text | All actions |
| `$this->template->subtitle` | Subtitle text | index, create, edit |
| `$this->template->title` | Browser title | view, create, edit |
| `$this->template->content` | Main content (Presenter) | All actions |
| `$this->template->back_link` | URL for back navigation | view, create, edit |
| `$this->template->back_link_text` | Text for back link | view, create, edit |

#### Laravel 13 Migration Mapping

| FuelPHP Pattern | Laravel 13 Equivalent |
|----------------|----------------------|
| `Controller_Template` | `Controller` with Blade layout |
| `action_index()` | `index()` method |
| `action_view($id)` | `show(Page $page)` with route model binding |
| `action_create()` GET/POST | `create()` + `store(Request $request)` |
| `action_edit($id)` GET/POST | `edit(Page $page)` + `update(Request $request, Page $page)` |
| `action_delete($id)` | `destroy(Page $page)` with DELETE method |
| `$this->template->content = Presenter::forge(...)` | `return view('wiki.index', compact('pages'))` |
| `Response::redirect('wiki')` | `return redirect()->route('wiki.index')` |
| `Input::method() == 'POST'` | Separate route definitions for GET/POST |
| `Input::post('title')` | `$request->input('title')` or `$request->validated()` |

### 2. Model_Page

**File**: `fuelphp/fuel/app/classes/model/page.php` (lines 1-22)
**Extends**: `Orm\Model`
**Role**: Data access layer for the `pages` database table

#### Properties

| Property | Type | DB Column | Description |
|----------|------|-----------|-------------|
| `id` | INT | `id` | Auto-increment primary key |
| `title` | VARCHAR(255) | `title` | Page title (NOT NULL) |
| `content` | TEXT | `content` | Page body content |
| `created_at` | INT | `created_at` | Unix timestamp (set on insert) |
| `updated_at` | INT | `updated_at` | Unix timestamp (set on save) |

#### ORM Methods Used in Controller

| Method | Usage | Location |
|--------|-------|----------|
| `Model_Page::find('all', $options)` | Fetch all pages with ordering | `action_index()` line 13 |
| `Model_Page::find($id)` | Fetch single page by ID | `action_view()` line 23, `action_edit()` line 64 |
| `Model_Page::forge($data)` | Create new model instance | `action_create()` line 44 |
| `$page->save()` | Persist to database | `action_create()` line 48, `action_edit()` line 72 |
| `$page->delete()` | Remove from database | `action_delete()` line 89 |

### 3. Presenters (Presenter_Wiki_*)

**Directory**: `fuelphp/fuel/app/classes/presenter/wiki/`
**Extends**: `Presenter`
**Role**: Data preparation layer between Controller and View (ViewModel pattern)

| Presenter | File | Purpose |
|-----------|------|---------|
| `Presenter_Wiki_Index` | `index.php` | Prepares page list and total count |
| `Presenter_Wiki_View` | `view.php` | Formats timestamps for display |
| `Presenter_Wiki_Create` | `create.php` | Minimal presenter (form display) |
| `Presenter_Wiki_Edit` | `edit.php` | Passes page data for editing |

### 4. Views

**Directory**: `fuelphp/fuel/app/views/`
**Role**: HTML template rendering

| View | File | Role |
|------|------|------|
| `template.php` | `views/template.php` | Master layout (Bootstrap 3.x, header, footer, nav) |
| `wiki/index.php` | `views/wiki/index.php` | Page listing with create button |
| `wiki/view.php` | `views/wiki/view.php` | Single page display |
| `wiki/create.php` | `views/wiki/create.php` | New page form |
| `wiki/edit.php` | `views/wiki/edit.php` | Edit page form |

### 5. Configuration Components

| Component | File | Role |
|-----------|------|------|
| Routes | `config/routes.php` | URL routing rules (`_root_`, `_404_`) |
| Config | `config/config.php` | Framework settings (security, packages, ORM loading) |
| Database | `config/db.php` | Base DB connection (PDO/MySQL with env vars) |
| Dev DB | `config/development/db.php` | Development database overrides |
| Prod DB | `config/production/db.php` | Production database overrides |
| Staging DB | `config/staging/db.php` | Staging database overrides |
| Test DB | `config/test/db.php` | Test database overrides |

### 6. Infrastructure Components

| Component | File | Technology |
|-----------|------|-----------|
| Docker Compose | `docker-compose.yml` | Orchestration (web + db services) |
| DB Schema | `schema.sql` | Initial database setup (single `pages` table) |

---

*[← Back to README](../README.md) | [Dependencies →](./dependencies.md)*
