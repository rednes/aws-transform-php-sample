> ⚠️ **Early Access**: Behavior documentation is in early access. Please review critically.

# Decision Logic

[← Back to README](../README.md) | [Business Logic](./business-logic.md) | [Error Handling →](./error-handling.md)

## Decision Points in Application Code

### D-01: Root URL Routing
**Source**: `fuelphp/fuel/app/config/routes.php`, lines 13-16

```
IF URL == '/' (root)
  THEN route to Controller_Wiki::action_index()
IF URL matches no route (404)
  THEN route to Controller_Wiki::action_index()
ELSE
  THEN use convention-based routing (controller/action/param)
```

### D-02: View Page — ID Validation
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 19-33

```
IF $id is null or falsy
  THEN redirect to /wiki (page listing)
  
IF Model_Page::find($id) returns null
  THEN redirect to /wiki (page listing)
  
ELSE
  THEN render page view with page data
```

### D-03: Create Page — Method Detection
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 35-55

```
IF Input::method() == 'POST'
  THEN extract title and content from POST data
       Create new Model_Page with forge()
       IF $page->save() succeeds
         THEN redirect to /wiki/view/{new_id}
       ELSE
         THEN fall through to render form (no error message)
         
ELSE (GET request)
  THEN render empty creation form
```

### D-04: Edit Page — ID Validation and Method Detection
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 57-82

```
IF $id is null or falsy
  THEN redirect to /wiki (page listing)

IF Model_Page::find($id) returns null
  THEN redirect to /wiki (page listing)

IF Input::method() == 'POST'
  THEN update page title and content from POST data
       IF $page->save() succeeds
         THEN redirect to /wiki/view/{id}
       ELSE
         THEN fall through to render edit form (no error message)
         
ELSE (GET request)
  THEN render edit form pre-filled with existing page data
```

### D-05: Delete Page — ID and Existence Check
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 84-93

```
IF $id is truthy
  THEN find page by ID
       IF page exists
         THEN delete page from database
       ELSE
         THEN do nothing (silently ignore)

ALWAYS redirect to /wiki (page listing)
```

### D-06: Template — Conditional UI Elements
**Source**: `fuelphp/fuel/app/views/template.php`, lines 1-28

```
IF $title is set
  THEN display: "{title} - Wiki" in <title>
ELSE
  THEN display: "Wiki" in <title>

IF $back_link is set
  THEN display back navigation link
  IF $back_link_text is set
    THEN use custom text
  ELSE
    THEN use default text 'ページ一覧に戻る'

IF $page_title is set
  THEN display as <h1>
ELSE
  THEN display default 'Wiki'

IF $subtitle is set
  THEN display <p class="subtitle">
```

### D-07: Index View — Empty State
**Source**: `fuelphp/fuel/app/views/wiki/index.php`, lines 1-47

```
IF $total > 0
  THEN display page count badge
       FOR EACH page in $pages
         THEN render page item with title, update date, edit/delete actions
         
ELSE ($total == 0)
  THEN display empty state message: "ページがありません"
       Display encouragement text to create first page
```

### D-08: Delete Confirmation (Client-Side)
**Source**: `fuelphp/fuel/app/views/wiki/index.php`, line 34; `fuelphp/fuel/app/views/wiki/view.php`, line 13

```
ON click delete link:
  IF confirm('このページを削除しますか？') returns true
    THEN navigate to /wiki/delete/{id}
  ELSE
    THEN cancel navigation (stay on page)
```

### D-09: ORM Observer — Timestamp Management
**Source**: `fuelphp/fuel/app/classes/model/page.php`, lines 13-20

```
ON before_insert event:
  Observer_CreatedAt: set created_at = time() (Unix timestamp)

ON before_save event:
  Observer_UpdatedAt: set updated_at = time() (Unix timestamp)
```

### D-10: Environment Detection
**Source**: `fuelphp/fuel/app/bootstrap.php`, line 33

```
$env = $_SERVER['FUEL_ENV']
  OR $_ENV['FUEL_ENV']
  OR getenv('FUEL_ENV')
  OR default: Fuel::DEVELOPMENT

THEN merge environment-specific config over base config
```

---

*[← Back to README](../README.md) | [Error Handling →](./error-handling.md)*
