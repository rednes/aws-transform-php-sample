# Interfaces

[← Back to README](../README.md) | [Program Structure →](./program-structure.md) | [Data Models →](./data-models.md)

## Public Interfaces — Controller_Wiki

**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`
**Base Class**: `Controller_Template`
**Public Property**: `$template = 'template'` (line 5)

### Action Methods (Public HTTP Endpoints)

| Method | HTTP | URL | Parameters | Return Type | Description |
|--------|------|-----|------------|-------------|-------------|
| `action_index()` | GET | `/wiki`, `/` | None | void (template render) | List all pages |
| `action_view($id)` | GET | `/wiki/view/{id}` | `$id` (int\|null, default null) | void\|Response (redirect) | View single page |
| `action_create()` | GET/POST | `/wiki/create` | None (POST: title, content) | void\|Response (redirect) | Create new page |
| `action_edit($id)` | GET/POST | `/wiki/edit/{id}` | `$id` (int\|null, default null) | void\|Response (redirect) | Edit existing page |
| `action_delete($id)` | GET | `/wiki/delete/{id}` | `$id` (int\|null, default null) | Response (redirect) | Delete page |

### Template Interface

The controller communicates with the view layer through template properties:

| Property | Type | Set By | Used In Template |
|----------|------|--------|-----------------|
| `$this->template->title` | string | action_view, action_create, action_edit | `<title>` tag |
| `$this->template->page_title` | string | All actions | `<h1>` header |
| `$this->template->subtitle` | string | action_index, action_create, action_edit | `<p class="subtitle">` |
| `$this->template->content` | Presenter | All actions | Main content area |
| `$this->template->back_link` | string (URL) | action_view, action_create, action_edit | Back navigation `<a>` |
| `$this->template->back_link_text` | string | action_view, action_create, action_edit | Back navigation text |

## Public Interfaces — Model_Page

**Source**: `fuelphp/fuel/app/classes/model/page.php`
**Base Class**: `\Orm\Model`

### Static Methods (inherited from Orm\Model)

| Method | Signature | Returns | Description |
|--------|-----------|---------|-------------|
| `find()` | `Model_Page::find($id_or_mode, $options = array())` | `Model_Page\|array\|null` | Find by ID or mode ('all', 'first', 'last') |
| `forge()` | `Model_Page::forge($data = array())` | `Model_Page` | Create new instance without persisting |

### Instance Methods (inherited from Orm\Model)

| Method | Signature | Returns | Description |
|--------|-----------|---------|-------------|
| `save()` | `$page->save()` | `bool` | Insert or update record |
| `delete()` | `$page->delete()` | `Model_Page` | Delete record from database |

### Property Access

Model properties are accessed via magic methods (`__get`, `__set`):

```php
$page->id          // Read: INT
$page->title       // Read/Write: STRING
$page->content     // Read/Write: STRING
$page->created_at  // Read: INT (Unix timestamp)
$page->updated_at  // Read: INT (Unix timestamp)
```

## Public Interfaces — Presenters

### Presenter_Wiki_Index
**Source**: `fuelphp/fuel/app/classes/presenter/wiki/index.php`

| Input Property | Type | Description |
|---------------|------|-------------|
| `$this->pages` | `array<Model_Page>` | Set by controller |

| Output Variable | Type | Passed to View |
|----------------|------|---------------|
| `pages` | `array<Model_Page>` | Page collection |
| `total` | `int` | Count of pages |

### Presenter_Wiki_View
**Source**: `fuelphp/fuel/app/classes/presenter/wiki/view.php`

| Input Property | Type | Description |
|---------------|------|-------------|
| `$this->page` | `Model_Page` | Set by controller |

| Output Variable | Type | Passed to View |
|----------------|------|---------------|
| `page` | `Model_Page` | Page model instance |
| `created_at` | `string` | Formatted as `Y/m/d H:i` |
| `updated_at` | `string` | Formatted as `Y/m/d H:i` |

### Presenter_Wiki_Create
**Source**: `fuelphp/fuel/app/classes/presenter/wiki/create.php`

No input properties or output variables. Empty `view()` method.

### Presenter_Wiki_Edit
**Source**: `fuelphp/fuel/app/classes/presenter/wiki/edit.php`

| Input Property | Type | Description |
|---------------|------|-------------|
| `$this->page` | `Model_Page` | Set by controller |

| Output Variable | Type | Passed to View |
|----------------|------|---------------|
| `page` | `Model_Page` | Page model instance |

## View Interfaces (Template Variables)

### template.php
**Source**: `fuelphp/fuel/app/views/template.php`

| Variable | Type | Required | Description |
|----------|------|----------|-------------|
| `$title` | `string` | No | Browser tab title |
| `$page_title` | `string` | No | Main heading (default: 'Wiki') |
| `$subtitle` | `string` | No | Subheading text |
| `$content` | `string\|Presenter` | Yes | Main content area |
| `$back_link` | `string` | No | URL for back navigation |
| `$back_link_text` | `string` | No | Text for back link (default: 'ページ一覧に戻る') |

### wiki/index.php
| Variable | Type | Required | Source |
|----------|------|----------|--------|
| `$pages` | `array<Model_Page>` | Yes | Presenter_Wiki_Index |
| `$total` | `int` | Yes | Presenter_Wiki_Index |

### wiki/view.php
| Variable | Type | Required | Source |
|----------|------|----------|--------|
| `$page` | `Model_Page` | Yes | Presenter_Wiki_View |
| `$created_at` | `string` | Yes | Presenter_Wiki_View |
| `$updated_at` | `string` | Yes | Presenter_Wiki_View |

### wiki/create.php
No external variables required. Self-contained form.

### wiki/edit.php
| Variable | Type | Required | Source |
|----------|------|----------|--------|
| `$page` | `Model_Page` | Yes | Presenter_Wiki_Edit |

---

*[← Back to README](../README.md) | [Program Structure →](./program-structure.md)*
