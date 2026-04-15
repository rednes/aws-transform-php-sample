# Test Specifications

[← Back to README](../README.md) | [Component Order](./component-order.md) | [Validation Criteria →](./validation-criteria.md)

## Test Cases for Migration Validation

These test specifications validate that the Laravel 13 application preserves all functionality from the FuelPHP 1.8.2 original.

---

## TC-01: Page Listing (Index)

| ID | Test Case | Expected Result | Source Behavior |
|----|-----------|-----------------|-----------------|
| TC-01.1 | GET `/wiki` | 200 OK, displays page list | `action_index()` |
| TC-01.2 | GET `/` | Redirects to `/wiki` | `_root_` route → `wiki/index` |
| TC-01.3 | Page list sorted by `updated_at DESC` | Most recently updated page appears first | `order_by => ['updated_at' => 'desc']` |
| TC-01.4 | Empty database | Displays empty state message | View conditional on `$total > 0` |
| TC-01.5 | Multiple pages exist | All pages displayed with titles | `find('all')` returns all records |
| TC-01.6 | Each page shows edit/delete links | Links navigate correctly | View action buttons |

---

## TC-02: View Page

| ID | Test Case | Expected Result | Source Behavior |
|----|-----------|-----------------|-----------------|
| TC-02.1 | GET `/wiki/{id}` with valid ID | 200 OK, displays page content | `action_view($id)` |
| TC-02.2 | GET `/wiki/{id}` with invalid ID | 404 or redirect to index | `if (!$page) redirect` |
| TC-02.3 | Page title displayed in header | Title matches database record | `$this->template->page_title` |
| TC-02.4 | Created/updated timestamps displayed | Formatted as `Y/m/d H:i` | `Presenter_Wiki_View::view()` |
| TC-02.5 | Content displayed with newlines | `nl2br()` applied to content | `nl2br(e($page->content))` |
| TC-02.6 | Edit/delete buttons present | Links navigate correctly | View action buttons |
| TC-02.7 | HTML entities in title/content are escaped | No XSS execution | `e()` function usage |

---

## TC-03: Create Page

| ID | Test Case | Expected Result | Source Behavior |
|----|-----------|-----------------|-----------------|
| TC-03.1 | GET `/wiki/create` | 200 OK, displays empty form | `action_create()` GET |
| TC-03.2 | POST `/wiki` with valid title and content | 302 redirect to new page view | `save()` → `redirect` |
| TC-03.3 | POST `/wiki` with empty title | Validation error displayed | **NEW** — FuelPHP had no validation |
| TC-03.4 | POST `/wiki` with valid data creates DB record | Record in `pages` table | `Model_Page::forge()->save()` |
| TC-03.5 | `created_at` and `updated_at` set automatically | Both timestamps populated | ORM observers |
| TC-03.6 | CSRF token required | 419 without `@csrf` | **NEW** — FuelPHP had no CSRF |
| TC-03.7 | Cancel button returns to index | Navigation to `/wiki` | View cancel link |

---

## TC-04: Edit Page

| ID | Test Case | Expected Result | Source Behavior |
|----|-----------|-----------------|-----------------|
| TC-04.1 | GET `/wiki/{id}/edit` with valid ID | 200 OK, form pre-filled | `action_edit($id)` GET |
| TC-04.2 | GET `/wiki/{id}/edit` with invalid ID | 404 | `if (!$page) redirect` |
| TC-04.3 | PUT `/wiki/{id}` with valid data | 302 redirect to page view | `save()` → `redirect` |
| TC-04.4 | PUT `/wiki/{id}` with empty title | Validation error | **NEW** — no validation before |
| TC-04.5 | `updated_at` changes after edit | New timestamp > old timestamp | `Observer_UpdatedAt` |
| TC-04.6 | `created_at` unchanged after edit | Same value as initial creation | Only `UpdatedAt` fires on save |
| TC-04.7 | CSRF token required | 419 without `@csrf` | **NEW** |
| TC-04.8 | Cancel button returns to page view | Navigation to `/wiki/{id}` | View cancel link |

---

## TC-05: Delete Page

| ID | Test Case | Expected Result | Source Behavior |
|----|-----------|-----------------|-----------------|
| TC-05.1 | DELETE `/wiki/{id}` with valid ID | 302 redirect to index, page removed | `action_delete($id)` |
| TC-05.2 | DELETE `/wiki/{id}` with invalid ID | 404 | `if (!$page)` check |
| TC-05.3 | Page removed from database | Record no longer in `pages` table | `$page->delete()` |
| TC-05.4 | DELETE method required | GET does not delete | **NEW** — FuelPHP used GET |
| TC-05.5 | CSRF token required | 419 without token | **NEW** |
| TC-05.6 | After deletion, index shows updated list | Deleted page not shown | Redirect to `wiki/index` |

---

## TC-06: Navigation and Layout

| ID | Test Case | Expected Result | Source Behavior |
|----|-----------|-----------------|-----------------|
| TC-06.1 | All pages use consistent layout | Header, content, footer present | `template.php` layout |
| TC-06.2 | Back links on view/create/edit pages | Navigate to correct parent | `$this->template->back_link` |
| TC-06.3 | Page title appears in browser tab | `{title} - Wiki` format | `<title>` in template |
| TC-06.4 | Bootstrap CSS loaded | Styled UI components | `Asset::css()` → Vite/CDN |

---

## TC-07: Data Integrity

| ID | Test Case | Expected Result | Source Behavior |
|----|-----------|-----------------|-----------------|
| TC-07.1 | Title with special characters (`<>&"'`) | Stored correctly, displayed escaped | `e()` function / `{{ }}` |
| TC-07.2 | Content with multi-line text | Newlines preserved in display | `nl2br()` |
| TC-07.3 | Title max 255 characters | Validated by form request | **NEW** — DB would truncate |
| TC-07.4 | Empty content allowed | Page created with NULL content | `content TEXT NULL` |

---

*[← Back to README](../README.md) | [Validation Criteria →](./validation-criteria.md)*
