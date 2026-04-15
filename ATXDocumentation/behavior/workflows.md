> ⚠️ **Early Access**: Behavior documentation is in early access. Please review critically.

# Workflows

[← Back to README](../README.md) | [Business Logic →](./business-logic.md) | [Decision Logic →](./decision-logic.md)

## Wiki CRUD Operation Workflows

This document describes the five core application workflows for the Wiki system. All workflows are application-level business operations.

---

### Workflow 1: List Pages (Index)

**Entry Point**: `Controller_Wiki::action_index()`
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 8-17
**URL**: `GET /wiki`, `GET /wiki/index`, `GET /`
**Triggers**: Direct navigation, root URL access, redirect after delete

```
Browser ──GET /-──→ Router ──_root_ route──→ Controller_Wiki::action_index()
                                                      │
                                                      ├─ Set template: page_title = 'Wiki'
                                                      ├─ Set template: subtitle = 'ナレッジを共有・管理しましょう'
                                                      │
                                                      ├─ Presenter::forge('wiki/index')
                                                      │       │
                                                      │       └─ Model_Page::find('all', order_by: updated_at DESC)
                                                      │               │
                                                      │               └─ SELECT * FROM pages ORDER BY updated_at DESC
                                                      │
                                                      ├─ Set template: content = presenter
                                                      │
                                                      └─ Response: Render template with page list
                                                              │
                                                              └─ views/template.php + views/wiki/index.php
```

**Output**: HTML page listing all wiki pages sorted by most recently updated, with links to view/edit/delete each page and a "Create New Page" button.

---

### Workflow 2: View Page

**Entry Point**: `Controller_Wiki::action_view($id)`
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 19-33
**URL**: `GET /wiki/view/{id}`
**Triggers**: Click on page title from index listing

```
Browser ──GET /wiki/view/1──→ Router ──→ Controller_Wiki::action_view(1)
                                                  │
                                                  ├─ Check: $id is null?
                                                  │    └─ YES → Response::redirect('wiki') [back to index]
                                                  │
                                                  ├─ Model_Page::find($id)
                                                  │    └─ SELECT * FROM pages WHERE id = 1
                                                  │
                                                  ├─ Check: $page is null?
                                                  │    └─ YES → Response::redirect('wiki') [back to index]
                                                  │
                                                  ├─ Set template: title, page_title = page.title
                                                  ├─ Set template: back_link = 'wiki', back_link_text = 'ページ一覧に戻る'
                                                  │
                                                  ├─ Presenter::forge('wiki/view')
                                                  │       │
                                                  │       └─ Format created_at, updated_at for display
                                                  │
                                                  └─ Response: Render template with page content
                                                          │
                                                          └─ views/template.php + views/wiki/view.php
```

**Output**: HTML page displaying the wiki page title, content (with `nl2br`), creation timestamp, update timestamp, and edit/delete action links.

---

### Workflow 3: Create Page

**Entry Point**: `Controller_Wiki::action_create()`
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 35-55
**URL**: `GET /wiki/create` (display form), `POST /wiki/create` (submit form)
**Triggers**: Click "Create New Page" button on index page

#### GET Flow (Display Form):
```
Browser ──GET /wiki/create──→ Router ──→ Controller_Wiki::action_create()
                                                  │
                                                  ├─ Check: Input::method() == 'POST'?
                                                  │    └─ NO → Skip to form display
                                                  │
                                                  ├─ Set template: title = '新規ページ作成'
                                                  ├─ Set template: page_title = '新規ページ作成'
                                                  ├─ Set template: subtitle = '新しいWikiページを作成しましょう'
                                                  ├─ Set template: back_link = 'wiki'
                                                  │
                                                  └─ Response: Render create form
                                                          │
                                                          └─ views/wiki/create.php (title input + content textarea)
```

#### POST Flow (Save Page):
```
Browser ──POST /wiki/create──→ Router ──→ Controller_Wiki::action_create()
                                                  │
                                                  ├─ Check: Input::method() == 'POST'?
                                                  │    └─ YES → Process creation
                                                  │
                                                  ├─ Input::post('title') → $title
                                                  ├─ Input::post('content') → $content
                                                  │
                                                  ├─ Model_Page::forge(['title' => $title, 'content' => $content])
                                                  │       │
                                                  │       └─ Observer_CreatedAt: set created_at = time()
                                                  │       └─ Observer_UpdatedAt: set updated_at = time()
                                                  │
                                                  ├─ $page->save()
                                                  │       │
                                                  │       └─ INSERT INTO pages (title, content, created_at, updated_at) VALUES (...)
                                                  │
                                                  ├─ Check: save() success?
                                                  │    ├─ YES → Response::redirect('wiki/view/' . $page->id)
                                                  │    └─ NO  → Fall through to display form (no error shown)
                                                  │
                                                  └─ (If save failed): Render create form again
```

