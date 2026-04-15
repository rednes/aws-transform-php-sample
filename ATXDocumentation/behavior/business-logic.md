> ⚠️ **Early Access**: Behavior documentation is in early access. Please review critically.

# Business Logic

[← Back to README](../README.md) | [Workflows →](./workflows.md) | [Decision Logic →](./decision-logic.md)

## Controller_Wiki Business Rules

### Overview

The application implements a simple wiki system with CRUD operations on `pages`. Business logic is minimal and primarily embedded in `Controller_Wiki` (`fuelphp/fuel/app/classes/controller/wiki.php`).

---

### BL-01: Page Listing (action_index)
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 8-17

| Rule ID | Rule | Implementation |
|---------|------|----------------|
| BL-01.1 | All pages are displayed in a single list | `Model_Page::find('all', ...)` — no filtering |
| BL-01.2 | Pages are sorted by most recently updated first | `'order_by' => array('updated_at' => 'desc')` |
| BL-01.3 | No pagination is applied | All results returned in single query |
| BL-01.4 | Empty state is handled in the view | Index view shows "No pages" message when list is empty |

---

### BL-02: Page Viewing (action_view)
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 19-33

| Rule ID | Rule | Implementation |
|---------|------|----------------|
| BL-02.1 | Page is identified by integer ID from URL segment | `action_view($id = null)` — positional parameter |
| BL-02.2 | If no ID provided, redirect to page listing | `if (!$id) return Response::redirect('wiki')` |
| BL-02.3 | If page not found in DB, redirect to page listing | `if (!$page) return Response::redirect('wiki')` |
| BL-02.4 | Page title is used as the browser title | `$this->template->title = $page->title` |
| BL-02.5 | Back navigation links to page listing | `$this->template->back_link = Uri::create('wiki')` |

---

### BL-03: Page Creation (action_create)
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 35-55

| Rule ID | Rule | Implementation |
|---------|------|----------------|
| BL-03.1 | GET request displays empty creation form | `Input::method() == 'POST'` check |
| BL-03.2 | POST request processes form submission | `Input::post('title')`, `Input::post('content')` |
| BL-03.3 | No input validation is performed | Direct use of `Input::post()` values |
| BL-03.4 | Title and content are the only user inputs | Two form fields: `title`, `content` |
| BL-03.5 | On success, redirect to newly created page | `Response::redirect('wiki/view/' . $page->id)` |
| BL-03.6 | On failure, re-display creation form | Falls through to form rendering (no error message) |
| BL-03.7 | Timestamps are auto-set by ORM observers | `created_at` and `updated_at` set by observers |
| BL-03.8 | No CSRF token required | Form submits without any token |

---

### BL-04: Page Editing (action_edit)
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 57-82

| Rule ID | Rule | Implementation |
|---------|------|----------------|
| BL-04.1 | Page must exist to be edited | `Model_Page::find($id)` — redirect if null |
| BL-04.2 | If no ID provided, redirect to listing | `if (!$id) return Response::redirect('wiki')` |
| BL-04.3 | GET request shows form pre-filled with page data | Presenter passes `$page` to edit view |
| BL-04.4 | POST request updates title and content | Direct assignment from `Input::post()` |
| BL-04.5 | On success, redirect to updated page view | `Response::redirect('wiki/view/' . $page->id)` |
| BL-04.6 | On failure, re-display edit form | Falls through (no error message) |
| BL-04.7 | Only `updated_at` timestamp changes on edit | `Observer_UpdatedAt` fires on `before_save` |
| BL-04.8 | No CSRF token required for updates | Form submits without token |

---

### BL-05: Page Deletion (action_delete)
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 84-93

| Rule ID | Rule | Implementation |
|---------|------|----------------|
| BL-05.1 | Deletion requires a valid page ID | `if ($id)` check |
| BL-05.2 | Non-existent pages are silently ignored | `if ($page)` check |
| BL-05.3 | Deletion is permanent (hard delete) | `$page->delete()` — no soft delete |
| BL-05.4 | Always redirects to listing after delete | `Response::redirect('wiki')` |
| BL-05.5 | No confirmation page (client-side only) | JavaScript `confirm()` in view |
| BL-05.6 | Uses GET method (insecure) | `action_delete($id)` via URL |
| BL-05.7 | No CSRF protection | No token verification |

---

## Model_Page Business Rules

**Source**: `fuelphp/fuel/app/classes/model/page.php` (lines 1-22)

| Rule ID | Rule | Implementation |
|---------|------|----------------|
| BL-M.1 | Page data stored in `pages` table | `$_table_name = 'pages'` |
| BL-M.2 | Page has 5 properties: id, title, content, created_at, updated_at | `$_properties` array |
| BL-M.3 | `created_at` auto-set on insert | `Observer_CreatedAt` on `before_insert` |
| BL-M.4 | `updated_at` auto-set on every save | `Observer_UpdatedAt` on `before_save` |
| BL-M.5 | Timestamps are Unix integers, not MySQL timestamps | `mysql_timestamp => false` |
| BL-M.6 | No validation rules defined in model | No `$_rules` or `$_validation` properties |
| BL-M.7 | No relationships defined | No `$_has_many`, `$_belongs_to`, etc. |

---

## Data Validation (Current State)

### Missing Validation — Security & Data Integrity Concerns

| Field | Expected Validation | Current State | Risk |
|-------|-------------------|---------------|------|
| `title` | Required, max 255 chars | **No validation** | Empty titles possible, DB truncation |
| `content` | Optional, sanitized | **No validation** | Potential XSS if rendering is improper |
| `id` (URL param) | Positive integer | **No validation** | Type coercion by ORM |
| CSRF token | Required on POST | **Missing entirely** | CSRF attack vulnerability |

### Recommended Validation for Laravel 13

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

*[← Back to README](../README.md) | [Workflows →](./workflows.md)*
