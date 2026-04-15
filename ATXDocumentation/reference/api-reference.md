# API Reference

[← Back to README](../README.md) | [Interfaces](./interfaces.md) | [Data Models](./data-models.md)

## HTTP Endpoints

### Current FuelPHP Routes

| Method | URL | Controller Method | Description | Auth |
|--------|-----|------------------|-------------|------|
| GET | `/` | Redirects to `wiki/index` | Home page | None |
| GET | `/wiki` | `Controller_Wiki::action_index()` | List all pages | None |
| GET | `/wiki/index` | `Controller_Wiki::action_index()` | List all pages (explicit) | None |
| GET | `/wiki/view/{id}` | `Controller_Wiki::action_view($id)` | View single page | None |
| GET | `/wiki/create` | `Controller_Wiki::action_create()` | Display create form | None |
| POST | `/wiki/create` | `Controller_Wiki::action_create()` | Process page creation | None |
| GET | `/wiki/edit/{id}` | `Controller_Wiki::action_edit($id)` | Display edit form | None |
| POST | `/wiki/edit/{id}` | `Controller_Wiki::action_edit($id)` | Process page update | None |
| GET | `/wiki/delete/{id}` | `Controller_Wiki::action_delete($id)` | Delete page | None |

### Laravel 13 Target Routes

| Method | URL | Controller Method | Name | CSRF |
|--------|-----|------------------|------|------|
| GET | `/` | redirect → `/wiki` | — | — |
| GET | `/wiki` | `WikiController@index` | `wiki.index` | — |
| GET | `/wiki/create` | `WikiController@create` | `wiki.create` | — |
| POST | `/wiki` | `WikiController@store` | `wiki.store` | ✅ |
| GET | `/wiki/{page}` | `WikiController@show` | `wiki.show` | — |
| GET | `/wiki/{page}/edit` | `WikiController@edit` | `wiki.edit` | — |
| PUT | `/wiki/{page}` | `WikiController@update` | `wiki.update` | ✅ |
| DELETE | `/wiki/{page}` | `WikiController@destroy` | `wiki.destroy` | ✅ |

## Controller Methods

### Controller_Wiki::action_index()
- **Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 8-17
- **HTTP**: `GET /wiki`
- **Input**: None
- **Output**: HTML page with page listing
- **Template Variables**: `page_title`, `subtitle`, `content` (Presenter_Wiki_Index)
- **Database**: `SELECT * FROM pages ORDER BY updated_at DESC`

### Controller_Wiki::action_view($id)
- **Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 19-33
- **HTTP**: `GET /wiki/view/{id}`
- **Input**: `$id` (integer, URL segment)
- **Output**: HTML page or 302 redirect
- **Template Variables**: `title`, `page_title`, `back_link`, `back_link_text`, `content` (Presenter_Wiki_View)
- **Database**: `SELECT * FROM pages WHERE id = ?`
- **Error Handling**: Redirect to `/wiki` if `$id` is null or page not found

### Controller_Wiki::action_create()
- **Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 35-55
- **HTTP**: `GET /wiki/create` (form) or `POST /wiki/create` (process)
- **Input (POST)**: `title` (string), `content` (string)
- **Output**: HTML form (GET) or 302 redirect (POST success)
- **Template Variables**: `title`, `page_title`, `subtitle`, `back_link`, `back_link_text`, `content` (Presenter_Wiki_Create)
- **Database (POST)**: `INSERT INTO pages (title, content, created_at, updated_at) VALUES (?, ?, ?, ?)`

### Controller_Wiki::action_edit($id)
- **Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 57-82
- **HTTP**: `GET /wiki/edit/{id}` (form) or `POST /wiki/edit/{id}` (process)
- **Input**: `$id` (URL segment), `title` (POST), `content` (POST)
- **Output**: HTML form (GET) or 302 redirect (POST success)
- **Template Variables**: `title`, `page_title`, `subtitle`, `back_link`, `back_link_text`, `content` (Presenter_Wiki_Edit)
- **Database (POST)**: `UPDATE pages SET title = ?, content = ?, updated_at = ? WHERE id = ?`
- **Error Handling**: Redirect to `/wiki` if `$id` is null or page not found

### Controller_Wiki::action_delete($id)
- **Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 84-93
- **HTTP**: `GET /wiki/delete/{id}`
- **Input**: `$id` (integer, URL segment)
- **Output**: 302 redirect to `/wiki`
- **Database**: `DELETE FROM pages WHERE id = ?`
- **Error Handling**: Silently ignores invalid ID or non-existent page

## Model Methods (Model_Page)

### Static Methods

| Method | Input | Output | SQL |
|--------|-------|--------|-----|
| `Model_Page::find($id)` | int `$id` | `Model_Page\|null` | `SELECT * FROM pages WHERE id = ?` |
| `Model_Page::find('all', $opts)` | array `$opts` | `array<Model_Page>` | `SELECT * FROM pages ORDER BY ...` |
| `Model_Page::forge($data)` | array `$data` | `Model_Page` | None (in-memory) |

### Instance Methods

| Method | Input | Output | SQL |
|--------|-------|--------|-----|
| `$page->save()` | — | `bool` | `INSERT` or `UPDATE` |
| `$page->delete()` | — | `Model_Page` | `DELETE FROM pages WHERE id = ?` |

---

*[← Back to README](../README.md)*