**Output**: On success, redirects to the newly created page view. On failure, re-displays the create form (without error message or previously entered data).

---

### Workflow 4: Edit Page

**Entry Point**: `Controller_Wiki::action_edit($id)`
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 57-82
**URL**: `GET /wiki/edit/{id}` (display form), `POST /wiki/edit/{id}` (submit update)
**Triggers**: Click "Edit" button on page view or page listing

#### GET Flow (Display Edit Form):
```
Browser ──GET /wiki/edit/1──→ Router ──→ Controller_Wiki::action_edit(1)
                                                  │
                                                  ├─ Check: $id is null?
                                                  │    └─ YES → Response::redirect('wiki')
                                                  │
                                                  ├─ Model_Page::find($id)
                                                  │    └─ SELECT * FROM pages WHERE id = 1
                                                  │
                                                  ├─ Check: $page is null?
                                                  │    └─ YES → Response::redirect('wiki')
                                                  │
                                                  ├─ Check: Input::method() == 'POST'?
                                                  │    └─ NO → Skip to form display
                                                  │
                                                  ├─ Set template: title, page_title, subtitle, back_link
                                                  │
                                                  └─ Response: Render edit form with existing page data
                                                          │
                                                          └─ views/wiki/edit.php (pre-filled title + content)
```

#### POST Flow (Save Update):
```
Browser ──POST /wiki/edit/1──→ Router ──→ Controller_Wiki::action_edit(1)
                                                   │
                                                   ├─ Model_Page::find($id)
                                                   │
                                                   ├─ Check: Input::method() == 'POST'?
                                                   │    └─ YES → Process update
                                                   │
                                                   ├─ $page->title = Input::post('title')
                                                   ├─ $page->content = Input::post('content')
                                                   │
                                                   ├─ $page->save()
                                                   │       │
                                                   │       └─ Observer_UpdatedAt: set updated_at = time()
                                                   │       └─ UPDATE pages SET title=..., content=..., updated_at=... WHERE id=1
                                                   │
                                                   ├─ Check: save() success?
                                                   │    ├─ YES → Response::redirect('wiki/view/' . $page->id)
                                                   │    └─ NO  → Fall through to display form
                                                   │
                                                   └─ (If save failed): Render edit form
```

**Output**: On success, redirects to the updated page view. On failure, re-displays the edit form (without error message).

---

### Workflow 5: Delete Page

**Entry Point**: `Controller_Wiki::action_delete($id)`
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 84-93
**URL**: `GET /wiki/delete/{id}`
**Triggers**: Click "Delete" button (with JavaScript confirm) on page view or index

```
Browser ──GET /wiki/delete/1──→ Router ──→ Controller_Wiki::action_delete(1)
                                                   │
                                                   ├─ Check: $id is truthy?
                                                   │    └─ NO → Skip to redirect
                                                   │
                                                   ├─ Model_Page::find($id)
                                                   │    └─ SELECT * FROM pages WHERE id = 1
                                                   │
                                                   ├─ Check: $page is truthy?
                                                   │    └─ YES → $page->delete()
                                                   │              │
                                                   │              └─ DELETE FROM pages WHERE id = 1
                                                   │
                                                   └─ Response::redirect('wiki') [always redirects to index]
```

**Output**: Always redirects to the wiki index page. No confirmation page — only client-side JavaScript `confirm()` dialog.

**Security Concerns**:
- Uses GET method for destructive operation (should be POST/DELETE)
- No CSRF token verification
- Could be triggered by link prefetching or CSRF attacks

---

## Workflow Summary Table

| Workflow | HTTP Method | URL | Success Outcome | Failure Outcome |
|----------|------------|-----|-----------------|-----------------|
| List Pages | GET | `/wiki` | Display page list | N/A |
| View Page | GET | `/wiki/view/{id}` | Display page | Redirect to index |
| Create Page | GET/POST | `/wiki/create` | Redirect to new page | Re-display form |
| Edit Page | GET/POST | `/wiki/edit/{id}` | Redirect to updated page | Re-display form |
| Delete Page | GET | `/wiki/delete/{id}` | Redirect to index | Redirect to index |

---

*[← Back to README](../README.md) | [Business Logic →](./business-logic.md)*
