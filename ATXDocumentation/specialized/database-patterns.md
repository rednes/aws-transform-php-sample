# Database Patterns

[← Back to README](../README.md) | [UI Components →](./ui-components.md)

## Database Schema

### Table: `pages`

**Source**: `schema.sql`

```sql
CREATE TABLE pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    created_at INT,
    updated_at INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

| Column | Type | Nullable | Default | Index | Description |
|--------|------|----------|---------|-------|-------------|
| `id` | INT | No | AUTO_INCREMENT | PRIMARY KEY | Row identifier |
| `title` | VARCHAR(255) | No | — | None | Page title |
| `content` | TEXT | Yes | NULL | None | Page body |
| `created_at` | INT | Yes | Set by observer | None | Unix timestamp |
| `updated_at` | INT | Yes | Set by observer | None | Unix timestamp |

## Query Patterns Used

### SELECT All Pages (Index)
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, line 13

```php
Model_Page::find('all', array(
    'order_by' => array('updated_at' => 'desc'),
));
```

**Generated SQL**:
```sql
SELECT * FROM `pages` ORDER BY `updated_at` DESC
```

**Laravel Equivalent**:
```php
Page::orderBy('updated_at', 'desc')->paginate(20);
```

### SELECT Single Page (View/Edit)
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 23, 64, 87

```php
Model_Page::find($id);
```

**Generated SQL**:
```sql
SELECT * FROM `pages` WHERE `id` = ?
```

**Laravel Equivalent**:
```php
Page::findOrFail($id);
// or with route model binding: show(Page $page)
```

### INSERT Page (Create)
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 44-48

```php
$page = Model_Page::forge(array(
    'title' => $title,
    'content' => $content,
));
$page->save();
```

**Generated SQL** (after observers set timestamps):
```sql
INSERT INTO `pages` (`title`, `content`, `created_at`, `updated_at`)
VALUES (?, ?, ?, ?)
```

**Laravel Equivalent**:
```php
Page::create($request->validated());
```

### UPDATE Page (Edit)
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 69-72

```php
$page->title = Input::post('title');
$page->content = Input::post('content');
$page->save();
```

**Generated SQL** (after observer updates `updated_at`):
```sql
UPDATE `pages` SET `title` = ?, `content` = ?, `updated_at` = ? WHERE `id` = ?
```

**Laravel Equivalent**:
```php
$page->update($request->validated());
```

### DELETE Page
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`, line 89

```php
$page->delete();
```

**Generated SQL**:
```sql
DELETE FROM `pages` WHERE `id` = ?
```

**Laravel Equivalent**:
```php
$page->delete();
```

## Database Connection Configuration

### Connection Pooling
- **Persistent Connections**: Disabled (`persistent => false`)
- **Connection Compression**: Disabled (`compress => false`)

### Character Set
- **Base config**: `utf8`
- **Development override**: `utf8mb4`
- **Schema**: `utf8mb4` (supports full Unicode including emoji)

---

*[← Back to README](../README.md)*
